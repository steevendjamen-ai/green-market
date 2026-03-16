@extends('layouts.admin')

@section('title', 'Gestion de l\'Équipe')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="p-6 border-b border-gray-50 flex justify-between items-center bg-slate-50/50">
        <div>
            <h3 class="font-black text-slate-800 uppercase italic text-sm">Répertoire des Agents</h3>
            <p class="text-xs text-slate-500">Liste des employés par bastion</p>
        </div>
        <a href="{{ route('employees.create') }}" class="bg-slate-900 text-white px-4 py-2 rounded-lg font-bold text-xs uppercase tracking-widest hover:bg-slate-800 transition">
            <i class="fas fa-plus mr-1"></i> Recruter un agent
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-100 text-[10px] uppercase font-black text-slate-400 tracking-[0.15em]">
                    <th class="p-4 border-b">Nom de l'Agent</th>
                    <th class="p-4 border-b">Rôle</th>
                    <th class="p-4 border-b">Bastion</th>
                    <th class="p-4 border-b text-center">Actions</th> {{-- Nouvelle colonne --}}
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($employees as $emp)
                <tr class="hover:bg-emerald-50/30 transition">
                    <td class="p-4">
                        <div class="font-bold text-slate-700">{{ $emp->first_name }} {{ $emp->last_name }}</div>
                        <div class="text-[10px] text-slate-400 italic">{{ $emp->email ?? 'Pas d\'email' }}</div>
                    </td>
                    <td class="p-4">
                        <span class="px-2 py-1 bg-blue-100 text-blue-700 rounded text-[10px] font-black uppercase">
                            {{ $emp->role }}
                        </span>
                    </td>
                    <td class="p-4 text-sm font-medium text-slate-600">
                        {{ $emp->store->name }}
                    </td>
                    
                    {{-- ZONE DES BOUTONS ACTIONS --}}
                    <td class="p-4">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('employees.edit', $emp->id) }}" class="p-2 bg-amber-50 text-amber-600 rounded-lg hover:bg-amber-100 transition shadow-sm" title="Modifier">
                                <i class="fas fa-edit"></i>
                            </a>

                            <form action="{{ route('employees.destroy', $emp->id) }}" method="POST" onsubmit="return confirm('Voulez-vous vraiment retirer cet agent de l\'effectif ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition shadow-sm" title="Supprimer">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="p-8 text-center text-slate-400 italic">Aucun agent enregistré pour le moment.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection