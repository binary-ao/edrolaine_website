<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PublishStatus;
use App\Http\Controllers\Admin\Concerns\ManagesGallery;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\GalleryAlbumRequest;
use App\Http\Requests\Admin\GalleryImagesRequest;
use App\Models\GalleryAlbum;
use App\Services\ActivityLogger;
use App\Services\MediaService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Galeria de fotografias: álbuns com as respectivas imagens. */
class GalleryAlbumController extends Controller
{
    use ManagesGallery;

    public function index(Request $request): View
    {
        $filters = $request->only(['q', 'estado']);
        $estado = $filters['estado'] ?? null;

        $albums = GalleryAlbum::query()
            ->when($estado === 'lixo', fn ($q) => $q->onlyTrashed())
            ->when(in_array($estado, ['draft', 'published'], true), fn ($q) => $q->where('status', $estado))
            ->when($filters['q'] ?? null, fn ($q, $term) => $q->where(fn ($w) => $w
                ->where('title', 'like', '%'.addcslashes($term, '%_').'%')
                ->orWhere('location', 'like', '%'.addcslashes($term, '%_').'%')))
            ->with(['cover', 'gallery.media'])
            ->withCount('gallery')
            ->ordered()
            ->paginate(50)
            ->withQueryString();

        return view('admin.gallery.index', [
            'albums' => $albums,
            'filters' => $filters,
            'sortable' => ! array_filter($filters),
            'trashCount' => GalleryAlbum::onlyTrashed()->count(),
        ]);
    }

    public function create(): View
    {
        return view('admin.gallery.form', ['album' => new GalleryAlbum([
            'status' => PublishStatus::Draft, 'robots_index' => true, 'sort_order' => (int) GalleryAlbum::max('sort_order') + 1,
        ])]);
    }

    public function store(GalleryAlbumRequest $request): RedirectResponse
    {
        $album = new GalleryAlbum;
        $this->fillAndSave($album, $request);
        ActivityLogger::log('created', "Criou o álbum «{$album->title}»", $album);

        return redirect()->route('admin.gallery.edit', $album)->with('success', 'Álbum criado. Adicione agora as fotografias.');
    }

    public function edit(GalleryAlbum $album): View
    {
        $album->load(['gallery.media', 'cover', 'ogImage']);

        return view('admin.gallery.form', ['album' => $album]);
    }

    public function update(GalleryAlbumRequest $request, GalleryAlbum $album): RedirectResponse
    {
        $was = $album->isPublished();
        $this->fillAndSave($album, $request);
        $now = $album->isPublished();
        ActivityLogger::log(
            ! $was && $now ? 'published' : ($was && ! $now ? 'unpublished' : 'updated'),
            (! $was && $now ? 'Publicou' : ($was && ! $now ? 'Despublicou' : 'Editou'))." o álbum «{$album->title}»",
            $album
        );

        return redirect()->route('admin.gallery.edit', $album)->with('success', 'Álbum guardado.');
    }

    public function toggle(Request $request, GalleryAlbum $album): RedirectResponse
    {
        $action = $request->validate(['action' => ['required', 'in:publish,unpublish']])['action'];
        $album->status = $action === 'publish' ? PublishStatus::Published : PublishStatus::Draft;
        $album->updated_by = $request->user()->id;
        $album->save();

        $label = $action === 'publish' ? 'publicado' : 'despublicado';
        ActivityLogger::log($action.'ed', "Álbum «{$album->title}» {$label}", $album);

        return back()->with('success', "Álbum {$label}.");
    }

    public function sort(Request $request): JsonResponse
    {
        return $this->applySort($request, GalleryAlbum::query());
    }

    public function destroy(GalleryAlbum $album): RedirectResponse
    {
        $album->delete();
        ActivityLogger::log('deleted', "Enviou para o lixo o álbum «{$album->title}»", $album);

        return redirect()->route('admin.gallery.index')->with('success', 'Álbum enviado para o lixo. Pode restaurá-lo no separador «Lixo».');
    }

    public function restore(int $id): RedirectResponse
    {
        $album = GalleryAlbum::onlyTrashed()->findOrFail($id);
        $album->restore();
        ActivityLogger::log('updated', "Restaurou o álbum «{$album->title}»", $album);

        return redirect()->route('admin.gallery.edit', $album)->with('success', 'Álbum restaurado.');
    }

    public function addImages(GalleryImagesRequest $request, GalleryAlbum $album, MediaService $media): RedirectResponse
    {
        return $this->storeGalleryImages($request, $album, $media);
    }

    public function sortImages(Request $request, GalleryAlbum $album): JsonResponse
    {
        return $this->sortGallery($request, $album);
    }

    public function removeImage(GalleryAlbum $album, int $image): RedirectResponse
    {
        $row = $album->gallery()->whereKey($image)->first();
        if ($row && $album->cover_id === $row->media_id) {
            $album->update(['cover_id' => null]);
        }

        return $this->removeGalleryImage($album, $image);
    }

    protected function galleryFolder(): string
    {
        return 'galeria';
    }

    protected function galleryRoute(Model $owner): string
    {
        return route('admin.gallery.edit', $owner).'#galeria';
    }

    private function fillAndSave(GalleryAlbum $album, GalleryAlbumRequest $request): void
    {
        $data = $request->validated();
        $data['sort_order'] ??= 0;

        $album->fill($data);
        $album->updated_by = $request->user()->id;
        $album->created_by ??= $request->user()->id;
        $album->save();
    }
}
