@extends('layouts.admin')

@section('title', 'Tableau de Bord')

@section('content')
<div class="space-y-8 animate-fade-in-down">
    
    {{-- 1. HEADER DYNAMIQUE : IA & ANALYTICS --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 bg-slate-900 dark:bg-emerald-950 rounded-[3rem] p-10 text-white relative overflow-hidden shadow-2xl border border-slate-800 transition-colors duration-300">
            <div class="relative z-10">
                <div class="flex items-center gap-4 mb-6">
                    <span class="px-4 py-1.5 bg-emerald-500 rounded-full text-[10px] font-black uppercase tracking-widest">IA Active</span>
                    <span class="text-slate-400 text-[10px] font-black uppercase tracking-widest italic">Analyse en temps réel</span>
                </div>
                <h2 class="text-5xl font-black italic uppercase tracking-tighter leading-none">
                    Bastion <br><span class="text-emerald-400 italic">Analytique</span>
                </h2>
                <p class="mt-6 text-slate-400 text-sm font-medium max-w-md leading-relaxed">
                    Valeur théorique de votre stock : <span class="text-white font-bold">{{ number_format($totalInventoryValue, 0, ',', ' ') }} CFA</span>. Optimisez vos flux via nos prévisions IA.
                </p>
                <div class="mt-8 flex gap-4">
                    <a href="{{ route('products.forecast') }}" class="bg-white text-slate-900 px-6 py-3 rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-emerald-400 transition-all">
                        <i class="fas fa-brain mr-2"></i> Prévisions IA
                    </a>
                </div>
            </div>
            <i class="fas fa-chart-line absolute -bottom-10 -right-10 text-[15rem] text-white opacity-5 rotate-12"></i>
        </div>

        {{-- CHIFFRE D'AFFAIRES RÉEL --}}
        <a href="{{ route('analytics.index') }}" class="group bg-emerald-500 rounded-[3rem] p-10 text-white shadow-2xl shadow-emerald-200/50 dark:shadow-none relative overflow-hidden transition-transform hover:scale-[1.02]">
            <p class="text-[10px] font-black uppercase tracking-[0.3em] mb-2 opacity-80">Ventes Totales</p>
            {{-- MODIFICATION : Variable dynamique pour le prix total --}}
            <h3 class="text-4xl font-black italic tracking-tighter uppercase">
                {{ number_format($totalSalesValue, 0, ',', ' ') }} <small class="text-lg">CFA</small>
            </h3>
            <div class="mt-10 pt-10 border-t border-white/20">
                <div class="flex justify-between items-end">
                    <div>
                        <p class="text-[10px] font-black uppercase opacity-60">Status Performance</p>
                        <p class="text-2xl font-black">LIVE</p>
                    </div>
                    <i class="fas fa-arrow-trend-up text-4xl group-hover:translate-x-2 group-hover:-translate-y-2 transition-transform"></i>
                </div>
            </div>
        </a>
    </div>

    {{-- 2. GRILLE DE STATS DYNAMIQUES --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        
        {{-- Stock Bas (Dynamique) --}}
        <div class="bg-white dark:bg-slate-900 p-8 rounded-[2.5rem] border border-slate-100 dark:border-slate-800 shadow-sm">
            <div class="w-12 h-12 bg-orange-50 dark:bg-orange-500/10 rounded-2xl flex items-center justify-center mb-6">
                <i class="fas fa-exclamation-triangle text-orange-500"></i>
            </div>
            <p class="text-[10px] font-black uppercase text-slate-400 tracking-widest italic">Alerte Stock</p>
            <h4 class="text-2xl font-black text-slate-900 dark:text-white mt-1">{{ $lowStockCount }} Articles</h4>
            <a href="{{ route('products.low_stock') }}" class="text-[9px] font-black text-orange-500 uppercase mt-4 block hover:underline text-right italic">Réapprovisionner →</a>
        </div>

        {{-- Produits (Dynamique) --}}
        <div class="bg-white dark:bg-slate-900 p-8 rounded-[2.5rem] border border-slate-100 dark:border-slate-800 shadow-sm">
            <div class="w-12 h-12 bg-blue-50 dark:bg-blue-500/10 rounded-2xl flex items-center justify-center mb-6">
                <i class="fas fa-box text-blue-500"></i>
            </div>
            <p class="text-[10px] font-black uppercase text-slate-400 tracking-widest italic">Catalogue</p>
            <h4 class="text-2xl font-black text-slate-900 dark:text-white mt-1">{{ $totalProducts }} Références</h4>
            <a href="{{ route('products.index') }}" class="text-[9px] font-black text-blue-500 uppercase mt-4 block hover:underline text-right italic">Voir tout →</a>
        </div>

        {{-- Clients (Dynamique) --}}
        <div class="bg-white dark:bg-slate-900 p-8 rounded-[2.5rem] border border-slate-100 dark:border-slate-800 shadow-sm">
            <div class="w-12 h-12 bg-emerald-50 dark:bg-emerald-500/10 rounded-2xl flex items-center justify-center mb-6">
                <i class="fas fa-users text-emerald-500"></i>
            </div>
            <p class="text-[10px] font-black uppercase text-slate-400 tracking-widest italic">Fidélité</p>
            <h4 class="text-2xl font-black text-slate-900 dark:text-white mt-1">{{ $customerCount }} Clients</h4>
            <a href="{{ route('customers.index') }}" class="text-[9px] font-black text-emerald-500 uppercase mt-4 block hover:underline text-right italic">Gérer CRM →</a>
        </div>

        {{-- Bastions (Dynamique) --}}
        <div class="bg-white dark:bg-slate-900 p-8 rounded-[2.5rem] border border-slate-100 dark:border-slate-800 shadow-sm">
            <div class="w-12 h-12 bg-slate-100 dark:bg-slate-800 rounded-2xl flex items-center justify-center mb-6">
                <i class="fas fa-store text-slate-600 dark:text-slate-400"></i>
            </div>
            <p class="text-[10px] font-black uppercase text-slate-400 tracking-widest italic">Points de vente</p>
            <h4 class="text-2xl font-black text-slate-900 dark:text-white mt-1">{{ $storeCount }} Bastions</h4>
            <a href="{{ route('stores.index') }}" class="text-[9px] font-black text-slate-400 uppercase mt-4 block hover:underline text-right italic">État des sites →</a>
        </div>
    </div>

    {{-- 3. JOURNAL DE FLUX RÉEL --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- Liste des ventes dynamiques --}}
        <div class="lg:col-span-2 bg-white dark:bg-slate-900 rounded-[3rem] p-10 border border-slate-100 dark:border-slate-800 shadow-sm">
            <div class="flex justify-between items-center mb-8">
                <h3 class="font-black text-slate-900 dark:text-white uppercase italic tracking-tighter text-xl underline decoration-emerald-500 decoration-4">Journal de flux</h3>
                <a href="{{ route('sales.index') }}" class="text-[10px] font-black uppercase text-slate-400 hover:text-emerald-500 transition-colors italic">Journal Complet <i class="fas fa-external-link-alt ml-1"></i></a>
            </div>
            
            <div class="space-y-4">
                @forelse($recentSales as $sale)
                    <div class="flex items-center justify-between p-5 bg-slate-50 dark:bg-slate-800/50 rounded-2xl hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 bg-white dark:bg-slate-700 rounded-xl flex items-center justify-center shadow-sm">
                                <i class="fas fa-shopping-cart text-emerald-500"></i>
                            </div>
                            <div>
                                <p class="text-xs font-black text-slate-800 dark:text-slate-200 uppercase italic">Vente #{{ $sale->id }}</p>
                                <p class="text-[10px] text-slate-400 font-bold uppercase italic">{{ $sale->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                        <span class="text-sm font-black text-slate-900 dark:text-white italic">{{ number_format($sale->total_price, 0, ',', ' ') }} CFA</span>
                    </div>
                @empty
                    <div class="text-center py-10">
                        <p class="text-slate-400 text-[10px] font-black uppercase tracking-widest italic">Aucune transaction enregistrée</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Actions Marketing --}}
        <div class="bg-slate-900 dark:bg-black rounded-[3rem] p-10 text-white relative overflow-hidden">
            <h3 class="font-black uppercase italic tracking-tighter text-xl mb-6">Actions <span class="text-emerald-500">Marketing</span></h3>
            <div class="space-y-3">
                <a href="{{ route('promotions.index') }}" class="flex items-center justify-between p-4 bg-white/5 hover:bg-white/10 rounded-2xl transition-all border border-white/5">
                    <span class="text-[10px] font-black uppercase tracking-widest">Nouvelle Promo</span>
                    <i class="fas fa-plus text-xs"></i>
                </a>
                <a href="{{ route('notifications.index') }}" class="flex items-center justify-between p-4 bg-white/5 hover:bg-white/10 rounded-2xl transition-all border border-white/5">
                    <span class="text-[10px] font-black uppercase tracking-widest">Alerte Équipe</span>
                    <i class="fas fa-bell text-xs"></i>
                </a>
            </div>
            <i class="fas fa-ticket-alt absolute -bottom-8 -left-8 text-8xl opacity-10 -rotate-12"></i>
        </div>
    </div>
</div>
@endsection