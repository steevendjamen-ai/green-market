@extends('layouts.admin')

@section('title', 'Gestion des Bastions')

@section('content')
<div class="bg-white rounded-lg shadow-sm">
    <div class="p-6 border-b border-gray-100 flex justify-between items-center">
        <h3 class="font-bold text-gray-700 uppercase italic">Liste des Boutiques</h3>
        <a href="{{ route('stores.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-bold transition">
            <i class="fas fa-plus mr-2"></i> CRÉER UN BOUTIQUE
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-gray-50 text-gray-600 text-xs uppercase font-bold">
                <tr>
                    <th class="px-6 py-4">Nom du Boutique</th>
                    <th class="px-6 py-4">Contact</th>
                    <th class="px-6 py-4">Localisation</th>
                    <th class="px-6 py-4">Nombre de Produits</th>
                    <th class="px-6 py-4">Actions</th> </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($stores as $store)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 font-bold text-slate-800">{{ $store->name }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $store->phone ?? 'N/A' }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $store->address ?? 'Non spécifiée' }}</td>
                    <td class="px-6 py-4">
                        <span class="bg-emerald-100 text-emerald-700 px-3 py-1 rounded-full text-xs font-black">
                            {{ $store->products_count ?? $store->products->count() }} Articles
                        </span>
                    </td>
                    <td class="px-6 py-4 flex items-center gap-2">
                        <a href="{{ route('stores.edit', $store->id) }}" 
                           class="flex items-center justify-center w-8 h-8 rounded-lg bg-amber-50 text-amber-600 hover:bg-amber-500 hover:text-white transition-all"
                           title="Modifier">
                            <i class="fas fa-pen text-[10px]"></i>
                        </a>

                        <form action="{{ route('stores.destroy', $store->id) }}" method="POST" onsubmit="return confirm('Voulez-vous vraiment supprimer ce bastion ?')" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="flex items-center justify-center w-8 h-8 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-500 hover:text-white transition-all"
                                    title="Supprimer">
                                <i class="fas fa-trash-alt text-[10px]"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection