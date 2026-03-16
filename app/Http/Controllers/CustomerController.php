<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * Liste tous les clients
     */
    public function index()
    {
        $customers = Customer::latest()->get();
        return view('customers.index', compact('customers'));
    }

    /**
     * Formulaire de création
     */
    public function create()
    {
        return view('customers.create');
    }

    /**
     * Enregistre un nouveau client
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'phone' => 'required|string|unique:customers,phone', // Téléphone obligatoire et unique
            'email' => 'nullable|email',
            'address' => 'nullable|string',
            'preference' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        // Par défaut, on commence à 0 points de fidélité
        $validated['loyalty_points'] = 0;

        Customer::create($validated);

        return redirect()->route('customers.index')->with('success', 'Client créé avec succès !');
    }

    /**
     * Profil détaillé du client (Historique et Fidélité)
     */
    public function show(Customer $customer)
    {
        // On charge les ventes du client pour afficher l'historique
        $customer->load('sales.product'); 
        
        return view('customers.show', compact('customer'));
    }

    /**
     * Formulaire d'édition
     */
    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    /**
     * Mise à jour
     */
    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'phone' => 'required|string|unique:customers,phone,' . $customer->id,
            'email' => 'nullable|email',
            'address' => 'nullable|string',
            'preference' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $customer->update($validated);

        return redirect()->route('customers.index')->with('success', 'Profil client mis à jour.');
    }

    /**
     * Suppression
     */
    public function destroy(Customer $customer)
    {
        $customer->delete();
        return redirect()->route('customers.index')->with('success', 'Client supprimé.');
    }
}