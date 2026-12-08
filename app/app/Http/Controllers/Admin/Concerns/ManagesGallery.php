<?php

namespace App\Http\Controllers\Admin\Concerns;

use App\Http\Requests\Admin\GalleryImagesRequest;
use App\Models\Media;
use App\Services\ActivityLogger;
use App\Services\MediaService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use RuntimeException;

/**
 * Galeria de imagens de serviços e projectos (tabelas service_images / project_images).
 */
trait ManagesGallery
{
    use SortsRecords;

    abstract protected function galleryFolder(): string;

    abstract protected function galleryRoute(Model $owner): string;

    protected function storeGalleryImages(GalleryImagesRequest $request, Model $owner, MediaService $media): RedirectResponse
    {
        $data = $request->validated();
        $next = (int) $owner->gallery()->max('sort_order') + 1;
        $existing = $owner->gallery()->pluck('media_id')->all();
        $count = 0;

        foreach ($request->file('files', []) as $file) {
            try {
                $item = $media->store($file, [
                    'folder' => $this->galleryFolder(),
                    'title' => $owner->title,
                    'alt' => $data['caption'] ?? $owner->title,
                    'is_placeholder' => $data['is_placeholder'] ?? false,
                ]);
            } catch (RuntimeException $e) {
                return redirect()->to($this->galleryRoute($owner))
                    ->withErrors(['files' => $e->getMessage().($count ? " ({$count} imagem(ns) já adicionada(s).)" : '')]);
            }
            $owner->gallery()->create(['media_id' => $item->id, 'caption' => $data['caption'] ?? null, 'sort_order' => $next++]);
            $existing[] = $item->id;
            $count++;
        }

        foreach (Media::whereIn('id', $data['media_ids'] ?? [])->images()->get() as $item) {
            if (in_array($item->id, $existing, true)) {
                continue;
            }
            $owner->gallery()->create(['media_id' => $item->id, 'caption' => $data['caption'] ?? null, 'sort_order' => $next++]);
            $existing[] = $item->id;
            $count++;
        }

        ActivityLogger::log('uploaded', "Adicionou {$count} imagem(ns) à galeria de «{$owner->title}»", $owner);

        return redirect()->to($this->galleryRoute($owner))->with('success', "{$count} imagem(ns) adicionada(s) à galeria.");
    }

    protected function sortGallery(Request $request, Model $owner): JsonResponse
    {
        return $this->applySort($request, $owner->gallery()->getQuery());
    }

    /** Remove a imagem da galeria; o ficheiro continua na biblioteca de media. */
    protected function removeGalleryImage(Model $owner, int $imageId): RedirectResponse
    {
        $image = $owner->gallery()->whereKey($imageId)->firstOrFail();
        $image->delete();
        ActivityLogger::log('deleted', "Removeu uma imagem da galeria de «{$owner->title}»", $owner);

        return redirect()->to($this->galleryRoute($owner))->with('success', 'Imagem removida da galeria. O ficheiro continua na biblioteca de media.');
    }
}
