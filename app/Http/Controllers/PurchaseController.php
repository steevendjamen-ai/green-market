<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\Product;
use App\Models\Supplier; // <--- AJOUTÉ : Pour pouvoir utiliser les fournisseurs
use Illuminate\Http\Request;

class PurchaseController extends Controller
{
    public function index()
    {
        // On récupère les achats avec les produits ET les fournisseurs pour l'affichage
        $purchases = Purchase::with(['product', 'supplier'])->orderBy('purchase_date', 'desc')->get();
        return view('purchases.index', compact('purchases'));
    }

    public function create()
    {
        $products = Product::all();
        $suppliers = Supplier::all(); // <--- AJOUTÉ : On récupère les fournisseurs ici
        
        // On envoie les deux variables à la vue pour remplir les menus déroulants
        return view('purchases.create', compact('products', 'suppliers'));
    }

    public function store(Request $request)
    {
        // Validation plus complète pour le jury
        $validated = $request->validate([
            'product_id'    => 'required|exists:products,id',
            'supplier_id'   => 'required|exists:suppliers,id', // <--- AJOUTÉ
            'quantity'      => 'required|integer|min:1',
            'unit_price'     => 'required|numeric|min:0', // <--- AJOUTÉ
            'purchase_date' => 'required|date',
        ]);

        $product = Product::findOrFail($request->product_id);

        // 1. Calcul du montant total de l'achat (Quantité x Prix Unitaire)
        $totalAmount = $request->quantity * $request->unit_price;

        // 2. Enregistrer l'achat avec TOUTES les données
        Purchase::create([
            'product_id'    => $request->product_id,
            'supplier_id'   => $request->supplier_id,
            'quantity'      => $request->quantity,
            'unit_price'    => $request->unit_price,
            'total_amount'  => $totalAmount,
            'purchase_date' => $request->purchase_date,
        ]);

        // 3. AUGMENTER le stock du produit (Automatisation)
        $product->increment('stock', $request->quantity);

        return redirect()->route('purchases.index')->with('success', "Achat validé : +{$request->quantity} {$product->name} en stock.");
    }
}