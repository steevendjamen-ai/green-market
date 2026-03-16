<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Store;
use App\Models\Employee;
use App\Models\Customer;
use App\Models\Sale;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    /**
     * --- LE DASHBOARD (Page d'accueil dynamique) ---
     * Cette méthode centralise toutes les données pour ta tour de contrôle.
     */
    public function dashboard()
    {
        // Statistiques de comptage
        $totalProducts = Product::count();
        $storeCount = Store::count();
        $employeeCount = Employee::count();
        $customerCount = Customer::count();
        
        // Statistiques de stock
        $totalStock = Product::sum('stock');
        $lowStockCount = Product::where('stock', '<=', 10)->count();
        
        // Calcul financier réel (Basé sur tes ventes)
        $totalSalesValue = Sale::sum('total_price') ?? 0; 
        
        // Valeur théorique du stock actuel (Prix de vente * quantité en stock)
        $totalInventoryValue = Product::selectRaw('SUM(price * stock) as total')->value('total') ?? 0;

        // Récupération des données pour les tableaux du bas
        $recentProducts = Product::with('store')->latest()->take(5)->get();
        $recentSales = Sale::latest()->take(5)->get();

        return view('dashboard', compact(
            'totalProducts', 
            'totalStock', 
            'totalInventoryValue', 
            'totalSalesValue',
            'storeCount', 
            'employeeCount', 
            'customerCount',
            'recentProducts',
            'recentSales',
            'lowStockCount'
        ));
    }

    /**
     * --- PRÉVISIONS DE STOCK (IA SIMPLE) ---
     */
    public function forecast()
    {
        // On charge les produits avec leurs relations pour l'analyse
        $products = Product::with(['store'])->get();
        
        return view('products.forecast', compact('products'));
    }

    /**
     * --- GESTION DU STOCK BAS (Page dédiée) ---
     */
    public function lowStock()
    {
        $products = Product::with('store')
                           ->where('stock', '<=', 10)
                           ->orderBy('stock', 'asc')
                           ->get();

        return view('products.low_stock', compact('products'));
    }

    /**
     * --- CATALOGUE PRODUITS (Index avec filtres) ---
     */
    public function index(Request $request)
    {
        $query = Product::with(['store', 'reviews']);

        // Filtre de recherche par nom
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Filtre par catégorie
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Filtre par état de stock
        if ($request->filled('stock_status')) {
            if ($request->stock_status == 'low') {
                $query->where('stock', '<=', 10)->where('stock', '>', 0);
            } elseif ($request->stock_status == 'out') {
                $query->where('stock', '<=', 0);
            }
        }

        $products = $query->latest()->get();
        $categories = Product::select('category')->distinct()->pluck('category');

        return view('products.index', compact('products', 'categories'));
    }

    /**
     * --- AJOUTER UN AVIS CLIENT ---
     */
    public function addReview(Request $request, Product $product)
    {
        $validated = $request->validate([
            'rating'  => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:500',
        ]);

        $product->reviews()->create($validated);

        return redirect()->back()->with('success', 'Merci pour votre avis !');
    }

    /**
     * --- FORMULAIRE DE CRÉATION ---
     */
    public function create()
    {
        $stores = Store::all(); 
        return view('products.create', compact('stores'));
    }

    /**
     * --- ENREGISTREMENT D'UN NOUVEAU PRODUIT ---
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'price'    => 'required|numeric|min:0',
            'stock'    => 'required|integer|min:0',
            'unit'     => 'required|string',
            'category' => 'required|string',
            'store_id' => 'required|exists:stores,id',
        ]);

        Product::create($validated);
        return redirect()->route('products.index')->with('success', 'Produit enregistré avec succès !');
    }

    /**
     * --- FORMULAIRE DE MODIFICATION ---
     */
    public function edit(Product $product)
    {
        $stores = Store::all();
        return view('products.edit', compact('product', 'stores'));
    }

    /**
     * --- MISE À JOUR DU PRODUIT ---
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'price'    => 'required|numeric|min:0',
            'stock'    => 'required|integer|min:0',
            'unit'     => 'required|string',
            'category' => 'required|string',
            'store_id' => 'required|exists:stores,id',
        ]);

        $product->update($validated);
        return redirect()->route('products.index')->with('success', 'Le produit a été mis à jour !');
    }

    /**
     * --- SUPPRESSION DU PRODUIT ---
     */
    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Produit supprimé du stock.');
    }
}