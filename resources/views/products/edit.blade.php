@extends('layouts.admin')

@section('title', 'Modifier le Produit')

@section('content')
<div class="max-w-2xl mx-auto bg-white rounded-xl shadow-sm border border-blue-100 overflow-hidden">
    <div class="bg-blue-600 p-4 text-white font-bold uppercase text-xs tracking-widest flex justify-between">
        <span><i class="fas fa-edit mr-2"></i> Modification du produit</span>
        <span class="opacity-50">#ID-{{ $product->id }}</span>
    </div>
    
    <form action="{{ route('products.update', $product) }}" method="POST" class="p-8 space-y-6">
        @csrf
        @method('PUT') <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-1">
                <label class="text-xs font-black text-gray-500 uppercase">Désignation</label>
                <input type="text" name="name" value="{{ $product->name }}" required class="w-full border-gray-200 rounded-lg focus:ring-blue-500">
            </div>

            <div class="space-y-1">
                <label class="text-xs font-black text-gray-500 uppercase">Bastion</label>
                <select name="store_id" required class="w-full border-gray-200 rounded-lg focus:ring-blue-500">
                    @foreach($stores as $store)
                        <option value="{{ $store->id }}" {{ $product->store_id == $store->id ? 'selected' : '' }}>
                            {{ $store->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="space-y-1">
                <label class="text-xs font-black text-gray-500 uppercase">Prix (CFA)</label>
                <input type="number" name="price" value="{{ $product->price }}" required class="w-full border-gray-200 rounded-lg">
            </div>

            <div class="space-y-1">
                <label class="text-xs font-black text-gray-500 uppercase">Quantité</label>
                <input type="number" name="stock" value="{{ $product->stock }}" required class="w-full border-gray-200 rounded-lg">
            </div>

            <div class="space-y-1">
                <label class="text-xs font-black text-gray-500 uppercase">Unité</label>
                <select name="unit" class="w-full border-gray-200 rounded-lg">
                    <option value="Sac 50kg" {{ $product->unit == 'Sac 50kg' ? 'selected' : '' }}>Sac (50kg)</option>
                    <option value="Carton" {{ $product->unit == 'Carton' ? 'selected' : '' }}>Carton</option>
                    <option value="Bidon 25L" {{ $product->unit == 'Bidon 25L' ? 'selected' : '' }}>Bidon (25L)</option>
                    <option value="Pièce" {{ $product->unit == 'Pièce' ? 'selected' : '' }}>Pièce</option>
                </select>
            </div>

            <div class="space-y-1">
                <label class="text-xs font-black text-gray-500 uppercase">Catégorie</label>
                <input type="text" name="category" value="{{ $product->category }}" required class="w-full border-gray-200 rounded-lg">
            </div>
        </div>

        <div class="pt-6 flex items-center justify-end space-x-4 border-t border-gray-100">
            <a href="{{ route('products.index') }}" class="text-gray-400 hover:text-gray-600 text-sm font-bold uppercase">Retour</a>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg font-bold transition shadow-lg">
                ENREGISTRER LES MODIFICATIONS
            </button>
        </div>
    </form>
</div>
@endsection