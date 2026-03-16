@extends('layouts.admin')

@section('title', 'Modifier l\'Agent')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-4">
        <a href="{{ route('employees.index') }}" class="text-slate-500 hover:text-slate-800 text-xs font-black uppercase tracking-widest flex items-center gap-2">
            <i class="fas fa-arrow-left"></i> Retour à la liste
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-md overflow-hidden border border-gray-100">
        <div class="bg-amber-500 p-4 text-white font-bold uppercase text-[10px] tracking-[0.2em] text-center">
            Mise à jour de la fiche : {{ $employee->first_name }} {{ $employee->last_name }}
        </div>
        
        <form action="{{ route('employees.update', $employee->id) }}" method="POST" class="p-8 space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-1">
                    <label class="text-[10px] font-black text-gray-400 uppercase">Prénom</label>
                    <input type="text" name="first_name" value="{{ $employee->first_name }}" required class="w-full border-gray-200 rounded-lg focus:ring-amber-500">
                </div>
                <div class="space-y-1">
                    <label class="text-[10px] font-black text-gray-400 uppercase">Nom</label>
                    <input type="text" name="last_name" value="{{ $employee->last_name }}" required class="w-full border-gray-200 rounded-lg focus:ring-amber-500">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-1">
                    <label class="text-[10px] font-black text-gray-400 uppercase">Poste</label>
                    <select name="role" required class="w-full border-gray-200 rounded-lg">
                        <option value="Gérant" {{ $employee->role == 'Gérant' ? 'selected' : '' }}>Gérant</option>
                        <option value="Magasinier" {{ $employee->role == 'Magasinier' ? 'selected' : '' }}>Magasinier</option>
                        <option value="Caissier" {{ $employee->role == 'Caissier' ? 'selected' : '' }}>Caissier</option>
                        <option value="Livreur" {{ $employee->role == 'Livreur' ? 'selected' : '' }}>Livreur</option>
                    </select>
                </div>
                <div class="space-y-1">
                    <label class="text-[10px] font-black text-gray-400 uppercase">Affectation</label>
                    <select name="store_id" required class="w-full border-gray-200 rounded-lg">
                        @foreach($stores as $store)
                            <option value="{{ $store->id }}" {{ $employee->store_id == $store->id ? 'selected' : '' }}>
                                {{ $store->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="pt-4">
                <button type="submit" class="w-full bg-amber-500 hover:bg-amber-600 text-white py-3 rounded-lg font-black uppercase tracking-widest transition shadow-lg">
                    ENREGISTRER LES MODIFICATIONS
                </button>
            </div>
        </form>
    </div>
</div>
@endsection {{-- Assure-toi qu'il n'y a RIEN écrit après cette ligne --}}