<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\GalleryAlbum;
use App\Models\NewsPost;
use App\Models\Page;
use App\Models\Project;
use App\Models\Service;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    public function sitemap(): Response
    {
        $indexable = (bool) (int) setting('seo.robots_index', '1');
        $urls = collect();

        if ($indexable) {
            $systemPages = Page::whereIn('slug', array_keys(Page::SYSTEM_ROUTES))->get()->keyBy('slug');
            $urls->push(['loc' => route('home'), 'lastmod' => null, 'priority' => '1.0']);
            foreach (Page::SYSTEM_ROUTES as $slug => $route) {
                $page = $systemPages->get($slug);
                if ($page && (! $page->is_published || ! $page->robots_index)) {
                    continue;
                }
                $urls->push(['loc' => route($route), 'lastmod' => $page?->updated_at, 'priority' => '0.8']);
            }
            Service::published()->where('robots_index', true)->ordered()->get(['slug', 'updated_at'])
                ->each(fn ($s) => $urls->push(['loc' => route('services.show', $s->slug), 'lastmod' => $s->updated_at, 'priority' => '0.7']));
            Project::published()->where('robots_index', true)->ordered()->get(['slug', 'updated_at'])
                ->each(fn ($p) => $urls->push(['loc' => route('projects.show', $p->slug), 'lastmod' => $p->updated_at, 'priority' => '0.6']));
            NewsPost::published()->where('robots_index', true)->latestFirst()->get(['slug', 'updated_at'])
                ->each(fn ($n) => $urls->push(['loc' => route('news.show', $n->slug), 'lastmod' => $n->updated_at, 'priority' => '0.6']));
            GalleryAlbum::published()->whereHas('gallery')->where('robots_index', true)->ordered()->get(['id', 'slug', 'updated_at'])
                ->each(fn ($a) => $urls->push(['loc' => route('gallery.show', $a->slug), 'lastmod' => $a->updated_at, 'priority' => '0.5']));
            Page::published()->where('robots_index', true)->whereNotIn('slug', array_keys(Page::SYSTEM_ROUTES))->get(['slug', 'updated_at'])
                ->each(fn ($p) => $urls->push(['loc' => route('pages.show', $p->slug), 'lastmod' => $p->updated_at, 'priority' => '0.3']));
        }

        return response()->view('site.sitemap', ['urls' => $urls], 200)->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots(): Response
    {
        $lines = (bool) (int) setting('seo.robots_index', '1')
            ? ['User-agent: *', 'Disallow: /admin', 'Disallow: /solicitar-proposta?', '', 'Sitemap: '.route('sitemap')]
            : ['User-agent: *', 'Disallow: /'];

        return response(implode("\n", $lines)."\n", 200)->header('Content-Type', 'text/plain; charset=UTF-8');
    }
}
