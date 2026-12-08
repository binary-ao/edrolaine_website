<?php

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\ContentBlockController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GalleryAlbumController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\NewsPostController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\PartnerController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ProjectCategoryController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\QuotationController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\ServiceCategoryController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SocialLinkController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| CMS — prefixo /admin, nomes "admin.*"
|--------------------------------------------------------------------------
| Cada grupo exige a permissão correspondente (config/permissions.php).
| O Super Administrador tem acesso a tudo (Gate::before).
*/

Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'create'])->name('login');
    Route::post('login', [LoginController::class, 'store'])->name('login.store');

    Route::get('recuperar-password', [PasswordResetController::class, 'request'])->name('password.request');
    Route::post('recuperar-password', [PasswordResetController::class, 'email'])
        ->middleware('throttle:password-reset')->name('password.email');
    Route::get('redefinir-password/{token}', [PasswordResetController::class, 'reset'])->name('password.reset');
    Route::post('redefinir-password', [PasswordResetController::class, 'update'])->name('password.update');
});

Route::middleware(['auth', 'active'])->group(function () {
    Route::post('logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('/', DashboardController::class)->name('dashboard');

    Route::get('perfil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('perfil', [ProfileController::class, 'update'])->name('profile.update');

    // Páginas
    Route::middleware('can:pages.manage')->group(function () {
        Route::resource('paginas', PageController::class)->except('show')
            ->parameters(['paginas' => 'page'])->names('pages');
    });

    // Serviços e categorias de serviços
    Route::middleware('can:services.manage')->group(function () {
        Route::post('servicos/ordenar', [ServiceController::class, 'sort'])->name('services.sort');
        Route::resource('servicos', ServiceController::class)->except('show')
            ->parameters(['servicos' => 'service'])->names('services');
        Route::patch('servicos/{service}/estado', [ServiceController::class, 'toggle'])->name('services.toggle');
        Route::patch('servicos/{id}/restaurar', [ServiceController::class, 'restore'])->whereNumber('id')->name('services.restore');
        Route::post('servicos/{service}/galeria', [ServiceController::class, 'addImages'])->name('services.images.store');
        Route::post('servicos/{service}/galeria/ordenar', [ServiceController::class, 'sortImages'])->name('services.images.sort');
        Route::delete('servicos/{service}/galeria/{image}', [ServiceController::class, 'removeImage'])->name('services.images.destroy');

        Route::resource('categorias-servicos', ServiceCategoryController::class)->except('show')
            ->parameters(['categorias-servicos' => 'category'])->names('service-categories');
    });

    // Projectos e categorias de projectos
    Route::middleware('can:projects.manage')->group(function () {
        Route::resource('projectos', ProjectController::class)->except('show')
            ->parameters(['projectos' => 'project'])->names('projects');
        Route::patch('projectos/{project}/estado', [ProjectController::class, 'toggle'])->name('projects.toggle');
        Route::patch('projectos/{id}/restaurar', [ProjectController::class, 'restore'])->whereNumber('id')->name('projects.restore');
        Route::post('projectos/{project}/galeria', [ProjectController::class, 'addImages'])->name('projects.images.store');
        Route::post('projectos/{project}/galeria/ordenar', [ProjectController::class, 'sortImages'])->name('projects.images.sort');
        Route::delete('projectos/{project}/galeria/{image}', [ProjectController::class, 'removeImage'])->name('projects.images.destroy');

        Route::resource('categorias-projectos', ProjectCategoryController::class)->except('show')
            ->parameters(['categorias-projectos' => 'category'])->names('project-categories');
    });

    // Notícias
    Route::middleware('can:news.manage')->group(function () {
        Route::resource('noticias', NewsPostController::class)->except('show')
            ->parameters(['noticias' => 'post'])->names('news');
        Route::patch('noticias/{post}/estado', [NewsPostController::class, 'toggle'])->name('news.toggle');
        Route::patch('noticias/{id}/restaurar', [NewsPostController::class, 'restore'])->whereNumber('id')->name('news.restore');
        Route::post('noticias/{post}/galeria', [NewsPostController::class, 'addImages'])->name('news.images.store');
        Route::post('noticias/{post}/galeria/ordenar', [NewsPostController::class, 'sortImages'])->name('news.images.sort');
        Route::delete('noticias/{post}/galeria/{image}', [NewsPostController::class, 'removeImage'])->name('news.images.destroy');
    });

    // Galeria de fotografias (álbuns)
    Route::middleware('can:gallery.manage')->group(function () {
        Route::post('galeria/ordenar', [GalleryAlbumController::class, 'sort'])->name('gallery.sort');
        Route::resource('galeria', GalleryAlbumController::class)->except('show')
            ->parameters(['galeria' => 'album'])->names('gallery');
        Route::patch('galeria/{album}/estado', [GalleryAlbumController::class, 'toggle'])->name('gallery.toggle');
        Route::patch('galeria/{id}/restaurar', [GalleryAlbumController::class, 'restore'])->whereNumber('id')->name('gallery.restore');
        Route::post('galeria/{album}/fotografias', [GalleryAlbumController::class, 'addImages'])->name('gallery.images.store');
        Route::post('galeria/{album}/fotografias/ordenar', [GalleryAlbumController::class, 'sortImages'])->name('gallery.images.sort');
        Route::delete('galeria/{album}/fotografias/{image}', [GalleryAlbumController::class, 'removeImage'])->name('gallery.images.destroy');
    });

    Route::middleware('can:clients.manage')->group(function () {
        Route::post('clientes/ordenar', [ClientController::class, 'sort'])->name('clients.sort');
        Route::resource('clientes', ClientController::class)->except('show')
            ->parameters(['clientes' => 'client'])->names('clients');
    });

    Route::middleware('can:partners.manage')->group(function () {
        Route::post('parceiros/ordenar', [PartnerController::class, 'sort'])->name('partners.sort');
        Route::resource('parceiros', PartnerController::class)->except('show')
            ->parameters(['parceiros' => 'partner'])->names('partners');
    });

    Route::middleware('can:testimonials.manage')->group(function () {
        Route::resource('testemunhos', TestimonialController::class)->except('show')
            ->parameters(['testemunhos' => 'testimonial'])->names('testimonials');
    });

    // Conteúdos institucionais (valores, diferenciais, processo, indicadores) e homepage
    Route::middleware('can:content.manage')->group(function () {
        Route::post('conteudos/ordenar', [ContentBlockController::class, 'sort'])->name('blocks.sort');
        Route::resource('conteudos', ContentBlockController::class)->except('show')
            ->parameters(['conteudos' => 'block'])->names('blocks');
        Route::get('homepage', [SettingController::class, 'homepage'])->name('homepage.edit');
        Route::put('homepage', [SettingController::class, 'updateHomepage'])->name('homepage.update');
    });

    // Biblioteca de media
    Route::middleware('can:media.manage')->group(function () {
        Route::get('media', [MediaController::class, 'index'])->name('media.index');
        Route::get('media/seleccionar', [MediaController::class, 'picker'])->name('media.picker');
        Route::post('media', [MediaController::class, 'store'])->name('media.store');
        Route::get('media/{media}', [MediaController::class, 'edit'])->name('media.edit');
        Route::put('media/{media}', [MediaController::class, 'update'])->name('media.update');
        Route::post('media/{media}/substituir', [MediaController::class, 'replace'])->name('media.replace');
        Route::delete('media/{media}', [MediaController::class, 'destroy'])->name('media.destroy');
    });

    // Menus
    Route::middleware('can:menus.manage')->group(function () {
        Route::get('menus/{menu}', [MenuController::class, 'edit'])->name('menus.edit');
        Route::post('menus/{menu}/itens', [MenuController::class, 'store'])->name('menus.items.store');
        Route::put('menus/{menu}/itens/{item}', [MenuController::class, 'update'])->name('menus.items.update');
        Route::delete('menus/{menu}/itens/{item}', [MenuController::class, 'destroy'])->name('menus.items.destroy');
        Route::post('menus/{menu}/ordenar', [MenuController::class, 'sort'])->name('menus.sort');
    });

    // Mensagens de contacto
    Route::middleware('can:messages.manage')->group(function () {
        Route::get('mensagens', [MessageController::class, 'index'])->name('messages.index');
        Route::post('mensagens/accao', [MessageController::class, 'bulk'])->name('messages.bulk');
        Route::get('mensagens/{message}', [MessageController::class, 'show'])->name('messages.show');
        Route::patch('mensagens/{message}', [MessageController::class, 'update'])->name('messages.update');
        Route::delete('mensagens/{message}', [MessageController::class, 'destroy'])->name('messages.destroy');
    });

    // Pedidos de proposta
    Route::middleware('can:quotations.manage')->group(function () {
        Route::get('propostas', [QuotationController::class, 'index'])->name('quotations.index');
        Route::get('propostas/exportar', [QuotationController::class, 'export'])->name('quotations.export');
        Route::get('propostas/{quotation}', [QuotationController::class, 'show'])->name('quotations.show');
        Route::patch('propostas/{quotation}', [QuotationController::class, 'update'])->name('quotations.update');
        Route::post('propostas/{quotation}/notas', [QuotationController::class, 'note'])->name('quotations.notes.store');
        Route::get('propostas/{quotation}/anexos/{attachment}', [QuotationController::class, 'download'])->name('quotations.attachments.download');
        Route::delete('propostas/{quotation}', [QuotationController::class, 'destroy'])->name('quotations.destroy');
    });

    // Configurações: cada secção de config/site.php define a sua permissão
    // (o controlador valida-a), p. ex. "sobre" exige content.manage.
    Route::get('configuracoes/{section}', [SettingController::class, 'edit'])->name('settings.edit');
    Route::put('configuracoes/{section}', [SettingController::class, 'update'])->name('settings.update');

    // Redes sociais
    Route::middleware('can:settings.manage')->group(function () {
        Route::post('redes-sociais/ordenar', [SocialLinkController::class, 'sort'])->name('social.sort');
        Route::resource('redes-sociais', SocialLinkController::class)->except(['show'])
            ->parameters(['redes-sociais' => 'social'])->names('social');
    });

    Route::middleware('can:users.manage')->group(function () {
        Route::resource('utilizadores', UserController::class)->except('show')
            ->parameters(['utilizadores' => 'user'])->names('users');
    });

    Route::middleware('can:roles.manage')->group(function () {
        Route::resource('perfis', RoleController::class)->except('show')
            ->parameters(['perfis' => 'role'])->names('roles');
    });

    Route::middleware('can:activity.view')->group(function () {
        Route::get('actividade', ActivityLogController::class)->name('activity.index');
    });
});
