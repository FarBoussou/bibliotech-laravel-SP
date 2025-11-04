<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Log;

require __DIR__.'/../vendor/autoload.php';

$app = new Application(
    $_ENV['APP_NAME'] ?? 'Laravel',
    $_ENV['APP_ENV'] ?? 'production'
);

$app->bind('request', function () {
    return Request::capture();
});

$app->singleton(
    Illuminate\Contracts\Http\Kernel::class,
    App\Http\Kernel::class
);

$app->singleton(
    Illuminate\Contracts\Console\Kernel::class,
    App\Console\Kernel::class
);

$app->singleton(
    Illuminate\Contracts\Exceptions\Handler::class,
    App\Exceptions\Handler::class
);

Route::middleware('web')
    ->group(base_path('routes/web.php'));

return $app;