@extends('layouts.admin')

@section('title', 'Prévisions & IA Stocks')

@section('content')

<div class="mb-8 flex justify-between items-end">
    <div>
        <h3 class="font-black text-slate-900 uppercase italic tracking-tight text-2xl">
            Analyse <span class="text-emerald-500">Prédictive</span>
        </h3>
        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">Basé sur les ventes des 30 derniers jours</p>
    </div>
    
    {{-- Petit badge récapitulatif --}}
    <div class="hidden md:flex gap-4">
        <div class="bg-white px-4 py-2 rounded-2xl border border-slate-100 shadow-sm">
            <p class="text-[8px] font-black text-slate-400 uppercase">Alertes Rupture</p>
            <p class="text-lg font-black text-rose-500">{{ $products->filter(fn($p) => $p->getStockForecast()['status'] == 'critical')->count() }}</p>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @foreach($products as $product)
        @php 
            $forecast = $product->getStockForecast(); 
            // SÉCURITÉ : On vérifie si days_left est un nombre pour le calcul de la barre
            $isNumeric = is_numeric($forecast['days_left']);
            $progressWidth = $isNumeric ? min(100, ($forecast['days_left'] / 30) * 100) : 100;
        @endphp
        
        <div class="bg-white rounded-[2.5rem] p-6 border border-slate-100 shadow-sm hover:shadow-xl transition-all group">
            <div class="flex justify-between items-start mb-4">
                <div class="w-12 h-12 bg-slate-50 rounded-2xl flex items-center justify-center text-slate-400 group-hover:text-emerald-500 transition-colors">
                    <i class="fas fa-brain"></i>
                </div>
                
                {{-- Badge de statut dynamique --}}
                <span class="px-3 py-1 rounded-full text-[9px] font-black uppercase bg-{{ $forecast['color'] }}-100 text-{{ $forecast['color'] }}-600 {{ $forecast['status'] == 'critical' ? 'animate-pulse' : '' }}">
                    {{ $forecast['status'] }}
                </span>
            </div>

            <h4 class="font-black text-slate-900 uppercase text-sm mb-1">{{ $product->name }}</h4>
            <p class="text-[10px] text-slate-400 font-bold uppercase mb-6">{{ $product->category }}</p>

            <div class="space-y-4">
                {{-- Barre de progression visuelle corrigée --}}
                <div class="w-full bg-slate-100 h-2 rounded-full overflow-hidden">
                    <div class="h-full bg-{{ $forecast['color'] }}-500 transition-all duration-1000" 
                         style="width: {{ $progressWidth }}%"></div>
                </div>

                <div class="flex justify-between items-end">
                    <div>
                        <p class="text-[9px] text-slate-400 font-black uppercase">Vitesse de vente</p>
                        <p class="text-sm font-black">
                            {{ $forecast['sales_per_day'] }} 
                            <span class="text-[10px] text-slate-400 font-medium lowercase">/ jour</span>
                        </p>
                    </div>
                    <div class="text-right">
                        <p class="text-[9px] text-slate-400 font-black uppercase italic">Épuisement</p>
                        <p class="text-2xl font-black {{ $forecast['status'] == 'critical' ? 'text-rose-500' : 'text-slate-900' }}">
                            {{ $forecast['days_left'] }} 
                            @if($isNumeric)
                                <span class="text-[10px] uppercase text-slate-400">Jours</span>
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            <div class="mt-6 pt-6 border-t border-slate-50 flex justify-between items-center">
                <div class="flex flex-col">
                    <span class="text-[8px] font-black text-slate-400 uppercase tracking-tighter">Stock Actuel</span>
                    <span class="text-xs font-bold">{{ $product->stock }} {{ $product->unit }}</span>
                </div>
                
                @if($product->stock <= 10)
                    <a href="{{ route('purchases.create', ['product_id' => $product->id]) }}" 
                       class="bg-{{ $forecast['color'] }}-500 text-white text-[9px] font-black uppercase px-4 py-2 rounded-xl shadow-lg shadow-{{ $forecast['color'] }}-200">
                        Réapprovisionner
                    </a>
                @else
                    <span class="text-[9px] font-black text-emerald-500 uppercase italic">
                        <i class="fas fa-check-circle mr-1"></i> Optimisé
                    </span>
                @endif
            </div>
        </div>
    @endforeach
</div>

@if($products->isEmpty())
    <div class="text-center py-20">
        <i class="fas fa-box-open text-6xl text-slate-200 mb-4"></i>
        <p class="text-slate-400 font-bold uppercase text-xs tracking-widest">Aucune donnée d'analyse disponible</p>
    </div>
@endif

@endsection