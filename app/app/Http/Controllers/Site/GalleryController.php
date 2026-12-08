<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\GalleryAlbum;
use App\Models\Page;
use App\Support\Seo;
use Illuminate\View\View;

/** Galeria de fotografias: só aparecem os álbuns publicados que têm fotografias. */
class GalleryController extends Controller
{
    public function index(): View
    {
        $page = Page::findPublished('galeria');

        return view('site.gallery.index', [
            'page' => $page,
            'seo' => $page ? Seo::forModel($page, 'website') : Seo::make('Galeria'),
            'albums' => GalleryAlbum::published()->whereHas('gallery')
                ->with(['cover', 'gallery.media'])->withCount('gallery')
                ->ordered()->paginate(9),
        ]);
    }

    public function show(string $slug): View
    {
        $album = GalleryAlbum::published()->whereHas('gallery')->where('slug', $slug)
            ->with(['cover', 'ogImage', 'gallery.media'])->firstOrFail();

        return view('site.gallery.show', [
            'album' => $album,
            'seo' => Seo::forModel($album),
            'others' => GalleryAlbum::published()->whereHas('gallery')->whereKeyNot($album->id)
                ->with(['cover', 'gallery.media'])->ordered()->take(3)->get(),
        ]);
    }
}
