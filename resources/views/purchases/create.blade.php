@extends('layouts.admin')

@section('title', 'Nouvel Approvisionnement')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-4">
        <a href="{{ route('purchases.index') }}" class="text-slate-500 hover:text-slate-800 text-xs font-black uppercase tracking-widest flex items-center gap-2">
            <i class="fas fa-arrow-left"></i> Retour au journal
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-md overflow-hidden border border-gray-100">
        <div class="bg-blue-600 p-4 text-white font-bold uppercase text-[10px] tracking-[0.2em] text-center">
            Formulaire d'Achat Stock
        </div>
        
        <form action="{{ route('purchases.store') }}" method="POST" class="p-8 space-y-5">
            @csrf

            <div class="space-y-1">
                <label class="text-[10px] font-black text-gray-400 uppercase">Sélectionner le Produit</label>
                <select name="product_id" required class="w-full border-gray-200 rounded-lg focus:ring-blue-500">
                    <option value="">-- Quel produit achetez-vous ? --</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}">{{ $product->name }} (Stock actuel : {{ $product->stock }})</option>
                    @endforeach
                </select>
            </div>

            <div class="space-y-1">
                <label class="text-[10px] font-black text-gray-400 uppercase">Fournisseur</label>
                <select name="supplier_id" required class="w-full border-gray-200 rounded-lg focus:ring-blue-500">
                    <option value="">-- Chez qui achetez-vous ? --</option>
                    @foreach($suppliers as $supplier)
                        <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-1">
                    <label class="text-[10px] font-black text-gray-400 uppercase">Quantité achetée</label>
                    <input type="number" name="quantity" min="1" required class="w-full border-gray-200 rounded-lg focus:ring-blue-500" placeholder="0">
                </div>
                <div class="space-y-1">
                    <label class="text-[10px] font-black text-gray-400 uppercase">Prix d'achat unitaire (CFA)</label>
                    <input type="number" name="unit_price" required class="w-full border-gray-200 rounded-lg focus:ring-blue-500" placeholder="0">
                </div>
            </div>

            <div class="space-y-1">
                <label class="text-[10px] font-black text-gray-400 uppercase">Date de l'opération</label>
                <input type="date" name="purchase_date" value="{{ date('Y-m-d') }}" required class="w-full border-gray-200 rounded-lg focus:ring-blue-500">
            </div>

            <div class="pt-4">
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-lg font-black uppercase tracking-widest transition shadow-lg">
                    VALIDER L'ACHAT ET AUGMENTER LE STOCK
                </button>
            </div>
        </form>
    </div>
</div>
@endsection