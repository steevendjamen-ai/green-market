<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Promotion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller {
    
    public function index(Request $request) {
        $query = Sale::with(['details.product', 'customer'])->latest();

        if ($request->filled('date')) {
            $query->whereDate('sale_date', $request->date);
        }

        return view('sales.index', [
            'sales' => $query->get(),
            'products' => Product::orderBy('name')->get()
        ]);
    }

    public function create(Request $request) {
        $products = Product::where('stock', '>', 0)->orderBy('name')->get();
        $customers = Customer::orderBy('name')->get();
        
        $selectedProduct = null;
        if ($request->has('product_id')) {
            $selectedProduct = Product::find($request->product_id);
        }

        return view('sales.create', compact('products', 'customers', 'selectedProduct'));
    }

    public function store(Request $request) {
        $request->validate([
            'customer_id' => 'nullable|exists:customers,id',
            'sale_date'   => 'nullable|date',
            'coupon_code' => 'nullable|string', // Retiré exists:promotions pour gérer les codes invalides manuellement
            'items'       => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity'   => 'required|integer|min:1',
        ]);

        try {
            return DB::transaction(function () use ($request) {
                $subtotal = 0;
                $itemsToProcess = [];

                foreach ($request->items as $item) {
                    $product = Product::findOrFail($item['product_id']);
                    
                    if ($product->stock < $item['quantity']) {
                        throw new \Exception("Stock insuffisant pour : " . $product->name);
                    }

                    $itemTotal = $product->price * $item['quantity'];
                    $subtotal += $itemTotal;

                    $itemsToProcess[] = [
                        'product' => $product,
                        'quantity' => $item['quantity'],
                        'price' => $product->price
                    ];
                }

                $discount = 0;
                if ($request->filled('coupon_code')) {
                    $promotion = Promotion::where('code', $request->coupon_code)->first();
                    if ($promotion) {
                        $discount = ($promotion->type == 'percent') 
                            ? ($subtotal * $promotion->reward) / 100 
                            : $promotion->reward;
                        
                        $promotion->increment('used_count');
                    }
                }

                $finalTotal = max(0, $subtotal - $discount);

                $sale = Sale::create([
                    'customer_id' => $request->customer_id,
                    'total_price' => $finalTotal,
                    'discount_amount' => $discount,
                    'sale_date'   => $request->sale_date ?? now(),
                ]);

                foreach ($itemsToProcess as $process) {
                    SaleDetail::create([
                        'sale_id'    => $sale->id,
                        'product_id' => $process['product']->id,
                        'quantity'   => $process['quantity'],
                        'price'      => $process['price'],
                    ]);

                    $process['product']->decrement('stock', $process['quantity']);
                }

                if ($request->filled('customer_id')) {
                    $customer = Customer::find($request->customer_id);
                    $points = floor($finalTotal / 1000);
                    if ($points > 0) {
                        $customer->increment('loyalty_points', $points);
                    }
                }

                return redirect()->route('sales.index')->with('success', "Vente enregistrée !");
            });
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function show(Sale $sale) {
        $sale->load(['details.product', 'customer']);
        return view('sales.show', compact('sale'));
    }

    /**
     * --- AJOUT : Liste des Retours / SAV ---
     */
    public function returnsIndex() {
        // On récupère les ventes qui ont potentiellement des retours
        // (Tu peux adapter selon ta logique, ici on affiche juste les dernières ventes)
        $sales = Sale::with(['customer', 'details.product'])->latest()->paginate(10);
        return view('sales.returns', compact('sales'));
    }

    /**
     * --- AJOUT : Annuler une vente ---
     */
    public function destroy(Sale $sale) {
        try {
            DB::transaction(function() use ($sale) {
                // 1. Remettre les produits en stock
                foreach ($sale->details as $detail) {
                    $product = $detail->product;
                    if ($product) {
                        $product->increment('stock', $detail->quantity);
                    }
                }

                // 2. Retirer les points de fidélité au client
                if ($sale->customer_id) {
                    $customer = $sale->customer;
                    $points = floor($sale->total_price / 1000);
                    if ($customer->loyalty_points >= $points) {
                        $customer->decrement('loyalty_points', $points);
                    }
                }

                // 3. Supprimer la vente (les détails seront supprimés si cascade on delete)
                $sale->delete();
            });

            return back()->with('success', "Vente annulée et stock mis à jour !");
        } catch (\Exception $e) {
            return back()->with('error', "Erreur lors de l'annulation.");
        }
    }
}