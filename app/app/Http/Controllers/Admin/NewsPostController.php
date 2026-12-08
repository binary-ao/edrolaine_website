<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PublishStatus;
use App\Http\Controllers\Admin\Concerns\ManagesGallery;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\GalleryImagesRequest;
use App\Http\Requests\Admin\NewsPostRequest;
use App\Models\NewsPost;
use App\Services\ActivityLogger;
use App\Services\MediaService;
use App\Support\HtmlSanitizer;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NewsPostController extends Controller
{
    use ManagesGallery;

    public function __construct(private readonly HtmlSanitizer $html) {}

    public function index(Request $request): View
    {
        $filters = $request->only(['q', 'estado']);
        $estado = $filters['estado'] ?? null;

        $posts = NewsPost::query()
            ->when($estado === 'lixo', fn ($q) => $q->onlyTrashed())
            ->when(in_array($estado, ['draft', 'published'], true), fn ($q) => $q->where('status', $estado))
            ->when($estado === 'destaque', fn ($q) => $q->where('is_featured', true))
            ->when($filters['q'] ?? null, fn ($q, $term) => $q->where(fn ($w) => $w
                ->where('title', 'like', '%'.addcslashes($term, '%_').'%')
                ->orWhere('excerpt', 'like', '%'.addcslashes($term, '%_').'%')))
            ->with(['cover', 'gallery.media'])
            ->withCount('gallery')
            ->orderByRaw('published_at IS NULL DESC')->latestFirst()
            ->paginate(20)
            ->withQueryString();

        return view('admin.news.index', [
            'posts' => $posts,
            'filters' => $filters,
            'trashCount' => NewsPost::onlyTrashed()->count(),
        ]);
    }

    public function create(): View
    {
        return view('admin.news.form', ['post' => new NewsPost(['status' => PublishStatus::Draft, 'robots_index' => true, 'is_featured' => true])]);
    }

    public function store(NewsPostRequest $request): RedirectResponse
    {
        $post = new NewsPost;
        $this->fillAndSave($post, $request);
        ActivityLogger::log('created', "Criou a notícia «{$post->title}»", $post);

        return redirect()->route('admin.news.edit', $post)->with('success', 'Notícia criada. Pode agora adicionar imagens à galeria da notícia.');
    }

    public function edit(NewsPost $post): View
    {
        $post->load(['gallery.media', 'cover', 'ogImage']);

        return view('admin.news.form', ['post' => $post]);
    }

    public function update(NewsPostRequest $request, NewsPost $post): RedirectResponse
    {
        $was = $post->isPublished();
        $this->fillAndSave($post, $request);
        $now = $post->isPublished();
        ActivityLogger::log(
            ! $was && $now ? 'published' : ($was && ! $now ? 'unpublished' : 'updated'),
            (! $was && $now ? 'Publicou' : ($was && ! $now ? 'Despublicou' : 'Editou'))." a notícia «{$post->title}»",
            $post
        );

        return redirect()->route('admin.news.edit', $post)->with('success', 'Notícia guardada.');
    }

    public function toggle(Request $request, NewsPost $post): RedirectResponse
    {
        $action = $request->validate(['action' => ['required', 'in:publish,unpublish,feature,unfeature']])['action'];
        match ($action) {
            'publish' => $post->status = PublishStatus::Published,
            'unpublish' => $post->status = PublishStatus::Draft,
            'feature' => $post->is_featured = true,
            'unfeature' => $post->is_featured = false,
        };
        $post->updated_by = $request->user()->id;
        $post->save();

        $labels = ['publish' => 'publicada', 'unpublish' => 'despublicada', 'feature' => 'mostrada na homepage', 'unfeature' => 'retirada da homepage'];
        ActivityLogger::log(in_array($action, ['publish', 'unpublish'], true) ? $action.'ed' : 'updated', "Notícia «{$post->title}» {$labels[$action]}", $post);

        return back()->with('success', "Notícia {$labels[$action]}.");
    }

    public function destroy(NewsPost $post): RedirectResponse
    {
        $post->delete();
        ActivityLogger::log('deleted', "Enviou para o lixo a notícia «{$post->title}»", $post);

        return redirect()->route('admin.news.index')->with('success', 'Notícia enviada para o lixo. Pode restaurá-la no separador «Lixo».');
    }

    public function restore(int $id): RedirectResponse
    {
        $post = NewsPost::onlyTrashed()->findOrFail($id);
        $post->restore();
        ActivityLogger::log('updated', "Restaurou a notícia «{$post->title}»", $post);

        return redirect()->route('admin.news.edit', $post)->with('success', 'Notícia restaurada.');
    }

    public function addImages(GalleryImagesRequest $request, NewsPost $post, MediaService $media): RedirectResponse
    {
        return $this->storeGalleryImages($request, $post, $media);
    }

    public function sortImages(Request $request, NewsPost $post): JsonResponse
    {
        return $this->sortGallery($request, $post);
    }

    public function removeImage(NewsPost $post, int $image): RedirectResponse
    {
        return $this->removeGalleryImage($post, $image);
    }

    protected function galleryFolder(): string
    {
        return 'noticias';
    }

    protected function galleryRoute(Model $owner): string
    {
        return route('admin.news.edit', $owner).'#galeria';
    }

    private function fillAndSave(NewsPost $post, NewsPostRequest $request): void
    {
        $data = $request->validated();
        $data['body'] = $this->html->clean($data['body'] ?? null);
        // Sem data indicada, mantém a existente (ou a data da primeira publicação).
        if (empty($data['published_at'])) {
            unset($data['published_at']);
        }

        $post->fill($data);
        $post->updated_by = $request->user()->id;
        $post->created_by ??= $request->user()->id;
        $post->save();
    }
}
