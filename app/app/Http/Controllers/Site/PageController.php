<?php

namespace App\Http\Controllers\Site;

use App\Enums\BlockGroup;
use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\ContentBlock;
use App\Models\Page;
use App\Models\Partner;
use App\Models\Testimonial;
use App\Support\Seo;
use App\Support\Settings;
use Illuminate\View\View;

/**
 * Páginas institucionais: Sobre nós, Clientes, Parceiros e páginas livres do CMS.
 */
class PageController extends Controller
{
    /** Sobre nós — layout "About" do Trucker; as secções opcionais controlam-se em Configurações › Sobre nós. */
    public function about(Settings $settings): View
    {
        $page = Page::findPublished('sobre-nos');
        $show = fn (string $key) => $settings->bool("about.show_$key");

        return view('site.about', [
            'page' => $page,
            'seo' => $page ? Seo::forModel($page, 'website') : Seo::make('Sobre nós'),
            'values' => ContentBlock::forGroup(BlockGroup::Values),
            'progress' => $show('progress') ? ContentBlock::forGroup(BlockGroup::Stats)->take(2) : collect(),
            'team' => $show('team') ? ContentBlock::published()->where('group', BlockGroup::Team->value)->ordered()->with('media')->take(3)->get() : collect(),
            'faqs' => $show('faq') ? ContentBlock::forGroup(BlockGroup::Faq)->take(6) : collect(),
            'testimonials' => $show('testimonials') ? Testimonial::visible()->ordered()->with('photo')->take(6)->get() : collect(),
        ]);
    }

    public function clients(): View
    {
        $page = Page::findPublished('clientes');

        return view('site.clients', [
            'page' => $page,
            'seo' => $page ? Seo::forModel($page, 'website') : Seo::make('Clientes'),
            'clients' => Client::visible()->ordered()->with('logo')->get(),
        ]);
    }

    public function partners(): View
    {
        $page = Page::findPublished('parceiros');

        return view('site.partners', [
            'page' => $page,
            'seo' => $page ? Seo::forModel($page, 'website') : Seo::make('Parceiros'),
            'partners' => Partner::visible()->ordered()->with('logo')->get(),
        ]);
    }

    /** Páginas livres (ex.: política de privacidade). As páginas de sistema redireccionam para a sua rota. */
    public function show(string $slug)
    {
        $page = Page::findPublished($slug);
        abort_unless($page, 404);

        if (isset(Page::SYSTEM_ROUTES[$page->slug])) {
            return redirect()->to($page->url(), 301);
        }

        return view('site.page', ['page' => $page, 'seo' => Seo::forModel($page, 'article')]);
    }
}
