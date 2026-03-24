<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth; // Ajouté pour la vérification

class RouteServiceProvider extends ServiceProvider
{
    /**
     * Le chemin par défaut. 
     * Note : On garde la constante pour la compatibilité, 
     * mais on va utiliser une logique personnalisée dans les contrôleurs.
     */
    public const HOME = '/dashboard';

    /**
     * Cette méthode permet de définir la redirection selon le rôle.
     * Utile si tu veux appeler cette logique ailleurs.
     */
    public static function redirectTo()
    {
        $user = Auth::user();

        if (!$user) {
            return '/login';
        }

        // Logique de redirection selon le rôle
        return match ($user->role) {
            'admin'    => '/dashboard',
            'employee' => '/sales', // Remplace par ta route employé
            'customer' => '/home',  // Remplace par ta boutique client
            default    => '/login',
        };
    }

    /**
     * Définissez les limitations de débit (Rate Limiting) pour l'application.
     */
    public function boot(): void
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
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