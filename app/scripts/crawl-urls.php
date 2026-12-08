<?php
// Pede uma lista de URLs (uma por linha, stdin) autenticado como o primeiro utilizador.
require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$user = App\Models\User::orderBy('id')->first();
$fails = 0;
foreach (array_filter(array_map('trim', file('php://stdin'))) as $uri) {
    $req = Illuminate\Http\Request::create($uri, 'GET');
    if (! getenv('GUEST')) { $app['auth']->guard()->setUser($user); }
    $app->instance('request', $req);
    $res = $kernel->handle($req);
    $code = $res->getStatusCode();
    $msg = property_exists($res, 'exception') && $res->exception ? $res->exception->getMessage() : '';
    if ($code >= 400) { $fails++; echo "FAIL $code $uri — ".mb_substr($msg, 0, 250)."\n"; } else { echo "ok   $code $uri\n"; }
    $app['auth']->forgetGuards();
}
echo "$fails com erro\n";
