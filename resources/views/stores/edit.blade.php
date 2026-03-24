@extends('layouts.admin')

@section('title', 'Modifier le Bastion')

@section('content')
<div class="p-6 max-w-xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-black text-slate-800 uppercase tracking-tighter">Modifier le Boutique</h2>
        <a href="{{ route('stores.index') }}" class="text-xs font-bold text-slate-400 hover:text-slate-600 transition flex items-center gap-2">
            <i class="fas fa-arrow-left"></i> RETOUR À LA LISTE
        </a>
    </div>

    <form action="{{ route('stores.update', $store->id) }}" method="POST" class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100 space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-[10px] font-black uppercase text-slate-400 mb-2 ml-1">Nom du Bastion</label>
            <input type="text" name="name" value="{{ $store->name }}" class="w-full bg-slate-50 border-none rounded-2xl p-4 text-sm font-bold focus:ring-2 focus:ring-emerald-500 transition" required>
        </div>

        <div>
            <label class="block text-[10px] font-black uppercase text-slate-400 mb-2 ml-1">Téléphone de contact</label>
            <input type="text" name="phone" value="{{ $store->phone }}" class="w-full bg-slate-50 border-none rounded-2xl p-4 text-sm font-bold focus:ring-2 focus:ring-emerald-500 transition">
        </div>

        <div>
            <label class="block text-[10px] font-black uppercase text-slate-400 mb-2 ml-1">Localisation / Adresse</label>
            <input type="text" name="address" value="{{ $store->address }}" class="w-full bg-slate-50 border-none rounded-2xl p-4 text-sm font-bold focus:ring-2 focus:ring-emerald-500 transition">
        </div>

        <div class="pt-4 flex gap-3">
            <a href="{{ route('stores.index') }}" class="flex-1 py-4 bg-slate-100 text-slate-500 text-center font-black rounded-2xl uppercase tracking-widest hover:bg-slate-200 transition-all">
                Annuler
            </a>
            
            <button type="submit" class="flex-[2] py-4 bg-emerald-500 text-white font-black rounded-2xl uppercase tracking-widest shadow-lg shadow-emerald-100 hover:bg-emerald-600 transition-all">
                Mettre à jour
            </button>
        </div>
    </form>
</div>
@endsection