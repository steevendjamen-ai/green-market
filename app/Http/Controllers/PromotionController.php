<?php

namespace App\Http\Controllers;

use App\Models\Promotion;
use Illuminate\Http\Request;

class PromotionController extends Controller
{
    // Liste tous les coupons
    public function index()
    {
        $promotions = Promotion::orderBy('created_at', 'desc')->get();
        return view('promotions.index', compact('promotions'));
    }

    // Affiche le formulaire de création
    public function create()
    {
        return view('promotions.create');
    }

    // Enregistre un nouveau coupon
    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|unique:promotions,code|max:20|uppercase',
            'type' => 'required|in:fixed,percent',
            'reward' => 'required|numeric|min:0',
            'expires_at' => 'required|date|after:today',
            'usage_limit' => 'required|integer|min:1',
        ]);

        Promotion::create($request->all());

        return redirect()->route('promotions.index')->with('success', 'Coupon créé avec succès !');
    }

    // Active ou désactive un coupon rapidement
    public function toggleStatus(Promotion $promotion)
    {
        $promotion->update(['is_active' => !$promotion->is_active]);
        return back()->with('success', 'Statut du coupon mis à jour.');
    }

    // Supprime un coupon
    public function destroy(Promotion $promotion)
    {
        $promotion->delete();
        return redirect()->route('promotions.index')->with('success', 'Coupon supprimé.');
    }
}