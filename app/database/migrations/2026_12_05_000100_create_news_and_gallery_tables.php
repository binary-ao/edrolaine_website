<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Notícias (com galeria própria) e Galeria (álbuns de fotografias).
 *
 * Numa instalação já existente, cria também as páginas de sistema "Notícias" e "Galeria",
 * as permissões novas para os perfis Administrador e Editor, e o item "Comunicação" no menu
 * principal (Notícias, Galeria, Contactos). Numa instalação nova, isso fica a cargo dos seeders.
 */
return new class extends Migration
{
    private function seo(Blueprint $table): void
    {
        $table->string('meta_title', 70)->nullable();
        $table->string('meta_description', 170)->nullable();
        $table->foreignId('og_image_id')->nullable()->constrained('media')->nullOnDelete();
        $table->boolean('robots_index')->default(true);
        $table->string('canonical_url')->nullable();
    }

    public function up(): void
    {
        Schema::create('news_posts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('excerpt', 500)->nullable();
            $table->longText('body')->nullable();            // HTML sanitizado
            $table->foreignId('cover_id')->nullable()->constrained('media')->nullOnDelete();
            $table->boolean('is_featured')->default(true);   // mostrar na homepage
            $table->string('status', 20)->default('draft');
            $table->timestamp('published_at')->nullable();   // data mostrada na notícia
            $this->seo($table);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'published_at']);
        });

        Schema::create('news_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('news_post_id')->constrained('news_posts')->cascadeOnDelete();
            $table->foreignId('media_id')->constrained('media')->restrictOnDelete();
            $table->string('caption')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['news_post_id', 'media_id']);
            $table->index(['news_post_id', 'sort_order']);
        });

        Schema::create('gallery_albums', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('description', 1000)->nullable();
            $table->date('event_date')->nullable();
            $table->string('location', 200)->nullable();
            $table->foreignId('cover_id')->nullable()->constrained('media')->nullOnDelete();
            $table->unsignedInteger('sort_order')->default(0);
            $table->string('status', 20)->default('draft');
            $table->timestamp('published_at')->nullable();
            $this->seo($table);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'sort_order']);
        });

        Schema::create('gallery_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('gallery_album_id')->constrained('gallery_albums')->cascadeOnDelete();
            $table->foreignId('media_id')->constrained('media')->restrictOnDelete();
            $table->string('caption')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['gallery_album_id', 'media_id']);
            $table->index(['gallery_album_id', 'sort_order']);
        });

        $this->updateExistingInstall();
    }

    public function down(): void
    {
        Schema::dropIfExists('gallery_images');
        Schema::dropIfExists('gallery_albums');
        Schema::dropIfExists('news_images');
        Schema::dropIfExists('news_posts');
    }

    /** Só actua quando já existe conteúdo (menu principal criado pelo seeder). */
    private function updateExistingInstall(): void
    {
        $header = DB::table('menus')->where('location', 'header')->first();
        if (! $header) {
            return;
        }
        $now = now();

        // Páginas de sistema: título, texto de introdução e imagem do cabeçalho editáveis no CMS.
        $heroImage = DB::table('pages')->where('slug', 'contactos')->value('image_id');
        foreach ([
            'noticias' => ['Notícias', 'Novidades e comunicados da EDROLAINE.'],
            'galeria' => ['Galeria', 'Fotografias das actividades da EDROLAINE.'],
        ] as $slug => [$title, $subtitle]) {
            if (! DB::table('pages')->where('slug', $slug)->exists()) {
                DB::table('pages')->insert([
                    'slug' => $slug, 'title' => $title, 'subtitle' => $subtitle, 'image_id' => $heroImage,
                    'is_published' => true, 'is_system' => true, 'meta_description' => $subtitle,
                    'robots_index' => true, 'created_at' => $now, 'updated_at' => $now,
                ]);
            }
        }

        // Permissões novas, atribuídas aos perfis que já gerem conteúdos.
        $order = (int) DB::table('permissions')->max('sort_order');
        foreach (['news.manage' => 'Gerir notícias', 'gallery.manage' => 'Gerir a galeria de fotografias'] as $key => $label) {
            if (! DB::table('permissions')->where('key', $key)->exists()) {
                DB::table('permissions')->insert(['key' => $key, 'label' => $label, 'group' => 'Conteúdos', 'sort_order' => ++$order, 'created_at' => $now, 'updated_at' => $now]);
            }
            $permissionId = DB::table('permissions')->where('key', $key)->value('id');
            foreach (DB::table('roles')->whereIn('slug', ['admin', 'editor'])->pluck('id') as $roleId) {
                DB::table('role_permissions')->insertOrIgnore(['role_id' => $roleId, 'permission_id' => $permissionId]);
            }
        }

        // Menu principal: "Comunicação" › Notícias, Galeria, Contactos (no lugar do item "Contactos").
        $items = DB::table('menu_items')->where('menu_id', $header->id);
        if ((clone $items)->where('route_name', 'news.index')->exists()) {
            return;
        }
        $contact = (clone $items)->whereNull('parent_id')->where('type', 'route')->where('route_name', 'contact')->first();
        $sort = $contact->sort_order ?? ((int) (clone $items)->whereNull('parent_id')->max('sort_order') + 1);

        $parentId = DB::table('menu_items')->insertGetId([
            'menu_id' => $header->id, 'label' => 'Comunicação', 'type' => 'route', 'route_name' => 'news.index',
            'open_in_new_tab' => false, 'is_active' => true, 'sort_order' => $sort, 'created_at' => $now, 'updated_at' => $now,
        ]);
        foreach ([['news.index', 'Notícias'], ['gallery.index', 'Galeria']] as $i => [$route, $label]) {
            DB::table('menu_items')->insert([
                'menu_id' => $header->id, 'parent_id' => $parentId, 'label' => $label, 'type' => 'route', 'route_name' => $route,
                'open_in_new_tab' => false, 'is_active' => true, 'sort_order' => $i + 1, 'created_at' => $now, 'updated_at' => $now,
            ]);
        }
        if ($contact) {
            DB::table('menu_items')->where('id', $contact->id)->update(['parent_id' => $parentId, 'sort_order' => 3, 'updated_at' => $now]);
        } else {
            DB::table('menu_items')->insert([
                'menu_id' => $header->id, 'parent_id' => $parentId, 'label' => 'Contactos', 'type' => 'route', 'route_name' => 'contact',
                'open_in_new_tab' => false, 'is_active' => true, 'sort_order' => 3, 'created_at' => $now, 'updated_at' => $now,
            ]);
        }
    }
};
