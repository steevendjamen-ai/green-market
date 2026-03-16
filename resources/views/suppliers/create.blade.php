@extends('layouts.admin')

@section('title', 'Nouveau Partenaire')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-4">
        <a href="{{ route('suppliers.index') }}" class="text-slate-500 hover:text-slate-800 text-xs font-black uppercase tracking-widest flex items-center gap-2">
            <i class="fas fa-arrow-left"></i> Retour au répertoire
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-md overflow-hidden border border-gray-100">
        <div class="bg-emerald-600 p-4 text-white font-bold uppercase text-[10px] tracking-[0.2em] text-center">
            Enregistrer un Fournisseur
        </div>
        
        <form action="{{ route('suppliers.store') }}" method="POST" class="p-8 space-y-5">
            @csrf

            <div class="space-y-1">
                <label class="text-[10px] font-black text-gray-400 uppercase">Nom de l'entreprise / Fournisseur</label>
                <input type="text" name="name" required class="w-full border-gray-200 rounded-lg focus:ring-emerald-500 shadow-sm" placeholder="ex: Africa Distributions">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-1">
                    <label class="text-[10px] font-black text-gray-400 uppercase">Contact (Nom du commercial)</label>
                    <input type="text" name="contact_person" class="w-full border-gray-200 rounded-lg focus:ring-emerald-500 shadow-sm" placeholder="ex: M. Tamo">
                </div>
                <div class="space-y-1">
                    <label class="text-[10px] font-black text-gray-400 uppercase">Téléphone</label>
                    <input type="text" name="phone" class="w-full border-gray-200 rounded-lg focus:ring-emerald-500 shadow-sm" placeholder="ex: 6xx xxx xxx">
                </div>
            </div>

            <div class="space-y-1">
                <label class="text-[10px] font-black text-gray-400 uppercase">Adresse Email</label>
                <input type="email" name="email" class="w-full border-gray-200 rounded-lg focus:ring-emerald-500 shadow-sm" placeholder="contact@fournisseur.com">
            </div>

            <div class="pt-4">
                <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white py-3 rounded-lg font-black uppercase tracking-widest transition shadow-lg">
                    AJOUTER AU RÉPERTOIRE
                </button>
            </div>
        </form>
    </div>
</div>
@endsection