@extends('layouts.admin')

@section('title', 'Modifier le Fournisseur')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-4">
        <a href="{{ route('suppliers.index') }}" class="text-slate-500 hover:text-slate-800 text-xs font-black uppercase tracking-widest flex items-center gap-2 transition">
            <i class="fas fa-arrow-left"></i> Retour au répertoire
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-md overflow-hidden border border-gray-100">
        <div class="bg-amber-500 p-4 text-white font-bold uppercase text-[10px] tracking-[0.2em] text-center">
            Mise à jour du partenaire : {{ $supplier->name }}
        </div>
        
        <form action="{{ route('suppliers.update', $supplier->id) }}" method="POST" class="p-8 space-y-5">
            @csrf
            @method('PUT') {{-- Indispensable pour la mise à jour en Laravel --}}

            <div class="space-y-1">
                <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Nom de l'entreprise</label>
                <input type="text" name="name" value="{{ $supplier->name }}" required class="w-full border-gray-200 rounded-lg focus:ring-amber-500 shadow-sm">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-1">
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Contact Commercial</label>
                    <input type="text" name="contact_person" value="{{ $supplier->contact_person }}" class="w-full border-gray-200 rounded-lg focus:ring-amber-500 shadow-sm">
                </div>
                <div class="space-y-1">
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Téléphone</label>
                    <input type="text" name="phone" value="{{ $supplier->phone }}" class="w-full border-gray-200 rounded-lg focus:ring-amber-500 shadow-sm">
                </div>
            </div>

            <div class="space-y-1">
                <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Adresse Email</label>
                <input type="email" name="email" value="{{ $supplier->email }}" class="w-full border-gray-200 rounded-lg focus:ring-amber-500 shadow-sm">
            </div>

            <div class="pt-4">
                <button type="submit" class="w-full bg-amber-500 hover:bg-amber-600 text-white py-3 rounded-lg font-black uppercase tracking-widest transition shadow-lg">
                    METTRE À JOUR LE PARTENAIRE
                </button>
            </div>
        </form>
    </div>
</div>
@endsection