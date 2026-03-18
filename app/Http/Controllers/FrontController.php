<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class FrontController extends Controller
{
    /**
     * Affiche la page d'accueil du site (Front-End).
     */
    public function index()
    {
        // Optionnel : Récupérer les 3 derniers produits ajoutés pour les afficher en vitrine
        $latestProducts = Product::latest()->take(3)->get();

        // On retourne la vue 'welcome' en lui passant les produits
        return view('welcome', compact('latestProducts'));
    }

    /**
     * Affiche la page de contact ou d'autres pages publiques si besoin
     */
    public function about()
    {
        return view('about');
    }
}