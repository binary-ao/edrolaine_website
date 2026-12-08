<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PublishStatus;
use App\Http\Controllers\Admin\Concerns\ManagesGallery;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\GalleryImagesRequest;
use App\Http\Requests\Admin\ProjectRequest;
use App\Models\Project;
use App\Models\ProjectCategory;
use App\Models\Service;
use App\Services\ActivityLogger;
use App\Services\MediaService;
use App\Support\HtmlSanitizer;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectController extends Controller
{
    use ManagesGallery;

    public function __construct(private readonly HtmlSanitizer $html) {}

    public function index(Request $request): View
    {
        $filters = $request->only(['q', 'estado', 'categoria']);
        $estado = $filters['estado'] ?? null;

        $projects = Project::query()
            ->when($estado === 'lixo', fn ($q) => $q->onlyTrashed())
            ->when(in_array($estado, ['draft', 'published'], true), fn ($q) => $q->where('status', $estado))
            ->when($estado === 'destaque', fn ($q) => $q->where('is_featured', true))
            ->when($filters['categoria'] ?? null, fn ($q, $c) => $q->where('category_id', $c))
            ->when($filters['q'] ?? null, fn ($q, $term) => $q->where(fn ($w) => $w
                ->where('title', 'like', '%'.addcslashes($term, '%_').'%')
                ->orWhere('location', 'like', '%'.addcslashes($term, '%_').'%')))
            ->with(['cover', 'category'])
            ->withCount('gallery')
            ->orderBy('sort_order')->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.projects.index', [
            'projects' => $projects,
            'filters' => $filters,
            'categories' => ProjectCategory::ordered()->pluck('name', 'id'),
            'trashCount' => Project::onlyTrashed()->count(),
        ]);
    }

    public function create(): View
    {
        return view('admin.projects.form', $this->formData(new Project(['status' => PublishStatus::Draft, 'robots_index' => true])));
    }

    public function store(ProjectRequest $request): RedirectResponse
    {
        $project = new Project;
        $this->fillAndSave($project, $request);
        ActivityLogger::log('created', "Criou o projecto «{$project->title}»", $project);

        return redirect()->route('admin.projects.edit', $project)->with('success', 'Projecto criado. Pode agora adicionar imagens à galeria.');
    }

    public function edit(Project $project): View
    {
        $project->load(['gallery.media', 'cover', 'ogImage']);

        return view('admin.projects.form', $this->formData($project));
    }

    public function update(ProjectRequest $request, Project $project): RedirectResponse
    {
        $was = $project->isPublished();
        $this->fillAndSave($project, $request);
        $now = $project->isPublished();
        ActivityLogger::log(
            ! $was && $now ? 'published' : ($was && ! $now ? 'unpublished' : 'updated'),
            (! $was && $now ? 'Publicou' : ($was && ! $now ? 'Despublicou' : 'Editou'))." o projecto «{$project->title}»",
            $project
        );

        return redirect()->route('admin.projects.edit', $project)->with('success', 'Projecto guardado.');
    }

    public function toggle(Request $request, Project $project): RedirectResponse
    {
        $action = $request->validate(['action' => ['required', 'in:publish,unpublish,feature,unfeature']])['action'];
        match ($action) {
            'publish' => $project->status = PublishStatus::Published,
            'unpublish' => $project->status = PublishStatus::Draft,
            'feature' => $project->is_featured = true,
            'unfeature' => $project->is_featured = false,
        };
        $project->updated_by = $request->user()->id;
        $project->save();

        $labels = ['publish' => 'publicado', 'unpublish' => 'despublicado', 'feature' => 'destacado na homepage', 'unfeature' => 'retirado dos destaques'];
        ActivityLogger::log(in_array($action, ['publish', 'unpublish'], true) ? $action.'ed' : 'updated', "Projecto «{$project->title}» {$labels[$action]}", $project);

        return back()->with('success', "Projecto {$labels[$action]}.");
    }

    public function destroy(Project $project): RedirectResponse
    {
        $project->delete();
        ActivityLogger::log('deleted', "Enviou para o lixo o projecto «{$project->title}»", $project);

        return redirect()->route('admin.projects.index')->with('success', 'Projecto enviado para o lixo. Pode restaurá-lo no separador «Lixo».');
    }

    public function restore(int $id): RedirectResponse
    {
        $project = Project::onlyTrashed()->findOrFail($id);
        $project->restore();
        ActivityLogger::log('updated', "Restaurou o projecto «{$project->title}»", $project);

        return redirect()->route('admin.projects.edit', $project)->with('success', 'Projecto restaurado.');
    }

    public function addImages(GalleryImagesRequest $request, Project $project, MediaService $media): RedirectResponse
    {
        $response = $this->storeGalleryImages($request, $project, $media);
        // A primeira imagem passa a capa se o projecto ainda não tiver.
        if (! $project->cover_id && $first = $project->gallery()->first()) {
            $project->update(['cover_id' => $first->media_id]);
        }

        return $response;
    }

    public function sortImages(Request $request, Project $project): JsonResponse
    {
        return $this->sortGallery($request, $project);
    }

    public function removeImage(Project $project, int $image): RedirectResponse
    {
        $row = $project->gallery()->whereKey($image)->first();
        if ($row && $project->cover_id === $row->media_id) {
            $project->update(['cover_id' => null]);
        }

        return $this->removeGalleryImage($project, $image);
    }

    protected function galleryFolder(): string
    {
        return 'projectos';
    }

    protected function galleryRoute(Model $owner): string
    {
        return route('admin.projects.edit', $owner).'#galeria';
    }

    private function fillAndSave(Project $project, ProjectRequest $request): void
    {
        $data = $request->validated();
        $data['description'] = $this->html->clean($data['description'] ?? null);
        $data['sort_order'] ??= 0;

        $project->fill($data);
        $project->updated_by = $request->user()->id;
        $project->created_by ??= $request->user()->id;
        $project->save();
    }

    private function formData(Project $project): array
    {
        return [
            'project' => $project,
            'categories' => ProjectCategory::ordered()->pluck('name', 'id'),
            'services' => Service::ordered()->pluck('title', 'id'),
        ];
    }
}
