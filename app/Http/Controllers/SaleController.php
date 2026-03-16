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
        
        // --- AJOUT : Gestion de la sélection automatique ---
        $selectedProduct = null;
        if ($request->has('product_id')) {
            $selectedProduct = Product::find($request->product_id);
        }
        // --------------------------------------------------

        // Note : On ajoute 'selectedProduct' au compact
        return view('sales.create', compact('products', 'customers', 'selectedProduct'));
    }

    public function store(Request $request) {
        $request->validate([
            'customer_id' => 'nullable|exists:customers,id',
            'sale_date'   => 'nullable|date',
            'coupon_code' => 'nullable|string|exists:promotions,code',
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
                        // On retourne une erreur flash si le stock est insuffisant
                        throw new \Exception("Stock insuffisant pour le produit : " . $product->name);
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
                    if ($promotion && $promotion->isValid()) {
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

                return redirect()->route('sales.index')->with('success', "Vente enregistrée avec succès !");
            });
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function show(Sale $sale) {
        $sale->load(['details.product', 'customer']);
        return view('sales.show', compact('sale'));
    }
}