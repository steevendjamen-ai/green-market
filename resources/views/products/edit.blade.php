@extends('layouts.admin')

@section('title', 'Modifier la Gemme')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-black text-slate-800 uppercase tracking-tighter">Modifier : {{ $product->name }}</h2>
        <a href="{{ route('products.index') }}" class="text-xs font-bold text-slate-400 hover:text-slate-600 transition flex items-center gap-2">
            <i class="fas fa-arrow-left"></i> RETOUR AU CATALOGUE
        </a>
    </div>

    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="bg-amber-500 p-5 text-white font-bold uppercase text-xs tracking-widest flex justify-between items-center">
            <span><i class="fas fa-edit mr-2"></i> Mise à jour des informations</span>
            <span class="text-[10px] bg-amber-600 px-3 py-1 rounded-full text-amber-100 italic">Mode Edition</span>
        </div>
        
        <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="p-8 space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-2">
                    <label class="text-[10px] font-black text-gray-400 uppercase ml-1">Désignation du produit</label>
                    <input type="text" name="name" value="{{ $product->name }}" required class="w-full bg-slate-50 border-none rounded-2xl p-4 text-sm font-bold focus:ring-2 focus:ring-amber-500 transition">
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black text-gray-400 uppercase ml-1">Bastion d'affectation</label>
                    <select name="store_id" required class="w-full bg-slate-50 border-none rounded-2xl p-4 text-sm font-bold focus:ring-2 focus:ring-amber-500 transition">
                        @foreach($stores as $store)
                            <option value="{{ $store->id }}" {{ $product->store_id == $store->id ? 'selected' : '' }}>
                                {{ $store->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black text-gray-400 uppercase ml-1">Catégorie</label>
                    <select name="category" required class="w-full bg-slate-50 border-none rounded-2xl p-4 text-sm font-bold focus:ring-2 focus:ring-amber-500 transition">
                        @php
                            $categories = [
                                'Alimentaire' => ['Céréales', 'Légumineuses', 'Huiles', 'Épices', 'Boissons', 'Conserves', 'Sucre_Sel'],
                                'Entretien & Divers' => ['Entretien', 'Hygiène', 'Divers']
                            ];
                        @endphp
                        @foreach($categories as $group => $options)
                            <optgroup label="{{ $group }}">
                                @foreach($options as $option)
                                    <option value="{{ $option }}" {{ $product->category == $option ? 'selected' : '' }}>{{ $option }}</option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black text-gray-400 uppercase ml-1">Unité de mesure</label>
                    <select name="unit" required class="w-full bg-slate-50 border-none rounded-2xl p-4 text-sm font-bold focus:ring-2 focus:ring-amber-500 transition">
                        @php
                            $units = ['Sac 50kg', 'Sac 25kg', 'Carton', 'Palette', 'Bidon 25L', 'Bidon 5L', 'Bouteille 1.5L', 'Pack', 'Kg', 'Gramme', 'Litre', 'Pièce', 'Paquet'];
                        @endphp
                        @foreach($units as $u)
                            <option value="{{ $u }}" {{ $product->unit == $u ? 'selected' : '' }}>{{ $u }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black text-gray-400 uppercase ml-1">Prix Unitaire (FCFA)</label>
                    <input type="number" name="price" value="{{ $product->price }}" required class="w-full bg-slate-50 border-none rounded-2xl p-4 text-sm font-bold focus:ring-2 focus:ring-amber-500 transition">
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black text-gray-400 uppercase ml-1">Quantité en Stock</label>
                    <input type="number" name="stock" value="{{ $product->stock }}" required class="w-full bg-slate-50 border-none rounded-2xl p-4 text-sm font-bold focus:ring-2 focus:ring-amber-500 transition">
                </div>

                <div class="md:col-span-2 space-y-2">
                    <label class="text-[10px] font-black text-gray-400 uppercase ml-1">Image du produit</label>
                    @if($product->image)
                        <div class="mb-3">
                            <img src="{{ asset('storage/' . $product->image) }}" class="w-20 h-20 object-cover rounded-xl border border-slate-200 shadow-sm">
                            <p class="text-[10px] text-slate-400 italic">Image actuelle</p>
                        </div>
                    @endif
                    <input type="file" name="image" class="w-full bg-slate-50 border-dashed border-2 border-slate-200 rounded-2xl p-4 text-xs font-bold text-slate-400">
                </div>
            </div>

            <div class="pt-8 flex items-center gap-4">
                <a href="{{ route('products.index') }}" class="flex-1 py-4 bg-slate-100 text-slate-500 text-center font-black rounded-2xl uppercase tracking-widest hover:bg-slate-200 transition-all">
                    Annuler
                </a>
                <button type="submit" class="flex-[2] py-4 bg-amber-500 text-white font-black rounded-2xl uppercase tracking-widest shadow-lg shadow-amber-100 hover:bg-amber-600 transition-all">
                    ENREGISTRER LES MODIFICATIONS
                </button>
            </div>
        </form>
    </div>
</div>
@endsection