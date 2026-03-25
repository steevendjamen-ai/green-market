<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Affiche la vue de connexion.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Gère la tentative d'authentification et l'aiguillage par rôle.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // 1. Validation des identifiants (Email/Password)
        $request->authenticate();

        // 2. Régénération de la session pour la sécurité (Anti-fixation)
        $request->session()->regenerate();

        // 3. Récupération de l'utilisateur qui vient de se connecter
        $user = Auth::user();

        /**
         * 4. LOGIQUE DE REDIRECTION STRICTE
         * On n'utilise pas ->intended() ici pour éviter d'être renvoyé 
         * vers le front-end si c'était la dernière page visitée.
         */
        
        // Cas 1 : Tu es l'Admin (Steeve)
        if ($user->role === 'admin') {
            return redirect('/dashboard');
        }

        // Cas 2 : C'est un de tes employés
        if ($user->role === 'employee') {
            // S'assure que cette route existe dans ton web.php
            return redirect('/sales'); 
        }

        // Cas 3 : C'est un client standard
        // Il est renvoyé vers la boutique (Front-end)
        return redirect('/');
    }

    /**
     * Supprime la session authentifiée (Déconnexion).
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}