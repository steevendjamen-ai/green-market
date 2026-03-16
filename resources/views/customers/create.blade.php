@extends('layouts.admin')

@section('title', 'Nouveau Client')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-8 flex items-center gap-4">
        <a href="{{ route('customers.index') }}" class="w-10 h-10 bg-white rounded-xl flex items-center justify-center text-slate-400 hover:text-emerald-500 shadow-sm transition-all">
            <i class="fas fa-chevron-left"></i>
        </a>
        <h3 class="font-black text-slate-900 uppercase tracking-tight text-2xl">
            Ajouter un <span class="text-emerald-500">Client</span>
        </h3>
    </div>

    <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm">
        <form action="{{ route('customers.store') }}" method="POST">
            @csrf
            <div class="space-y-6">
                {{-- Nom Complet --}}
                <div>
                    <label class="block text-[10px] font-black uppercase text-slate-400 mb-2 ml-2">Identité du client</label>
                    <div class="relative">
                        <i class="fas fa-user absolute left-4 top-1/2 -translate-y-1/2 text-emerald-500"></i>
                        <input type="text" name="name" required placeholder="Ex: Jean Dupont" 
                               class="w-full bg-slate-50 border-none rounded-2xl pl-12 pr-4 py-4 text-sm font-bold text-slate-700 focus:ring-2 focus:ring-emerald-500 outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Téléphone --}}
                    <div>
                        <label class="block text-[10px] font-black uppercase text-slate-400 mb-2 ml-2">Téléphone</label>
                        <div class="relative">
                            <i class="fas fa-phone absolute left-4 top-1/2 -translate-y-1/2 text-emerald-500"></i>
                            <input type="text" name="phone" placeholder="690000000" 
                                   class="w-full bg-slate-50 border-none rounded-2xl pl-12 pr-4 py-4 text-sm font-bold text-slate-700 focus:ring-2 focus:ring-emerald-500 outline-none">
                        </div>
                    </div>

                    {{-- Email --}}
                    <div>
                        <label class="block text-[10px] font-black uppercase text-slate-400 mb-2 ml-2">Email (Optionnel)</label>
                        <div class="relative">
                            <i class="fas fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-emerald-500"></i>
                            <input type="email" name="email" placeholder="client@email.com" 
                                   class="w-full bg-slate-50 border-none rounded-2xl pl-12 pr-4 py-4 text-sm font-bold text-slate-700 focus:ring-2 focus:ring-emerald-500 outline-none">
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-10">
                <button type="submit" class="w-full bg-slate-900 text-white font-black uppercase text-[11px] tracking-[0.2em] py-5 rounded-2xl shadow-xl hover:bg-emerald-600 transition-all flex items-center justify-center gap-3">
                    <i class="fas fa-save"></i>
                    Enregistrer dans la base
                </button>
            </div>
        </form>
    </div>
</div>
@endsection