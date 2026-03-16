@extends('layouts.admin')

@section('title', 'Nouveau Produit')

@section('content')
<div class="max-w-2xl mx-auto bg-white rounded-xl shadow-sm overflow-hidden">
    <div class="bg-slate-800 p-4 text-white font-bold uppercase text-sm tracking-widest">
        <i class="fas fa-plus-circle mr-2 text-emerald-400"></i> Enregistrer une nouvelle gemme
    </div>
    
    <form action="{{ route('products.store') }}" method="POST" class="p-8 space-y-6">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-1">
                <label class="text-xs font-black text-gray-500 uppercase">Désignation</label>
                <input type="text" name="name" required class="w-full border-gray-200 rounded-lg focus:ring-emerald-500 focus:border-emerald-500 shadow-sm" placeholder="ex: Riz Parfumé">
            </div>

            <div class="space-y-1">
                <label class="text-xs font-black text-gray-500 uppercase">Bastion (Boutique)</label>
                <select name="store_id" required class="w-full border-gray-200 rounded-lg focus:ring-emerald-500">
                    <option value="">Sélectionner une boutique</option>
                    @foreach($stores as $store)
                        <option value="{{ $store->id }}">{{ $store->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="space-y-1">
                <label class="text-xs font-black text-gray-500 uppercase">Prix Unitaire (CFA)</label>
                <input type="number" name="price" required class="w-full border-gray-200 rounded-lg focus:ring-emerald-500" placeholder="0">
            </div>

            <div class="space-y-1">
                <label class="text-xs font-black text-gray-500 uppercase">Quantité Initiale</label>
                <input type="number" name="stock" required class="w-full border-gray-200 rounded-lg focus:ring-emerald-500" placeholder="0">
            </div>

            <div class="space-y-1">
                <label class="text-xs font-black text-gray-500 uppercase">Unité de mesure</label>
                <select name="unit" class="w-full border-gray-200 rounded-lg focus:ring-emerald-500">
                    <option value="Sac 50kg">Sac (50kg)</option>
                    <option value="Carton">Carton</option>
                    <option value="Bidon 25L">Bidon (25L)</option>
                    <option value="Pièce">Pièce / Unité</option>
                </select>
            </div>

            <div class="space-y-1">
                <label class="text-xs font-black text-gray-500 uppercase">Catégorie</label>
                <input type="text" name="category" required class="w-full border-gray-200 rounded-lg focus:ring-emerald-500" placeholder="ex: Céréales">
            </div>
        </div>

        <div class="pt-6 flex items-center justify-end space-x-4 border-t border-gray-100">
            <a href="{{ route('products.index') }}" class="text-gray-400 hover:text-gray-600 text-sm font-bold uppercase">Annuler</a>
            <button type="submit" class="bg-emerald-500 hover:bg-emerald-600 text-white px-8 py-3 rounded-lg font-bold shadow-lg shadow-emerald-200 transition">
                CONFIRMER L'AJOUT
            </button>
        </div>
    </form>
</div>
@endsection