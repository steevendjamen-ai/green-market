<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Store;
use App\Models\Employee;
use App\Models\Customer;
use App\Models\Sale;
use App\Models\Supplier; // Ajouté
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage; // Ajouté pour les images

class ProductController extends Controller
{
    /**
     * DASHBOARD : La tour de contrôle
     */
    public function dashboard()
    {
        $totalProducts = Product::count();
        $storeCount = Store::count();
        $employeeCount = Employee::count();
        $customerCount = Customer::count();
        $totalStock = Product::sum('stock');
        $lowStockCount = Product::where('stock', '<=', 10)->count();
        
        // Calcul financier
        $totalSalesValue = Sale::sum('total_price') ?? 0; 
        $totalInventoryValue = Product::selectRaw('SUM(price * stock) as total')->value('total') ?? 0;

        $recentProducts = Product::with('store')->latest()->take(5)->get();
        $recentSales = Sale::latest()->take(5)->get();

        return view('dashboard', compact(
            'totalProducts', 'totalStock', 'totalInventoryValue', 'totalSalesValue',
            'storeCount', 'employeeCount', 'customerCount',
            'recentProducts', 'recentSales', 'lowStockCount'
        ));
    }

    /**
     * IA & PRÉVISIONS
     */
    public function forecast()
    {
        // On charge les ventes (sales) pour que le calcul dans le modèle fonctionne !
        $products = Product::with(['store', 'sales'])->get();
        return view('products.forecast', compact('products'));
    }

    /**
     * CATALOGUE AVEC RECHERCHE
     */
    public function index(Request $request)
    {
        $query = Product::with(['store', 'supplier']);

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $products = $query->latest()->get();
        $categories = Product::select('category')->distinct()->pluck('category');

        return view('products.index', compact('products', 'categories'));
    }

    /**
     * FORMULAIRE DE CRÉATION (Ajout des fournisseurs)
     */
    public function create()
    {
        $stores = Store::all(); 
        $suppliers = Supplier::all(); // Ajouté
        return view('products.create', compact('stores', 'suppliers'));
    }

    /**
     * ENREGISTREMENT (Avec gestion d'image)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'unit'        => 'required|string',
            'category'    => 'required|string',
            'store_id'    => 'required|exists:stores,id',
            'supplier_id' => 'nullable|exists:suppliers,id', // Optionnel
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048', // 2Mo max
        ]);

        // Gestion de l'image
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        Product::create($validated);
        return redirect()->route('products.index')->with('success', 'Produit créé avec succès !');
    }

    /**
     * MODIFICATION
     */
    public function edit(Product $product)
    {
        $stores = Store::all();
        $suppliers = Supplier::all();
        return view('products.edit', compact('product', 'stores', 'suppliers'));
    }

    /**
     * MISE À JOUR (Sécurisée)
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
            'supplier_id' => 'nullable|exists:suppliers,id',
        ]);

        // Si nouvelle image, on supprime l'ancienne
        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($validated);
        return redirect()->route('products.index')->with('success', 'Mise à jour réussie !');
    }

    /**
     * SUPPRESSION
     */
    public function destroy(Product $product)
    {
        // On supprime l'image du dossier storage avant de supprimer le produit
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Produit supprimé.');
    }
}