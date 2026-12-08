<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('acronym', 30)->nullable();      // ex.: ESPB
            $table->string('location', 120)->nullable();    // província / município
            $table->string('sector', 120)->nullable();      // ex.: Ensino superior
            $table->string('description', 500)->nullable();
            $table->string('website')->nullable();
            $table->foreignId('logo_id')->nullable()->constrained('media')->nullOnDelete();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->boolean('is_featured')->default(true);  // mostrar na homepage
            $table->timestamps();

            $table->index(['is_published', 'sort_order']);
        });

        Schema::create('partners', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('collaboration_area', 150)->nullable(); // área de colaboração
            $table->string('description', 500)->nullable();
            $table->string('website')->nullable();
            $table->foreignId('logo_id')->nullable()->constrained('media')->nullOnDelete();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->boolean('is_featured')->default(true);
            $table->timestamps();

            $table->index(['is_published', 'sort_order']);
        });

        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->string('author_name', 120);
            $table->string('author_role', 120)->nullable();
            $table->string('organization', 150)->nullable();
            $table->text('quote');
            $table->foreignId('photo_id')->nullable()->constrained('media')->nullOnDelete();
            $table->boolean('is_authorized')->default(false); // autorização escrita do autor
            $table->boolean('is_example')->default(false);    // texto de exemplo, a substituir
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(false);
            $table->timestamps();

            $table->index(['is_published', 'sort_order']);
        });

        // Valores, diferenciais, etapas do processo e indicadores.
        Schema::create('content_blocks', function (Blueprint $table) {
            $table->id();
            $table->string('group', 30);
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->text('body')->nullable();
            $table->string('icon', 60)->nullable();
            $table->string('value', 40)->nullable();        // valor numérico dos indicadores
            $table->foreignId('media_id')->nullable()->constrained('media')->nullOnDelete();
            $table->string('link_url', 500)->nullable();    // botão/ligação (slides, planos, notícias)
            $table->string('link_label', 80)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->boolean('is_example')->default(false);  // conteúdo de exemplo, a substituir antes de activar a secção
            $table->string('notes', 500)->nullable();       // nota interna, nunca publicada
            $table->timestamps();

            $table->index(['group', 'is_published', 'sort_order']);
        });

        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->string('excerpt', 600)->nullable();
            $table->longText('body')->nullable();           // HTML sanitizado
            $table->foreignId('image_id')->nullable()->constrained('media')->nullOnDelete();
            $table->boolean('is_published')->default(true);
            $table->boolean('is_system')->default(false);   // usada por uma rota do site: não pode ser apagada
            $table->string('meta_title', 70)->nullable();
            $table->string('meta_description', 170)->nullable();
            $table->foreignId('og_image_id')->nullable()->constrained('media')->nullOnDelete();
            $table->boolean('robots_index')->default(true);
            $table->string('canonical_url')->nullable();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // Informação institucional e configurações (chave/valor).
        Schema::create('company_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key', 100)->unique();
            $table->longText('value')->nullable();
            $table->timestamps();
        });

        Schema::create('social_links', function (Blueprint $table) {
            $table->id();
            $table->string('network', 30);                  // facebook, instagram, linkedin…
            $table->string('label', 60);
            $table->string('url');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
        });

        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->string('location', 30)->unique();       // header | footer
            $table->string('name', 80);
            $table->timestamps();
        });

        Schema::create('menu_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('menu_id')->constrained('menus')->cascadeOnDelete();
            $table->foreignId('parent_id')->nullable()->constrained('menu_items')->cascadeOnDelete();
            $table->string('label', 80);
            $table->string('type', 20);                     // route | page | service | url
            $table->string('route_name', 80)->nullable();   // type = route
            $table->foreignId('page_id')->nullable()->constrained('pages')->cascadeOnDelete();
            $table->foreignId('service_id')->nullable()->constrained('services')->cascadeOnDelete();
            $table->string('url')->nullable();              // type = url
            $table->boolean('open_in_new_tab')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['menu_id', 'parent_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menu_items');
        Schema::dropIfExists('menus');
        Schema::dropIfExists('social_links');
        Schema::dropIfExists('company_settings');
        Schema::dropIfExists('pages');
        Schema::dropIfExists('content_blocks');
        Schema::dropIfExists('testimonials');
        Schema::dropIfExists('partners');
        Schema::dropIfExists('clients');
    }
};
