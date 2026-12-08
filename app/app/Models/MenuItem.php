<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Route;

/**
 * Item de menu. Tipos: route (página fixa do site), page (página do CMS),
 * service (serviço) ou url (endereço livre).
 */
class MenuItem extends Model
{
    protected $fillable = [
        'menu_id', 'parent_id', 'label', 'type', 'route_name', 'page_id', 'service_id', 'url',
        'open_in_new_tab', 'is_active', 'sort_order',
    ];

    /** Páginas fixas do site que podem ser usadas nos menus. */
    public const ROUTES = [
        'home' => 'Início',
        'about' => 'Sobre nós',
        'services.index' => 'Serviços',
        'projects.index' => 'Projectos',
        'clients' => 'Clientes',
        'partners' => 'Parceiros',
        'news.index' => 'Notícias',
        'gallery.index' => 'Galeria',
        'contact' => 'Contactos',
        'quotation' => 'Solicitar proposta',
    ];

    protected function casts(): array
    {
        return ['open_in_new_tab' => 'boolean', 'is_active' => 'boolean', 'sort_order' => 'integer'];
    }

    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('sort_order')->orderBy('id')->with(['page', 'service']);
    }

    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    /** URL final do item, ou null se o destino não existir / não estiver publicado. */
    public function href(): ?string
    {
        return match ($this->type) {
            'route' => $this->route_name && Route::has($this->route_name) ? route($this->route_name) : null,
            'page' => $this->page?->is_published ? $this->page->url() : null,
            'service' => $this->service?->isPublished() ? route('services.show', $this->service->slug) : null,
            'url' => $this->url ?: null,
            default => null,
        };
    }

    /** Item activo para a página actual (destaque no menu). */
    public function isCurrent(): bool
    {
        $href = $this->href();
        if (! $href) {
            return false;
        }
        $path = trim(parse_url($href, PHP_URL_PATH) ?? '', '/');
        $base = trim(parse_url(url('/'), PHP_URL_PATH) ?? '', '/');
        $relative = trim(substr($path, strlen($base)), '/');
        $current = trim(request()->path(), '/');

        return $relative === '' ? $current === '/' || $current === '' : ($current === $relative || str_starts_with($current, $relative.'/'));
    }

    public function targetLabel(): string
    {
        return match ($this->type) {
            'route' => 'Página fixa: '.(self::ROUTES[$this->route_name] ?? $this->route_name),
            'page' => 'Página: '.($this->page?->title ?? '(removida)'),
            'service' => 'Serviço: '.($this->service?->title ?? '(removido)'),
            'url' => $this->url,
            default => '—',
        };
    }
}
