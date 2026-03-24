<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Gère une requête entrante.
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // Si l'utilisateur n'est pas connecté ou n'a pas le bon rôle
        if (!$request->user() || $request->user()->role !== $role) {
            // On le redirige vers l'accueil avec un message d'erreur
            return redirect('/')->with('error', "Accès refusé. Vous n'avez pas les droits nécessaires.");
        }

        return $next($request);
    }
}