@extends('layouts.admin')

@section('title', 'Zones Critiques - Stock Bas')

@section('content')
<div class="min-h-screen">
    
    <div class="flex items-center space-x-4 mb-10">
        <div class="bg-red-600 p-4 rounded-2xl shadow-[0_0_25px_rgba(220,38,38,0.4)] animate-pulse">
            <i class="fas fa-exclamation-triangle text-white text-xl"></i>
        </div>
        <div>
            <h2 class="text-3xl font-black text-slate-900 uppercase tracking-tighter">Zones <span class="text-red-600">Critiques</span></h2>
            <p class="text-[10px] text-red-500 font-black uppercase tracking-[0.4em]">Action immédiate requise (Stock ≤ 10)</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        @forelse($products as $product)
        <div class="relative group bg-white border border-red-100 p-8 rounded-[3rem] shadow-xl transition-all hover:scale-[1.02] overflow-hidden">
            
            <div class="absolute -right-6 -bottom-6 opacity-5 group-hover:opacity-10 transition-opacity">
                <i class="fas fa-box-open text-[12rem] text-red-600"></i>
            </div>

            <div class="relative z-10">
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <h3 class="text-2xl font-black text-slate-900 tracking-tight uppercase leading-none">{{ $product->name }}</h3>
                        <p class="text-[10px] text-slate-400 font-bold uppercase mt-1">{{ $product->store->name ?? 'Aucun bastion' }}</p>
                    </div>
                    <span class="bg-red-600 text-white text-[9px] font-black px-3 py-1 rounded-full shadow-lg shadow-red-600/20 uppercase">Urgent</span>
                </div>

                <div class="space-y-4 mb-8">
                    <div class="flex justify-between border-b border-slate-50 pb-2">
                        <span class="text-slate-400 text-[10px] font-black uppercase tracking-widest">État actuel</span>
                        <span class="text-red-600 font-black text-lg">{{ $product->stock }} <small class="text-xs uppercase">{{ $product->unit }}</small></span>
                    </div>
                    <div class="flex justify-between border-b border-slate-50 pb-2">
                        <span class="text-slate-400 text-[10px] font-black uppercase tracking-widest">Valeur Unitaire</span>
                        <span class="text-slate-700 font-black">{{ number_format($product->price, 0, ',', ' ') }} F</span>
                    </div>
                </div>

                <a href="{{ route('purchases.create', ['product_id' => $product->id]) }}" class="block w-full text-center bg-slate-900 text-white py-4 rounded-2xl font-black text-[10px] uppercase tracking-widest hover:bg-red-600 transition-all shadow-xl shadow-slate-200">
                    <i class="fas fa-cart-plus mr-2 text-emerald-400"></i> Lancer un réapprovisionnement
                </a>
            </div>
        </div>
        @empty
        <div class="col-span-full py-20 text-center bg-emerald-50 rounded-[3rem] border border-emerald-100">
            <div class="w-20 h-20 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-check-double text-3xl"></i>
            </div>
            <h3 class="text-xl font-black text-emerald-900 uppercase">Tout est sous contrôle</h3>
            <p class="text-emerald-600 text-xs font-bold uppercase tracking-widest mt-2">Aucun produit n'est actuellement en stock critique.</p>
        </div>
        @endforelse
    </div>
</div>
@endsection