@extends('layouts.admin')

@section('title', 'Nouveau Produit')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-black text-slate-800 uppercase tracking-tighter">Nouvelle Gemme (Produit)</h2>
        <a href="{{ route('products.index') }}" class="text-xs font-bold text-slate-400 hover:text-slate-600 transition flex items-center gap-2">
            <i class="fas fa-arrow-left"></i> RETOUR AU CATALOGUE
        </a>
    </div>

    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="bg-slate-800 p-5 text-white font-bold uppercase text-xs tracking-widest flex justify-between items-center">
            <span><i class="fas fa-plus-circle mr-2 text-emerald-400"></i> Enregistrement du stock</span>
            <span class="text-[10px] bg-slate-700 px-3 py-1 rounded-full text-slate-400">ID: AUTO-GEN</span>
        </div>
        
        <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" class="p-8 space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-2">
                    <label class="text-[10px] font-black text-gray-400 uppercase ml-1">Désignation du produit</label>
                    <input type="text" name="name" required class="w-full bg-slate-50 border-none rounded-2xl p-4 text-sm font-bold focus:ring-2 focus:ring-emerald-500 transition" placeholder="ex: Riz Parfumé Long Grain">
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black text-gray-400 uppercase ml-1">Bastion d'affectation</label>
                    <select name="store_id" required class="w-full bg-slate-50 border-none rounded-2xl p-4 text-sm font-bold focus:ring-2 focus:ring-emerald-500 transition">
                        <option value="">Sélectionner une boutique</option>
                        @foreach($stores as $store)
                            <option value="{{ $store->id }}">{{ $store->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black text-gray-400 uppercase ml-1">Catégorie</label>
                    <select name="category" required class="w-full bg-slate-50 border-none rounded-2xl p-4 text-sm font-bold focus:ring-2 focus:ring-emerald-500 transition">
                        <option value="">Choisir une catégorie</option>
                        <optgroup label="Alimentaire">
                            <option value="Céréales">Céréales & Grains</option>
                            <option value="Légumineuses">Légumineuses</option>
                            <option value="Huiles">Huiles & Matières grasses</option>
                            <option value="Épices">Épices & Condiments</option>
                            <option value="Boissons">Boissons & Jus</option>
                            <option value="Conserves">Produits en conserve</option>
                            <option value="Sucre_Sel">Sucre, Sel & Farine</option>
                        </optgroup>
                        <optgroup label="Entretien & Divers">
                            <option value="Entretien">Produits d'entretien</option>
                            <option value="Hygiène">Hygiène & Beauté</option>
                            <option value="Divers">Articles Divers</option>
                        </optgroup>
                    </select>
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black text-gray-400 uppercase ml-1">Unité de mesure</label>
                    <select name="unit" required class="w-full bg-slate-50 border-none rounded-2xl p-4 text-sm font-bold focus:ring-2 focus:ring-emerald-500 transition">
                        <option value="Sac 50kg">Sac (50kg)</option>
                        <option value="Sac 25kg">Sac (25kg)</option>
                        <option value="Carton">Carton (Standard)</option>
                        <option value="Palette">Palette</option>
                        <option value="Bidon 25L">Bidon (25L)</option>
                        <option value="Bidon 5L">Bidon (5L)</option>
                        <option value="Bouteille 1.5L">Bouteille (1.5L)</option>
                        <option value="Pack">Pack (Lot)</option>
                        <option value="Kg">Kilogramme (Kg)</option>
                        <option value="Gramme">Gramme (g)</option>
                        <option value="Litre">Litre (L)</option>
                        <option value="Pièce">Pièce / Unité</option>
                        <option value="Paquet">Paquet / Sachet</option>
                    </select>
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black text-gray-400 uppercase ml-1">Prix Unitaire (FCFA)</label>
                    <input type="number" name="price" required class="w-full bg-slate-50 border-none rounded-2xl p-4 text-sm font-bold focus:ring-2 focus:ring-emerald-500 transition" placeholder="0">
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black text-gray-400 uppercase ml-1">Quantité en Stock</label>
                    <input type="number" name="stock" required class="w-full bg-slate-50 border-none rounded-2xl p-4 text-sm font-bold focus:ring-2 focus:ring-emerald-500 transition" placeholder="0">
                </div>

                

            <div class="pt-8 flex items-center gap-4">
                <a href="{{ route('products.index') }}" class="flex-1 py-4 bg-slate-100 text-slate-500 text-center font-black rounded-2xl uppercase tracking-widest hover:bg-slate-200 transition-all">
                    Annuler
                </a>
                <button type="submit" class="flex-[2] py-4 bg-emerald-500 text-white font-black rounded-2xl uppercase tracking-widest shadow-lg shadow-emerald-100 hover:bg-emerald-600 transition-all">
                    CONFIRMER L'AJOUT AU STOCK
                </button>
            </div>
        </form>
    </div>
</div>
@endsection