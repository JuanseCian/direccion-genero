<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * The path to your application's "home" route.
     *
     * Typically, users are redirected here after authentication.
     *
     * @var string
     */
    public const HOME = '/home';

    /**
     * Define your route model bindings, pattern filters, and other route configuration.
     */
    public function boot(): void
    {
        // Los sistemas vinculados (Prodenya, Entramados) salen cada uno desde una sola IP:
        // con la clave correcta tienen un límite amplio.
        $conClave = function (Request $request): bool {
            $clave = (string) config('services.api.key');

            return $clave !== '' && hash_equals($clave, (string) $request->header('API-KEY'));
        };

        RateLimiter::for('api', function (Request $request) use ($conClave) {
            return $conClave($request)
                ? Limit::perMinute(600)->by('integracion:'.$request->ip())
                : Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });

        // Sin clave, el autocompletado tiene su propio límite, más bajo.
        RateLimiter::for('integraciones', function (Request $request) use ($conClave) {
            return $conClave($request)
                ? Limit::perMinute(600)->by('integracion:'.$request->ip())
                : Limit::perMinute(30)->by('autocompletado:'.$request->ip());
        });

        $this->routes(function () {
            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));

            Route::middleware('web')
                ->group(base_path('routes/web.php'));
        });
    }
}
