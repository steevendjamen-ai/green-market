@extends('layouts.admin')

@section('title', 'Journal des Ventes')

@section('content')
<div class="min-h-screen bg-[#F8FAFC]">
    <div class="max-w-7xl mx-auto">
        
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-6">
            <div>
                <h1 class="text-3xl font-black text-slate-900 uppercase italic tracking-tighter">
                    Journal des <span class="text-emerald-500">Ventes</span>
                </h1>
                <p class="text-slate-400 text-xs font-bold uppercase tracking-[0.3em] mt-1">Flux de trésorerie GREEN.</p>
            </div>

            <div class="flex gap-4">
                <div class="bg-white px-6 py-4 rounded-[2rem] shadow-sm border border-slate-100 flex items-center gap-4">
                    <div class="w-10 h-10 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center">
                        <i class="fas fa-receipt"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-slate-400 uppercase">Transactions</p>
                        <p class="text-xl font-black text-slate-900">{{ $sales->count() }}</p>
                    </div>
                </div>

                <div class="bg-slate-900 px-6 py-4 rounded-[2rem] shadow-lg flex items-center gap-4">
                    <div class="w-10 h-10 bg-emerald-500 text-white rounded-full flex items-center justify-center">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-slate-400 uppercase text-emerald-500">Total CA</p>
                        <p class="text-xl font-black text-white">
                            {{ number_format($sales->sum('total_price'), 0, ',', ' ') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-[2.5rem] shadow-sm border border-slate-100 mb-8">
            <form action="{{ route('sales.index') }}" method="GET" class="flex flex-wrap items-center gap-4">
                <div class="flex-1 min-w-[200px]">
                    <select name="product_id" class="w-full bg-slate-50 border-none rounded-2xl p-4 text-xs font-bold text-slate-600 focus:ring-2 focus:ring-emerald-500">
                        <option value="">Tous les produits</option>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}" {{ request('product_id') == $product->id ? 'selected' : '' }}>
                                {{ $product->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="bg-slate-900 text-white px-8 py-4 rounded-2xl font-black text-[10px] uppercase tracking-widest hover:bg-emerald-600 transition-all">
                    <i class="fas fa-filter mr-2"></i> Filtrer
                </button>
                
                @if(request()->filled('product_id'))
                    <a href="{{ route('sales.index') }}" class="text-slate-400 text-[10px] font-black uppercase underline decoration-2 underline-offset-4 hover:text-red-500 transition-colors">
                        Effacer les filtres
                    </a>
                @endif
            </form>
        </div>

        <div class="bg-white rounded-[2.5rem] shadow-xl border border-slate-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-900 text-white">
                            <th class="p-6 text-[10px] font-black uppercase tracking-widest">Date & Heure</th>
                            <th class="p-6 text-[10px] font-black uppercase tracking-widest">Produit</th>
                            <th class="p-6 text-[10px] font-black uppercase tracking-widest text-center">Quantité</th>
                            <th class="p-6 text-[10px] font-black uppercase tracking-widest text-right">Prix Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($sales as $sale)
                            <tr class="hover:bg-slate-50 transition-colors group">
                                <td class="p-6">
                                    <div class="flex flex-col">
                                        {{-- On s'assure que la date est bien formatée si c'est un objet Carbon --}}
                                        <span class="text-sm font-black text-slate-900">
                                            {{ is_string($sale->sale_date) ? date('d/m/Y', strtotime($sale->sale_date)) : $sale->sale_date->format('d/m/Y') }}
                                        </span>
                                        <span class="text-[10px] font-bold text-slate-400">{{ $sale->created_at->format('H:i') }}</span>
                                    </div>
                                </td>
                                <td class="p-6">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 bg-slate-100 rounded-lg flex items-center justify-center text-slate-400 group-hover:bg-emerald-100 group-hover:text-emerald-600 transition-colors">
                                            <i class="fas fa-box-open text-xs"></i>
                                        </div>
                                        <span class="text-sm font-bold text-slate-700 uppercase">{{ $sale->product->name }}</span>
                                    </div>
                                </td>
                                <td class="p-6 text-center">
                                    <span class="inline-block bg-slate-100 px-3 py-1 rounded-full text-[10px] font-black text-slate-600">
                                        {{ $sale->quantity }} {{ $sale->product->unit }}
                                    </span>
                                </td>
                                <td class="p-6 text-right">
                                    <span class="text-base font-black text-emerald-600">
                                        {{ number_format($sale->total_price, 0, ',', ' ') }} 
                                        <small class="text-[10px] font-bold uppercase text-slate-400">CFA</small>
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="p-20 text-center">
                                    <div class="opacity-20 mb-4 text-slate-300">
                                        <i class="fas fa-receipt text-6xl"></i>
                                    </div>
                                    <p class="text-slate-400 font-bold uppercase text-xs tracking-widest">Aucune vente enregistrée pour le moment</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-8 flex justify-end">
            <a href="{{ route('products.index') }}" class="bg-white border border-slate-200 text-slate-900 px-8 py-4 rounded-2xl font-black text-[10px] uppercase tracking-widest hover:bg-slate-50 transition-all flex items-center gap-3 shadow-sm mr-4">
                 Catalogue
            </a>
            <a href="{{ route('sales.create') }}" class="bg-slate-900 text-white px-8 py-4 rounded-2xl font-black text-[10px] uppercase tracking-widest hover:bg-emerald-600 transition-all flex items-center gap-2 shadow-lg">
                <i class="fas fa-plus text-emerald-500"></i> Nouvelle Vente
            </a>
        </div>
    </div>
</div>
@endsection