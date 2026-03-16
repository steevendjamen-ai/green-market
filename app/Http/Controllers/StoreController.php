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
}