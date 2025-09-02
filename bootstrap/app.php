<?php

use App\Http\Middleware\HandleAppearance;
use App\Http\Middleware\HandleInertiaRequests;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets;

use App\Core\Services\AutoModuleScanner;
use Illuminate\Support\Facades\File;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
        then: function () {
            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));

            // Automatically scan and register module routes
            $scanner = app(AutoModuleScanner::class);
            $modules = $scanner->scanModules();

            foreach (array_keys($modules) as $moduleName) {
                $modulePath = app_path('Modules/' . ucfirst($moduleName));

                $mobileApi = "$modulePath/Routes/mobile-api.php";
                if (File::exists($mobileApi)) {
                    Route::middleware('api')
                        ->prefix("api/{$moduleName}")
                        ->name("api.{$moduleName}.")
                        ->group($mobileApi);
                }

                $webApi = "$modulePath/Routes/web-api.php";
                if (File::exists($webApi)) {
                    Route::middleware('web')
                        ->prefix("web/{$moduleName}")
                        ->name("web.{$moduleName}.")
                        ->group($webApi);
                }
            }
        }
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->encryptCookies(except: ['appearance', 'sidebar_state']);

        $middleware->web(append: [
            HandleAppearance::class,
            HandleInertiaRequests::class,
            AddLinkHeadersForPreloadedAssets::class,
        ]);

        $middleware->api(prepend: [
            \App\Http\Middleware\ForceJson::class,
        ]);

        $middleware->alias([
            'auth' => \App\Http\Middleware\Authenticate::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
