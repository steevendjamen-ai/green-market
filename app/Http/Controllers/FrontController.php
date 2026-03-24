<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class FrontController extends Controller
{
    /**
     * Page d'accueil (Home)
     */
    public function index()
    {
        // Récupérer les derniers produits (tu peux modifier)
        $products = Product::latest()->take(8)->get();

        return view('home', compact('products'));
    }

    /**
     * Page liste des produits
     */
    public function products()
    {
        $products = Product::all();

        return view('products', compact('products'));
    }

    /**
     * Détail d’un produit
     */
    public function show($id)
    {
        $product = Product::findOrFail($id);

        return view('product-details', compact('product'));
    }

    /**
     * Page contact
     */
    public function contact()
    {
        return view('contact');
    }
}