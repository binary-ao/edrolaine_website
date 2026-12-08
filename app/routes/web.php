<?php

use App\Http\Controllers\Site\ContactController;
use App\Http\Controllers\Site\GalleryController;
use App\Http\Controllers\Site\HomeController;
use App\Http\Controllers\Site\NewsController;
use App\Http\Controllers\Site\PageController;
use App\Http\Controllers\Site\ProjectController;
use App\Http\Controllers\Site\QuotationController;
use App\Http\Controllers\Site\SearchController;
use App\Http\Controllers\Site\SeoController;
use App\Http\Controllers\Site\ServiceController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Website público
|--------------------------------------------------------------------------
*/

Route::get('/', HomeController::class)->name('home');

Route::get('/sobre-nos', [PageController::class, 'about'])->name('about');
Route::get('/clientes', [PageController::class, 'clients'])->name('clients');
Route::get('/parceiros', [PageController::class, 'partners'])->name('partners');

Route::get('/servicos', [ServiceController::class, 'index'])->name('services.index');
Route::get('/servicos/{slug}', [ServiceController::class, 'show'])->name('services.show');

Route::get('/projectos', [ProjectController::class, 'index'])->name('projects.index');
Route::get('/projectos/{slug}', [ProjectController::class, 'show'])->name('projects.show');

Route::get('/noticias', [NewsController::class, 'index'])->name('news.index');
Route::get('/noticias/{slug}', [NewsController::class, 'show'])->name('news.show');

Route::get('/galeria', [GalleryController::class, 'index'])->name('gallery.index');
Route::get('/galeria/{slug}', [GalleryController::class, 'show'])->name('gallery.show');

Route::get('/contactos', [ContactController::class, 'show'])->name('contact');
Route::post('/contactos', [ContactController::class, 'store'])
    ->middleware('throttle:forms')
    ->name('contact.store');

Route::get('/solicitar-proposta', [QuotationController::class, 'show'])->name('quotation');
Route::post('/solicitar-proposta', [QuotationController::class, 'store'])
    ->middleware('throttle:forms')
    ->name('quotation.store');

Route::get('/pesquisa', SearchController::class)->middleware('throttle:60,1')->name('search');

Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');

// Páginas adicionais criadas no CMS (ex.: política de privacidade).
Route::get('/p/{slug}', [PageController::class, 'show'])->name('pages.show');
