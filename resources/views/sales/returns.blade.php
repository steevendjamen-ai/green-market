@extends('layouts.admin')

@section('title', 'Retours & SAV')

@section('content')
<div class="p-6">
    <div class="mb-6">
        <h2 class="text-xl font-black text-slate-800 dark:text-white uppercase tracking-tighter">Gestion des Retours & SAV</h2>
        <p class="text-xs text-slate-400">Annulez une vente pour remettre les articles en stock automatiquement.</p>
    </div>

    <div class="bg-white dark:bg-slate-900 shadow-sm border border-slate-200 dark:border-slate-800 rounded-2xl overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead class="bg-slate-50 dark:bg-slate-800/50">
                <tr>
                    <th class="p-4 text-[10px] font-black uppercase text-slate-400">Date</th>
                    <th class="p-4 text-[10px] font-black uppercase text-slate-400">Client</th>
                    <th class="p-4 text-[10px] font-black uppercase text-slate-400">Produits</th>
                    <th class="p-4 text-[10px] font-black uppercase text-slate-400">Total</th>
                    <th class="p-4 text-[10px] font-black uppercase text-slate-400">Action SAV</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                @forelse($sales as $sale)
                <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/20 transition">
                    <td class="p-4 text-xs font-medium dark:text-slate-400">
                        {{ $sale->sale_date->format('d/m/Y H:i') }}
                    </td>
                    <td class="p-4 text-sm font-bold dark:text-white">
                        {{ $sale->customer->name ?? 'Client Anonyme' }}
                    </td>
                    <td class="p-4 text-xs text-slate-500">
                        @foreach($sale->details as $detail)
                            {{ $detail->quantity }}x {{ $detail->product->name }}<br>
                        @endforeach
                    </td>
                    <td class="p-4 text-sm font-black text-emerald-500">
                        {{ number_format($sale->total_price, 0, ',', ' ') }} XAF
                    </td>
                    <td class="p-4">
                        <form action="{{ route('sales.destroy', $sale->id) }}" method="POST" onsubmit="return confirm('Confirmer le retour ? Les produits seront remis en stock.')">
                            @csrf
                            @method('DELETE')
                            <button class="flex items-center gap-2 px-3 py-1.5 bg-rose-500 hover:bg-rose-600 text-white text-[10px] font-bold uppercase rounded-lg transition">
                                <i class="fas fa-undo"></i> Annuler & Retour Stock
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="p-10 text-center text-slate-400 text-xs font-bold uppercase tracking-widest">
                        Aucune vente récente à traiter.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-4">
            {{ $sales->links() }}
        </div>
    </div>
</div>
@endsection