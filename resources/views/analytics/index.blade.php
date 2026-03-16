@extends('layouts.admin')

@section('title', 'Analyses & Performance')

@section('content')
<div class="min-h-screen bg-[#F8FAFC]">
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-10">
        <div class="bg-white p-8 rounded-[2.5rem] shadow-xl border border-slate-100">
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2">Revenu Total</p>
            <h3 class="text-3xl font-black text-slate-900">{{ number_format($totalRevenue, 0, ',', ' ') }} <small class="text-emerald-500 text-sm">CFA</small></h3>
        </div>

        <div class="bg-slate-900 p-8 rounded-[2.5rem] shadow-xl text-white relative overflow-hidden">
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2">Performance</p>
            <h3 class="text-3xl font-black text-emerald-400">+ 12%</h3>
            <p class="text-[9px] font-bold text-slate-500 uppercase mt-2">Par rapport au mois dernier</p>
        </div>

        <div class="bg-white p-8 rounded-[2.5rem] shadow-xl border border-slate-100">
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2">Meilleur Produit</p>
            <h3 class="text-xl font-black text-slate-900 uppercase italic">{{ $topProducts->first()->product->name ?? 'N/A' }}</h3>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div class="bg-white rounded-[3rem] shadow-xl border border-slate-100 p-10">
            <h3 class="text-lg font-black text-slate-900 uppercase italic mb-8">Top 5 <span class="text-emerald-500">Ventes</span></h3>
            
            <div class="space-y-6">
                @foreach($topProducts as $item)
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-slate-50 rounded-2xl flex items-center justify-center font-black text-slate-400">
                            0{{ $loop->iteration }}
                        </div>
                        <div>
                            <p class="text-sm font-black text-slate-900 uppercase">{{ $item->product->name }}</p>
                            <p class="text-[10px] font-bold text-slate-400 uppercase">{{ $item->total_qty }} unités vendues</p>
                        </div>
                    </div>
                    <div class="h-2 w-24 bg-slate-100 rounded-full overflow-hidden">
                        <div class="bg-emerald-500 h-full" style="width: {{ ($item->total_qty / $topProducts->first()->total_qty) * 100 }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <div class="bg-emerald-600 rounded-[3rem] shadow-xl p-10 text-white relative overflow-hidden flex flex-col justify-center items-center text-center">
            <i class="fas fa-ticket-alt absolute -right-10 -top-10 text-white/10 text-[15rem] -rotate-12"></i>
            <h3 class="text-2xl font-black uppercase italic tracking-tighter mb-4">Besoin de booster <br>tes ventes ?</h3>
            <p class="text-emerald-100 text-xs font-bold uppercase tracking-widest mb-8">Crée un coupon de réduction pour tes clients fidèles.</p>
            <button class="bg-white text-slate-900 px-8 py-4 rounded-2xl font-black text-[10px] uppercase tracking-widest hover:scale-105 transition-all">
                Lancer une promotion
            </button>
        </div>
    </div>
</div>
@endsection