<?php

namespace App\Providers;

use App\Models\ContactMessage;
use App\Models\Menu;
use App\Models\QuotationRequest;
use App\Models\Service;
use App\Models\User;
use App\Services\AttachmentService;
use App\Services\MediaService;
use App\Support\HtmlSanitizer;
use App\Support\Settings;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(Settings::class);
        $this->app->singleton(HtmlSanitizer::class);
        $this->app->singleton(MediaService::class);
        $this->app->singleton(AttachmentService::class);
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();
        Carbon::setLocale('pt');

        if ($this->app->isProduction()) {
            URL::forceScheme('https');
        }

        Password::defaults(fn () => Password::min(10)->letters()->numbers());

        // A ligação do e-mail de recuperação aponta para a rota do CMS.
        ResetPassword::createUrlUsing(fn (User $user, string $token) => route('admin.password.reset', ['token' => $token, 'email' => $user->email]));

        $this->registerPermissions();
        $this->registerRateLimiters();
        $this->registerViewComposers();
    }

    /**
     * Permissões (config/permissions.php + tabelas roles/permissions).
     * Cada "ability" do Gate corresponde à chave de uma permissão (ex.: services.manage).
     * Verificadas no servidor (middleware can: nas rotas e Form Requests); a interface só as reflecte.
     */
    private function registerPermissions(): void
    {
        Gate::before(function (User $user, string $ability) {
            if (! $user->is_active) {
                return false;
            }
            if ($user->isSuperAdmin()) {
                return true;
            }

            return $user->hasPermission($ability) ? true : null;
        });

        foreach (collect(config('permissions.permissions'))->flatMap(fn ($group) => array_keys($group)) as $key) {
            Gate::define($key, fn (User $user) => false); // concedido apenas via Gate::before
        }
    }

    private function registerRateLimiters(): void
    {
        // Formulários públicos: 5 envios por 10 minutos por IP.
        RateLimiter::for('forms', fn (Request $request) => Limit::perMinutes(10, 5)->by($request->ip()));
        // Recuperação de password.
        RateLimiter::for('password-reset', fn (Request $request) => Limit::perMinutes(15, 3)->by($request->ip()));
    }

    private function registerViewComposers(): void
    {
        // Menus e serviços do cabeçalho/rodapé (uma consulta por pedido).
        View::composer(['site.partials.header', 'site.partials.footer', 'site.partials.mobile-menu', 'site.home.map'], function ($view) {
            $view->with([
                'headerMenu' => once(fn () => Menu::where('location', 'header')->first()?->tree()->where('is_active', true)->get() ?? collect()),
                'footerMenu' => once(fn () => Menu::where('location', 'footer')->first()?->tree()->where('is_active', true)->get() ?? collect()),
                'navServices' => once(fn () => Service::published()->ordered()->get(['id', 'title', 'slug', 'icon'])),
                'socialLinks' => once(fn () => app(Settings::class)->socialLinks()),
            ]);
        });

        // Contadores da sidebar do CMS.
        View::composer('admin.layouts.app', function ($view) {
            $user = auth()->user();
            $view->with([
                'unreadMessages' => $user?->can('messages.manage') ? ContactMessage::unread()->count() : 0,
                'newQuotations' => $user?->can('quotations.manage') ? QuotationRequest::unread()->count() : 0,
            ]);
        });
    }
}
