<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\GalleryAlbum;
use App\Models\NewsPost;
use App\Models\Page;
use App\Models\Project;
use App\Models\Service;
use App\Support\Seo;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * Pesquisa simples no conteúdo público (serviços, projectos, notícias, álbuns da galeria e páginas).
 * Alimenta a pesquisa do cabeçalho, do menu móvel, da barra lateral e da página 404 do template.
 */
class SearchController extends Controller
{
    public function __invoke(Request $request): View
    {
        $term = Str::limit(trim(strip_tags((string) $request->query('q'))), 80, '');
        $results = mb_strlen($term) >= 2 ? $this->search($term) : collect();

        $seo = Seo::make($term !== '' ? "Pesquisa: $term" : 'Pesquisa');
        $seo->index = false;

        return view('site.search', ['term' => $term, 'results' => $results, 'seo' => $seo]);
    }

    /** @return Collection<int, array{type: string, title: string, excerpt: ?string, url: string, image: ?\App\Models\Media}> */
    private function search(string $term): Collection
    {
        $like = '%'.addcslashes($term, '%_\\').'%';

        $services = Service::published()->with('image')
            ->where(fn ($q) => $q->where('title', 'like', $like)->orWhere('excerpt', 'like', $like)
                ->orWhere('body', 'like', $like)->orWhere('items', 'like', $like))
            ->ordered()->limit(20)->get()
            ->map(fn (Service $s) => ['type' => 'Serviço', 'title' => $s->title, 'excerpt' => $s->excerpt,
                'url' => route('services.show', $s->slug), 'image' => $s->primaryImage()]);

        $projects = Project::published()->with('cover')
            ->where(fn ($q) => $q->where('title', 'like', $like)->orWhere('excerpt', 'like', $like)->orWhere('description', 'like', $like))
            ->ordered()->limit(20)->get()
            ->map(fn (Project $p) => ['type' => 'Projecto', 'title' => $p->title, 'excerpt' => $p->excerpt,
                'url' => route('projects.show', $p->slug), 'image' => $p->primaryImage()]);

        $news = NewsPost::published()->with(['cover', 'gallery.media'])
            ->where(fn ($q) => $q->where('title', 'like', $like)->orWhere('excerpt', 'like', $like)->orWhere('body', 'like', $like))
            ->latestFirst()->limit(20)->get()
            ->map(fn (NewsPost $n) => ['type' => 'Notícia', 'title' => $n->title, 'excerpt' => $n->excerpt,
                'url' => $n->url(), 'image' => $n->primaryImage()]);

        $albums = GalleryAlbum::published()->whereHas('gallery')->with(['cover', 'gallery.media'])
            ->where(fn ($q) => $q->where('title', 'like', $like)->orWhere('description', 'like', $like)->orWhere('location', 'like', $like))
            ->ordered()->limit(20)->get()
            ->map(fn (GalleryAlbum $a) => ['type' => 'Galeria', 'title' => $a->title, 'excerpt' => $a->description,
                'url' => $a->url(), 'image' => $a->primaryImage()]);

        $pages = Page::published()->with('image')
            ->where('robots_index', true)
            ->where(fn ($q) => $q->where('title', 'like', $like)->orWhere('excerpt', 'like', $like)->orWhere('body', 'like', $like))
            ->limit(20)->get()
            ->map(fn (Page $p) => ['type' => 'Página', 'title' => $p->title,
                'excerpt' => $p->excerpt ?: Str::limit(strip_tags((string) $p->body), 160),
                'url' => $p->url(), 'image' => $p->primaryImage()]);

        return $services->concat($projects)->concat($news)->concat($albums)->concat($pages)->values();
    }
}
