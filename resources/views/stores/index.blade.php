@extends('layouts.admin')

@section('title', 'Gestion des Bastions')

@section('content')
<div class="bg-white rounded-lg shadow-sm">
    <div class="p-6 border-b border-gray-100 flex justify-between items-center">
        <h3 class="font-bold text-gray-700 uppercase italic">Liste des Boutiques</h3>
        <a href="{{ route('stores.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-bold transition">
            <i class="fas fa-plus mr-2"></i> CRÉER UN BASTION
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-gray-50 text-gray-600 text-xs uppercase font-bold">
                <tr>
                    <th class="px-6 py-4">Nom du Bastion</th>
                    <th class="px-6 py-4">Contact</th>
                    <th class="px-6 py-4">Localisation</th>
                    <th class="px-6 py-4">Nombre de Produits</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($stores as $store)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 font-bold text-slate-800">{{ $store->name }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $store->phone ?? 'N/A' }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $store->address ?? 'Non spécifiée' }}</td>
                    <td class="px-6 py-4">
                        <span class="bg-emerald-100 text-emerald-700 px-3 py-1 rounded-full text-xs font-black">
                            {{ $store->products_count }} Articles
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection