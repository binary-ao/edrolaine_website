<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PublishStatus;
use App\Http\Controllers\Admin\Concerns\ManagesGallery;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\GalleryImagesRequest;
use App\Http\Requests\Admin\ServiceRequest;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Services\ActivityLogger;
use App\Services\MediaService;
use App\Support\HtmlSanitizer;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceController extends Controller
{
    use ManagesGallery;

    public function __construct(private readonly HtmlSanitizer $html) {}

    public function index(Request $request): View
    {
        $filters = $request->only(['q', 'estado', 'categoria']);
        $estado = $filters['estado'] ?? null;

        $services = Service::query()
            ->when($estado === 'lixo', fn ($q) => $q->onlyTrashed())
            ->when(in_array($estado, ['draft', 'published'], true), fn ($q) => $q->where('status', $estado))
            ->when($filters['categoria'] ?? null, fn ($q, $c) => $q->where('category_id', $c))
            ->when($filters['q'] ?? null, fn ($q, $term) => $q->where('title', 'like', '%'.addcslashes($term, '%_').'%'))
            ->with(['image', 'category'])
            ->withCount('gallery')
            ->ordered()
            ->get();

        return view('admin.services.index', [
            'services' => $services,
            'filters' => $filters,
            'categories' => ServiceCategory::options(),
            'trashCount' => Service::onlyTrashed()->count(),
            'sortable' => ! array_filter($filters),
        ]);
    }

    public function create(): View
    {
        return view('admin.services.form', $this->formData(new Service([
            'status' => PublishStatus::Draft, 'robots_index' => true, 'is_featured' => true, 'sort_order' => Service::max('sort_order') + 1,
        ])));
    }

    public function store(ServiceRequest $request): RedirectResponse
    {
        $service = new Service;
        $this->fillAndSave($service, $request);
        ActivityLogger::log('created', "Criou o serviço «{$service->title}»", $service);

        return redirect()->route('admin.services.edit', $service)->with('success', 'Serviço criado. Pode agora adicionar imagens à galeria.');
    }

    public function edit(Service $service): View
    {
        $service->load(['gallery.media', 'image', 'ogImage']);

        return view('admin.services.form', $this->formData($service));
    }

    public function update(ServiceRequest $request, Service $service): RedirectResponse
    {
        $was = $service->isPublished();
        $this->fillAndSave($service, $request);
        $now = $service->isPublished();
        ActivityLogger::log(
            ! $was && $now ? 'published' : ($was && ! $now ? 'unpublished' : 'updated'),
            (! $was && $now ? 'Publicou' : ($was && ! $now ? 'Despublicou' : 'Editou'))." o serviço «{$service->title}»",
            $service
        );

        return redirect()->route('admin.services.edit', $service)->with('success', 'Serviço guardado.');
    }

    /** Acções rápidas da listagem: publicar/despublicar e mostrar/esconder na homepage. */
    public function toggle(Request $request, Service $service): RedirectResponse
    {
        $action = $request->validate(['action' => ['required', 'in:publish,unpublish,feature,unfeature']])['action'];
        match ($action) {
            'publish' => $service->status = PublishStatus::Published,
            'unpublish' => $service->status = PublishStatus::Draft,
            'feature' => $service->is_featured = true,
            'unfeature' => $service->is_featured = false,
        };
        $service->updated_by = $request->user()->id;
        $service->save();

        $labels = ['publish' => 'publicado', 'unpublish' => 'despublicado', 'feature' => 'mostrado na homepage', 'unfeature' => 'retirado da homepage'];
        ActivityLogger::log(in_array($action, ['publish', 'unpublish'], true) ? $action.'ed' : 'updated', "Serviço «{$service->title}» {$labels[$action]}", $service);

        return back()->with('success', "Serviço {$labels[$action]}.");
    }

    public function sort(Request $request): JsonResponse
    {
        return $this->applySort($request, Service::query());
    }

    public function destroy(Service $service): RedirectResponse
    {
        $service->delete();
        ActivityLogger::log('deleted', "Enviou para o lixo o serviço «{$service->title}»", $service);

        return redirect()->route('admin.services.index')->with('success', 'Serviço enviado para o lixo. Pode restaurá-lo no separador «Lixo».');
    }

    public function restore(int $id): RedirectResponse
    {
        $service = Service::onlyTrashed()->findOrFail($id);
        $service->restore();
        ActivityLogger::log('updated', "Restaurou o serviço «{$service->title}»", $service);

        return redirect()->route('admin.services.edit', $service)->with('success', 'Serviço restaurado.');
    }

    public function addImages(GalleryImagesRequest $request, Service $service, MediaService $media): RedirectResponse
    {
        return $this->storeGalleryImages($request, $service, $media);
    }

    public function sortImages(Request $request, Service $service): JsonResponse
    {
        return $this->sortGallery($request, $service);
    }

    public function removeImage(Service $service, int $image): RedirectResponse
    {
        return $this->removeGalleryImage($service, $image);
    }

    protected function galleryFolder(): string
    {
        return 'servicos';
    }

    protected function galleryRoute(Model $owner): string
    {
        return route('admin.services.edit', $owner).'#galeria';
    }

    private function fillAndSave(Service $service, ServiceRequest $request): void
    {
        $data = $request->validated();
        $data['body'] = $this->html->clean($data['body'] ?? null);
        $data['items'] = isset($data['items']) ? implode("\n", lines_to_array($data['items'])) ?: null : null;
        $data['sort_order'] ??= 0;

        $service->fill($data);
        $service->updated_by = $request->user()->id;
        $service->created_by ??= $request->user()->id;
        $service->save();
    }

    private function formData(Service $service): array
    {
        return ['service' => $service, 'categories' => ServiceCategory::options()];
    }
}
