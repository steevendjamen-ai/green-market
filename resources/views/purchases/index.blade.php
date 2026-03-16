@extends('layouts.admin')

@section('title', 'Journal des Achats')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="p-6 border-b border-gray-50 flex justify-between items-center bg-slate-50/50">
        <div>
            <h3 class="font-black text-slate-800 uppercase italic text-sm">Historique des Approvisionnements</h3>
        </div>
        <a href="{{ route('purchases.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg font-bold text-xs uppercase tracking-widest hover:bg-blue-700 transition">
            <i class="fas fa-cart-plus mr-1"></i> Nouvel Achat
        </a>
    </div>

    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-slate-100 text-[10px] uppercase font-black text-slate-400 tracking-widest">
                <th class="p-4 border-b">Date</th>
                <th class="p-4 border-b">Produit</th>
                <th class="p-4 border-b">Fournisseur</th>
                <th class="p-4 border-b">Quantité</th>
                <th class="p-4 border-b">Total</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @foreach($purchases as $pur)
            <tr class="text-sm">
                <td class="p-4">{{ $pur->purchase_date }}</td>
                <td class="p-4 font-bold text-slate-700">{{ $pur->product->name }}</td>
                <td class="p-4 italic text-slate-500">{{ $pur->supplier->name }}</td>
                <td class="p-4 font-black text-blue-600">+ {{ $pur->quantity }}</td>
                <td class="p-4 font-bold">{{ number_format($pur->total_amount, 0, ',', ' ') }} CFA</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection