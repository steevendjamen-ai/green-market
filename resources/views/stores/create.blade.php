@extends('layouts.admin')

@section('title', 'Nouveau Bastion')

@section('content')
<div class="max-w-xl mx-auto bg-white rounded-xl shadow-sm overflow-hidden border border-gray-100">
    <div class="bg-slate-900 p-4 text-white font-bold uppercase text-xs tracking-[0.2em] text-center">
        Configuration d'un site de stockage
    </div>
    
    <form action="{{ route('stores.store') }}" method="POST" class="p-8 space-y-5">
        @csrf

        <div>
            <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Nom de la boutique</label>
            <input type="text" name="name" required class="w-full border-gray-200 rounded-lg focus:ring-emerald-500" placeholder="ex: Dépôt Akwa">
        </div>

        <div>
            <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Téléphone</label>
            <input type="text" name="phone" class="w-full border-gray-200 rounded-lg focus:ring-emerald-500" placeholder="ex: +237 6xx xxx xxx">
        </div>

        <div>
            <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Localisation / Adresse</label>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                    <i class="fas fa-map-marker-alt"></i>
                </span>
                <input type="text" name="address" class="w-full pl-10 border-gray-200 rounded-lg focus:ring-emerald-500" placeholder="ex: Douala, Face Marché">
            </div>
        </div>

        <div class="pt-4">
            <button type="submit" class="w-full bg-slate-900 hover:bg-slate-800 text-white py-3 rounded-lg font-black uppercase tracking-widest transition shadow-lg">
                CRÉER LA BOUTIQUE
            </button>
        </div>
    </form>
</div>
@endsection