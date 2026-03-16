@extends('layouts.admin')

@section('title', 'Recrutement Agent')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-4">
        <a href="{{ route('employees.index') }}" class="text-slate-500 hover:text-slate-800 text-xs font-black uppercase tracking-widest flex items-center gap-2 transition">
            <i class="fas fa-arrow-left"></i> Retour à la liste
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-md overflow-hidden border border-gray-100">
        <div class="bg-slate-900 p-4 text-white font-bold uppercase text-[10px] tracking-[0.2em] text-center">
            Nouvelle Fiche d'Identification
        </div>
        
        <form action="{{ route('employees.store') }}" method="POST" class="p-8 space-y-5">
            @csrf

            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-1">
                    <label class="text-[10px] font-black text-gray-400 uppercase">Prénom</label>
                    <input type="text" name="first_name" required class="w-full border-gray-200 rounded-lg focus:ring-emerald-500 shadow-sm" placeholder="ex: Jean">
                </div>
                <div class="space-y-1">
                    <label class="text-[10px] font-black text-gray-400 uppercase">Nom</label>
                    <input type="text" name="last_name" required class="w-full border-gray-200 rounded-lg focus:ring-emerald-500 shadow-sm" placeholder="ex: Ebollo">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-1">
                    <label class="text-[10px] font-black text-gray-400 uppercase">Poste / Rôle</label>
                    <select name="role" required class="w-full border-gray-200 rounded-lg focus:ring-emerald-500">
                        <option value="Gérant">Gérant</option>
                        <option value="Magasinier">Magasinier</option>
                        <option value="Caissier">Caissier</option>
                        <option value="Livreur">Livreur</option>
                    </select>
                </div>
                <div class="space-y-1">
                    <label class="text-[10px] font-black text-gray-400 uppercase">Affectation Bastion</label>
                    <select name="store_id" required class="w-full border-gray-200 rounded-lg focus:ring-emerald-500">
                        @foreach($stores as $store)
                            <option value="{{ $store->id }}">{{ $store->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="space-y-1">
                <label class="text-[10px] font-black text-gray-400 uppercase">Téléphone</label>
                <input type="text" name="phone" class="w-full border-gray-200 rounded-lg focus:ring-emerald-500 shadow-sm" placeholder="6xx xxx xxx">
            </div>

            <div class="space-y-1">
                <label class="text-[10px] font-black text-gray-400 uppercase">Adresse Email (Optionnel)</label>
                <input type="email" name="email" class="w-full border-gray-200 rounded-lg focus:ring-emerald-500 shadow-sm" placeholder="agent@market.com">
            </div>

            <div class="pt-4">
                <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white py-3 rounded-lg font-black uppercase tracking-widest transition shadow-lg">
                    VALIDER LE RECRUTEMENT
                </button>
            </div>
        </form>
    </div>
</div>
@endsection