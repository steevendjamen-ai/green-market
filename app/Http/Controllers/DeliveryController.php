<?php

namespace App\Http\Controllers;

use App\Models\Delivery;
use App\Models\Sale;
use Illuminate\Http\Request;

class DeliveryController extends Controller
{
    /**
     * Affiche la liste des livraisons avec filtres.
     */
    public function index(Request $request)
    {
        $query = Delivery::with('sale.customer')->latest();

        // Filtre par statut si présent
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        $deliveries = $query->paginate(10);
        
        return view('deliveries.index', compact('deliveries'));
    }

    /**
     * Affiche les détails d'une livraison.
     */
    public function show(Delivery $delivery)
    {
        return view('deliveries.show', compact('delivery'));
    }

    /**
     * Met à jour le statut et l'itinéraire d'une livraison.
     */
    public function updateStatus(Request $request, Delivery $delivery)
    {
        $request->validate([
            'status' => 'required|in:pending,shipped,delivered,failed,cancelled',
            'route_itinerary' => 'nullable|string',
            'driver_name' => 'nullable|string'
        ]);

        $data = $request->only(['status', 'route_itinerary', 'driver_name']);

        // Si le statut passe à livré, on enregistre l'heure exacte
        if ($request->status === 'delivered') {
            $data['delivered_at'] = now();
        }

        $delivery->update($data);

        return redirect()->back()->with('success', 'Suivi de livraison mis à jour avec succès.');
    }

    /**
     * Assigne un livreur et un itinéraire (Initialisation).
     */
    public function assign(Request $request, Delivery $delivery)
    {
        $request->validate([
            'driver_name' => 'required|string',
            'driver_phone' => 'nullable|string',
            'estimated_arrival' => 'required|date|after:now',
            'route_itinerary' => 'required|string'
        ]);

        $delivery->update([
            'driver_name' => $request->driver_name,
            'driver_phone' => $request->driver_phone,
            'estimated_arrival' => $request->estimated_arrival,
            'route_itinerary' => $request->route_itinerary,
            'status' => 'shipped' // On passe automatiquement en "En cours"
        ]);

        return redirect()->route('deliveries.index')->with('success', 'Livraison assignée et expédiée !');
    }
}