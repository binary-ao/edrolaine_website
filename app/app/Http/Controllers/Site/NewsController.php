<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\NewsPost;
use App\Models\Page;
use App\Support\Seo;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(): View
    {
        $page = Page::findPublished('noticias');

        return view('site.news.index', [
            'page' => $page,
            'seo' => $page ? Seo::forModel($page, 'website') : Seo::make('Notícias'),
            'posts' => NewsPost::published()->with(['cover', 'gallery.media'])->latestFirst()->paginate(6),
        ]);
    }

    public function show(string $slug): View
    {
        $post = NewsPost::published()->where('slug', $slug)->with(['cover', 'ogImage', 'gallery.media'])->firstOrFail();

        return view('site.news.show', [
            'post' => $post,
            'seo' => Seo::forModel($post),
            'recent' => NewsPost::published()->whereKeyNot($post->id)->with(['cover', 'gallery.media'])->latestFirst()->take(3)->get(),
        ]);
    }
}
