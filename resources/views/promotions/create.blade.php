@extends('layouts.admin')

@section('title', 'Créer un Coupon')

@section('content')
<div class="min-h-screen bg-[#F8FAFC] flex items-center justify-center p-4">
    
    <div class="max-w-2xl w-full bg-white rounded-[3rem] shadow-2xl border border-slate-100 overflow-hidden">
        
        <div class="bg-slate-900 p-10 text-center relative overflow-hidden">
            <div class="relative z-10">
                <div class="w-16 h-16 bg-orange-500 rounded-2xl flex items-center justify-center mx-auto mb-4 rotate-6 shadow-lg shadow-orange-500/30">
                    <i class="fas fa-ticket-alt text-white text-2xl"></i>
                </div>
                <h2 class="text-2xl font-black text-white uppercase italic tracking-tighter">Nouveau <span class="text-orange-400">Coupon Promo</span></h2>
                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-[0.4em] mt-2">Stimulez vos ventes Green Market</p>
            </div>
            <i class="fas fa-percentage absolute -right-10 -bottom-10 text-slate-800 text-[10rem] opacity-50 italic"></i>
        </div>

        <form action="{{ route('promotions.store') }}" method="POST" class="p-12 space-y-8">
            @csrf 

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                
                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-2">Code Promo (Ex: SOLDES20)</label>
                    <div class="relative">
                        <input type="text" name="code" required placeholder="OFFRE2026"
                               class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl p-4 pl-12 text-sm font-black text-slate-900 focus:border-orange-500 focus:bg-white outline-none transition-all uppercase">
                        <i class="fas fa-tag absolute left-4 top-1/2 -translate-y-1/2 text-slate-300"></i>
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-2">Type de remise</label>
                    <div class="relative">
                        <select name="type" required class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl p-4 pl-12 text-sm font-bold text-slate-700 focus:border-orange-500 focus:bg-white outline-none appearance-none cursor-pointer">
                            <option value="percent">Pourcentage (%)</option>
                            <option value="fixed">Montant Fixe (CFA)</option>
                        </select>
                        <i class="fas fa-filter absolute left-4 top-1/2 -translate-y-1/2 text-slate-300"></i>
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-2">Valeur de la remise</label>
                    <div class="relative">
                        <input type="number" name="reward" required placeholder="Ex: 10 ou 500"
                               class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl p-4 pl-12 text-sm font-black text-slate-900 focus:border-orange-500 focus:bg-white outline-none transition-all">
                        <i class="fas fa-gift absolute left-4 top-1/2 -translate-y-1/2 text-slate-300"></i>
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-2">Nombre max d'utilisations</label>
                    <div class="relative">
                        <input type="number" name="usage_limit" value="100" required
                               class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl p-4 pl-12 text-sm font-black text-slate-900 focus:border-orange-500 focus:bg-white outline-none transition-all">
                        <i class="fas fa-users absolute left-4 top-1/2 -translate-y-1/2 text-slate-300"></i>
                    </div>
                </div>

                <div class="space-y-2 md:col-span-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-2">Date de fin de validité</label>
                    <div class="relative">
                        <input type="date" name="expires_at" required
                               class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl p-4 pl-12 text-sm font-black text-slate-900 focus:border-orange-500 focus:bg-white outline-none transition-all">
                        <i class="fas fa-calendar-times absolute left-4 top-1/2 -translate-y-1/2 text-slate-300"></i>
                    </div>
                </div>

            </div>

            <div class="pt-6 flex flex-col md:flex-row gap-4">
                <button type="submit" class="flex-1 bg-slate-900 hover:bg-orange-600 text-white font-black uppercase tracking-widest p-6 rounded-2xl shadow-xl transition-all duration-300 flex items-center justify-center gap-3">
                    <i class="fas fa-plus-circle text-orange-400"></i>
                    Activer la promotion
                </button>
                
                <a href="{{ route('promotions.index') }}" class="flex-1 bg-slate-100 hover:bg-slate-200 text-slate-500 font-black uppercase tracking-widest p-6 rounded-2xl text-center transition-all">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection