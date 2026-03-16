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
     * Le chemin vers la route "home" de votre application.
     *
     * C'est ici que Laravel redirige les utilisateurs après l'authentification.
     *
     * @var string
     */
    public const HOME = '/dashboard';

    /**
     * Définissez les limitations de débit (Rate Limiting) pour l'application.
     */
    public function boot(): void
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });

        $this->routes(function () {
            // Routes API
            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));

            // Routes Web (Celles que tu utilises pour ton interface)
            Route::middleware('web')
                ->group(base_path('routes/web.php'));
        });
    }
}