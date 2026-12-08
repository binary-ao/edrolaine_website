<?php

namespace Tests\Feature;

use App\Enums\PublishStatus;
use App\Models\GalleryAlbum;
use App\Models\Media;
use App\Models\Menu;
use App\Models\NewsPost;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

/** Notícias e Galeria: CMS, páginas públicas, pesquisa, sitemap e menu "Comunicação". */
class NewsGalleryTest extends TestCase
{
    private function media(): Media
    {
        return Media::create([
            'disk' => 'uploads', 'path' => 'galeria/foto.jpg', 'original_name' => 'foto.jpg', 'mime_type' => 'image/jpeg', 'extension' => 'jpg',
            'size' => 1000, 'folder' => 'galeria', 'alt' => 'Fotografia',
        ]);
    }

    public function test_noticia_criada_no_cms_aparece_no_site_na_pesquisa_e_no_sitemap(): void
    {
        $user = $this->admin();

        $this->actingAs($user)->post(route('admin.news.store'), [
            'title' => 'Entrega de material escolar', 'excerpt' => 'Resumo da notícia.',
            'body' => '<p>Texto da notícia.</p><script>alert(1)</script>', 'published_at' => '2026-11-20', 'is_featured' => 1, 'robots_index' => 1, 'action' => 'publish',
        ])->assertRedirect()->assertSessionHasNoErrors();

        $post = NewsPost::sole();
        $this->assertSame('entrega-de-material-escolar', $post->slug);
        $this->assertTrue($post->isPublished());
        $this->assertStringNotContainsString('<script', $post->body);

        $this->get('/noticias')->assertOk()->assertSee('Entrega de material escolar')->assertSee('20 de novembro de 2026');
        $this->get('/noticias/'.$post->slug)->assertOk()->assertSee('Texto da notícia.')->assertSee('trucker__main-sitebar', false);
        $this->get('/pesquisa?q=material escolar')->assertOk()->assertSee('Notícia')->assertSee($post->url(), false);
        $this->get('/sitemap.xml')->assertOk()->assertSee($post->url(), false);
    }

    public function test_noticia_em_rascunho_ou_agendada_nao_e_publica(): void
    {
        $draft = NewsPost::create(['title' => 'Rascunho', 'status' => PublishStatus::Draft]);
        $future = NewsPost::create(['title' => 'Agendada', 'status' => PublishStatus::Published, 'published_at' => now()->addWeek()]);

        $this->get('/noticias/'.$draft->slug)->assertNotFound();
        $this->get('/noticias/'.$future->slug)->assertNotFound();
        $this->get('/noticias')->assertOk()->assertDontSee('Agendada')->assertSee('Ainda sem notícias publicadas');
    }

    public function test_noticias_em_destaque_substituem_os_exemplos_na_homepage(): void
    {
        app(\App\Support\Settings::class)->setMany(['home.show_news' => '1']);
        NewsPost::create(['title' => 'Notícia em destaque', 'excerpt' => 'Resumo.', 'status' => PublishStatus::Published, 'is_featured' => true]);
        NewsPost::create(['title' => 'Notícia fora da homepage', 'status' => PublishStatus::Published, 'is_featured' => false]);

        $this->get('/')->assertOk()->assertSee('Notícia em destaque')->assertDontSee('Notícia fora da homepage');
    }

    public function test_album_da_galeria_com_fotografias_e_publico(): void
    {
        $user = $this->admin();
        $this->actingAs($user)->post(route('admin.gallery.store'), [
            'title' => 'Entrega em Luanda', 'description' => 'Descrição do álbum.', 'event_date' => '2026-10-02', 'location' => 'Luanda', 'action' => 'publish',
        ])->assertRedirect()->assertSessionHasNoErrors();
        $album = GalleryAlbum::sole();

        // Sem fotografias, o álbum não aparece.
        $this->get('/galeria')->assertOk()->assertDontSee('Entrega em Luanda')->assertSee('Galeria em preparação');
        $this->get('/galeria/'.$album->slug)->assertNotFound();

        $this->actingAs($user)->post(route('admin.gallery.images.store', $album), ['media_ids' => [$this->media()->id], 'caption' => 'Descarga'])
            ->assertRedirect(route('admin.gallery.edit', $album).'#galeria');
        $this->assertCount(1, $album->gallery()->get());

        $this->get('/galeria')->assertOk()->assertSee('Entrega em Luanda')->assertSee('1 fotografia');
        $this->get('/galeria/'.$album->slug)->assertOk()->assertSee('data-gallery-item', false)->assertSee('Descarga');
        $this->get('/pesquisa?q=Luanda')->assertOk()->assertSee($album->url(), false);
    }

    public function test_carregar_fotografia_para_o_album(): void
    {
        $user = $this->admin();
        $album = GalleryAlbum::create(['title' => 'Álbum', 'status' => PublishStatus::Draft]);

        $this->actingAs($user)->post(route('admin.gallery.images.store', $album), [
            'files' => [UploadedFile::fake()->image('foto.jpg', 1200, 800)],
        ])->assertSessionHasNoErrors();

        $this->assertSame('galeria', $album->gallery()->first()->media->folder);
    }

    public function test_editor_gere_noticias_e_galeria(): void
    {
        $editor = $this->editor();
        $this->actingAs($editor)->get(route('admin.news.index'))->assertOk();
        $this->actingAs($editor)->get(route('admin.gallery.index'))->assertOk();
    }

    public function test_menu_comunicacao_agrupa_noticias_galeria_e_contactos(): void
    {
        $menu = Menu::create(['location' => 'header', 'name' => 'Menu principal']);
        $parent = $menu->items()->create(['label' => 'Comunicação', 'type' => 'route', 'route_name' => 'news.index', 'sort_order' => 1]);
        foreach (['news.index' => 'Notícias', 'gallery.index' => 'Galeria', 'contact' => 'Contactos'] as $route => $label) {
            $menu->items()->create(['parent_id' => $parent->id, 'label' => $label, 'type' => 'route', 'route_name' => $route]);
        }

        $html = $this->get('/galeria')->assertOk()->getContent();
        $this->assertMatchesRegularExpression('#<li class="ed-current">\s*<a href="[^"]+/noticias"[^>]*>Comunicação</a>#', $html);
        $this->assertStringContainsString('>Galeria</a>', $html);
        $this->assertStringContainsString('>Contactos</a>', $html);
    }
}
