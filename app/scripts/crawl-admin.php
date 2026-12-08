<?php
// Percorre todas as rotas GET do CMS (e do site) com o primeiro Super Admin e mostra erros.
// Uso: php scripts/crawl-admin.php [prefixo]
require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$prefix = $argv[1] ?? 'admin';
$user = App\Models\User::orderBy('id')->first();
$models = [
    'service' => App\Models\Service::class, 'project' => App\Models\Project::class, 'page' => App\Models\Page::class,
    'client' => App\Models\Client::class, 'partner' => App\Models\Partner::class, 'testimonial' => App\Models\Testimonial::class,
    'block' => App\Models\ContentBlock::class, 'content_block' => App\Models\ContentBlock::class, 'menu' => App\Models\Menu::class,
    'message' => App\Models\ContactMessage::class, 'quotation' => App\Models\QuotationRequest::class, 'user' => App\Models\User::class,
    'role' => App\Models\Role::class, 'medium' => App\Models\Media::class, 'media' => App\Models\Media::class,
    'category' => App\Models\ServiceCategory::class, 'service_category' => App\Models\ServiceCategory::class,
    'project_category' => App\Models\ProjectCategory::class, 'social_link' => App\Models\SocialLink::class, 'item' => App\Models\MenuItem::class,
];
$fails = 0; $n = 0;
foreach (Illuminate\Support\Facades\Route::getRoutes() as $route) {
    if (! in_array('GET', $route->methods()) || ! str_starts_with($route->uri(), $prefix)) continue;
    $uri = $route->uri(); $skip = false;
    foreach ($route->parameterNames() as $p) {
        if ($p === 'section') { $val = 'institucional'; } elseif ($p === 'menu') { $val = 'header'; } elseif ($p === 'social') { $val = \App\Models\SocialLink::value('id'); } elseif ($p === 'quotation') { $val = \App\Models\QuotationRequest::value('id'); } elseif ($p === 'attachment') { $val = \App\Models\QuotationAttachment::value('id'); }
        elseif ($p === 'slug') { $val = App\Models\Service::value('slug'); }
        elseif ($p === 'id') { $val = 1; }
        elseif (isset($models[$p]) && class_exists($models[$p])) { $val = $models[$p]::query()->value('id'); }
        else { $val = null; }
        if ($val === null) { echo "SKIP  /$uri (sem $p)\n"; $skip = true; break; }
        $uri = preg_replace('/\{'.$p.'\??\}/', (string) $val, $uri);
    }
    if ($skip || str_contains($uri, 'logout') || str_contains($uri, 'export') && false) continue;
    $req = Illuminate\Http\Request::create('/'.$uri, 'GET');
    $app['auth']->guard()->setUser($user);
    $app->instance('request', $req);
    try { $res = $kernel->handle($req); } catch (Throwable $e) { $res = null; $err = $e->getMessage(); }
    $n++;
    $code = $res?->getStatusCode() ?? 0;
    if ($code >= 400 || $code === 0) {
        $fails++;
        $msg = $res && property_exists($res, 'exception') && $res->exception ? $res->exception->getMessage() : ($err ?? '');
        echo "FAIL $code /$uri — ".mb_substr($msg, 0, 260)."\n";
    } elseif (getenv('VERBOSE')) { echo "ok   $code /$uri\n"; }
    $app['auth']->forgetGuards();
}
echo "$n páginas, $fails com erro\n";
