<?php

namespace App\Http\Controllers\Site;

use App\Enums\BlockGroup;
use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\ContentBlock;
use App\Models\NewsPost;
use App\Models\Page;
use App\Models\Partner;
use App\Models\Project;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\Testimonial;
use App\Support\Seo;
use App\Support\Settings;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

/**
 * Homepage — estrutura e ordem das secções do template Trucker (Home 1).
 * Cada secção pode ser escondida no CMS (Homepage); as secções escondidas não fazem consultas.
 */
class HomeController extends Controller
{
    public function __invoke(Request $request, Settings $settings): View
    {
        $show = fn (string $key) => $settings->bool("home.show_$key");

        $services = Service::published()->ordered()->with(['image', 'category'])->get();

        if ($show('booking')) {
            // Marca de tempo para o filtro anti-spam do formulário de pedidos de proposta.
            $request->session()->put('quotation_form_started_at', now()->timestamp);
        }

        return view('site.home', [
            'seo' => Seo::make(),
            'show' => $show,
            'slides' => ContentBlock::published()->where('group', BlockGroup::Slides->value)->ordered()->with('media')->get(),
            'services' => $services,
            'areas' => $show('areas') || $show('booking') ? $this->areas($services) : collect(),
            'differentials' => $show('booking') ? ContentBlock::forGroup(BlockGroup::Differentials) : collect(),
            'stats' => $show('stats') ? ContentBlock::forGroup(BlockGroup::Stats)->take(4) : collect(),
            'team' => $show('team') ? ContentBlock::published()->where('group', BlockGroup::Team->value)->ordered()->with('media')->take(3)->get() : collect(),
            'carousel' => $show('carousel') ? $this->carousel($services) : collect(),
            'process' => $show('process') ? ContentBlock::published()->where('group', BlockGroup::Process->value)->ordered()->with('media')->take(4)->get() : collect(),
            'faqs' => $show('faq') ? ContentBlock::forGroup(BlockGroup::Faq)->take(6) : collect(),
            'plans' => $show('pricing') ? ContentBlock::forGroup(BlockGroup::Pricing)->take(3) : collect(),
            'testimonials' => $show('testimonials') ? Testimonial::visible()->ordered()->with('photo')->take(6)->get() : collect(),
            'news' => $show('news') ? $this->news() : collect(),
            'brands' => $show('brands') ? $this->brands() : collect(),
            'privacy' => Page::published()->where('slug', 'politica-de-privacidade')->value('slug'),
        ]);
    }

    /** Categorias de serviços de primeiro nível, com os respectivos serviços publicados. */
    private function areas(Collection $services): Collection
    {
        return ServiceCategory::query()->whereNull('parent_id')->where('is_published', true)->ordered()->get()
            ->map(function (ServiceCategory $category) use ($services) {
                $category->setRelation('publishedServices', $services->where('category_id', $category->id)->values());

                return $category;
            })
            ->filter(fn ($category) => $category->publishedServices->isNotEmpty())
            ->values();
    }

    /** Carrossel: projectos publicados; enquanto não existirem, os serviços com imagem. */
    private function carousel(Collection $services): Collection
    {
        $projects = Project::published()->ordered()->with(['cover', 'gallery.media'])->get()
            ->filter(fn (Project $p) => $p->primaryImage())
            ->map(fn (Project $p) => [
                'title' => $p->title, 'text' => $p->excerpt, 'url' => route('projects.show', $p->slug),
                'image' => $p->primaryImage(), 'illustrative' => $p->is_illustrative || $p->primaryImage()?->is_placeholder,
            ]);

        if ($projects->isNotEmpty()) {
            return $projects->values();
        }

        return $services->filter(fn (Service $s) => $s->primaryImage())
            ->map(fn (Service $s) => [
                'title' => $s->title, 'text' => $s->excerpt, 'url' => route('services.show', $s->slug),
                'image' => $s->primaryImage(), 'illustrative' => (bool) $s->primaryImage()?->is_placeholder,
            ])->values();
    }

    /**
     * Notícias da homepage: as notícias publicadas marcadas para a homepage (CMS › Notícias);
     * enquanto não existirem, os blocos de Conteúdos › Notícias.
     *
     * @return Collection<int, array{title: string, date: ?string, text: ?string, image: ?\App\Models\Media, url: ?string, label: string}>
     */
    private function news(): Collection
    {
        $posts = NewsPost::published()->where('is_featured', true)->with(['cover', 'gallery.media'])->latestFirst()->take(3)->get();
        if ($posts->isNotEmpty()) {
            return $posts->map(fn (NewsPost $p) => [
                'title' => $p->title, 'date' => $p->published_at?->translatedFormat('d M Y'), 'text' => $p->excerpt,
                'image' => $p->primaryImage(), 'url' => $p->url(), 'label' => 'Ler notícia',
            ]);
        }

        return ContentBlock::published()->where('group', BlockGroup::News->value)->ordered()->with('media')->take(3)->get()
            ->map(fn (ContentBlock $b) => [
                'title' => $b->title, 'date' => $b->subtitle, 'text' => $b->body,
                'image' => $b->media, 'url' => $b->href(), 'label' => $b->link_label ?: 'Ler mais',
            ]);
    }

    /** Faixa de marcas: parceiros e clientes em destaque (logótipo ou nome em texto). */
    private function brands(): Collection
    {
        $partners = Partner::visible()->where('is_featured', true)->ordered()->with('logo')->get()
            ->map(fn (Partner $p) => ['name' => $p->name, 'logo' => $p->logo, 'url' => $p->website]);
        $clients = Client::visible()->where('is_featured', true)->ordered()->with('logo')->get()
            ->map(fn (Client $c) => ['name' => $c->displayName(), 'logo' => $c->logo, 'url' => null]);

        return $partners->concat($clients)->values();
    }
}
