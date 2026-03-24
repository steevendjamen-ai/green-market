<?php

namespace App\Http\Controllers;

use App\Models\Store;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    public function index() {
        $stores = Store::all();
        return view('stores.index', compact('stores'));
    }

    public function create() {
        return view('stores.create');
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string',
            'address' => 'nullable|string',
        ]);

        Store::create($validated);
        return redirect()->route('stores.index')->with('success', 'Boutique créée !');
    }

    /**
     * --- AJOUT : Formulaire de modification ---
     */
    public function edit(Store $store) {
        return view('stores.edit', compact('store'));
    }

    /**
     * --- AJOUT : Mise à jour des données ---
     */
    public function update(Request $request, Store $store) {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string',
            'address' => 'nullable|string',
        ]);

        $store->update($validated);
        return redirect()->route('stores.index')->with('success', 'Informations de la boutique mises à jour !');
    }

    /**
     * --- AJOUT : Suppression sécurisée ---
     */
    public function destroy(Store $store) {
        // Sécurité : On vérifie si la boutique a des produits liés
        if ($store->products()->count() > 0) {
            return redirect()->back()->with('error', 'Impossible de supprimer cette boutique car elle contient encore des produits.');
        }

        $store->delete();
        return redirect()->route('stores.index')->with('success', 'Boutique supprimée avec succès.');
    }
}