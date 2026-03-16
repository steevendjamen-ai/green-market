<?php

namespace App\Http\Controllers;

use App\Models\ProductReturn;
use App\Models\Sale;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReturnController extends Controller
{
    /**
     * Affiche la liste de tous les retours (SAV).
     */
    public function index()
    {
        $returns = ProductReturn::with(['sale.customer', 'product'])
            ->latest()
            ->paginate(10);

        return view('sales.returns.index', compact('returns'));
    }

    /**
     * Enregistre une demande de retour.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'sale_id' => 'required|exists:sales,id',
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'reason' => 'required|string|max:255',
            'return_type' => 'required|in:refund,exchange',
            'refund_amount' => 'nullable|numeric|min:0',
        ]);

        ProductReturn::create($validated);

        return redirect()->route('sales.returns.index')
            ->with('success', 'Demande de retour enregistrée. En attente de validation.');
    }

    /**
     * Approuve un retour et réintègre les produits au stock.
     */
    public function approve(ProductReturn $productReturn)
    {
        if ($productReturn->status !== 'pending') {
            return redirect()->back()->with('error', 'Ce retour a déjà été traité.');
        }

        // Utilisation d'une transaction DB pour garantir la cohérence des données
        DB::transaction(function () use ($productReturn) {
            // 1. On retrouve le produit et on augmente son stock
            $product = $productReturn->product;
            $product->increment('stock', $productReturn->quantity);

            // 2. On met à jour le statut du retour
            $productReturn->update([
                'status' => 'approved',
                'admin_notes' => 'Stock réintégré le ' . now()->format('d/m/Y H:i')
            ]);
        });

        return redirect()->back()->with('success', 'Retour approuvé ! Le stock de ' . $productReturn->product->name . ' a été mis à jour.');
    }

    /**
     * Rejette un retour.
     */
    public function reject(Request $request, ProductReturn $productReturn)
    {
        $request->validate(['admin_notes' => 'required|string']);

        $productReturn->update([
            'status' => 'rejected',
            'admin_notes' => $request->admin_notes
        ]);

        return redirect()->back()->with('success', 'Le retour a été rejeté.');
    }

    /**
     * Supprime une trace de retour.
     */
    public function destroy(ProductReturn $productReturn)
    {
        $productReturn->delete();
        return redirect()->back()->with('success', 'Historique de retour supprimé.');
    }
}