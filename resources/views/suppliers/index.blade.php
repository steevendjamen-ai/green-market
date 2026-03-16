@extends('layouts.admin')

@section('title', 'Nos Fournisseurs')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="p-6 border-b border-gray-50 flex justify-between items-center bg-slate-50/50">
        <div>
            <h3 class="font-black text-slate-800 uppercase italic text-sm">Répertoire Fournisseurs</h3>
            <p class="text-xs text-slate-500">Partenaires officiels de Green Market</p>
        </div>
        <a href="{{ route('suppliers.create') }}" class="bg-emerald-600 text-white px-4 py-2 rounded-lg font-bold text-xs uppercase tracking-widest hover:bg-emerald-700 transition">
            <i class="fas fa-plus mr-1"></i> Nouveau Fournisseur
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-100 text-[10px] uppercase font-black text-slate-400 tracking-[0.15em]">
                    <th class="p-4 border-b">Entreprise</th>
                    <th class="p-4 border-b">Contact / Email</th>
                    <th class="p-4 border-b">Téléphone</th>
                    <th class="p-4 border-b text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($suppliers as $supplier)
                <tr class="hover:bg-slate-50 transition">
                    <td class="p-4 font-bold text-slate-700">{{ $supplier->name }}</td>
                    <td class="p-4">
                        <div class="text-sm text-slate-600">{{ $supplier->contact_person ?? '---' }}</div>
                        <div class="text-[10px] text-slate-400">{{ $supplier->email ?? 'Pas d\'email' }}</div>
                    </td>
                    <td class="p-4 text-sm text-slate-500">{{ $supplier->phone ?? '---' }}</td>
                    <td class="p-4">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('suppliers.edit', $supplier->id) }}" class="text-amber-500 hover:text-amber-700 p-2">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('suppliers.destroy', $supplier->id) }}" method="POST" onsubmit="return confirm('Supprimer ce fournisseur ?');">
                                @csrf @method('DELETE')
                                <button class="text-red-500 hover:text-red-700 p-2"><i class="fas fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="p-8 text-center text-slate-400 italic">Aucun partenaire enregistré.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection