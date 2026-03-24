@extends('layouts.admin')

@section('title', 'Journal des Transactions Mobile Money')

@section('content')
<div class="space-y-6">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-800">
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Total Encaissé</p>
            <h3 class="text-2xl font-black text-emerald-500">{{ number_format($payments->where('status', 'SUCCESSFUL')->sum('amount'), 0, ',', ' ') }} <span class="text-xs">XAF</span></h3>
        </div>
        <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-800">
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Transactions Réussies</p>
            <h3 class="text-2xl font-black text-slate-700 dark:text-white">{{ $payments->where('status', 'SUCCESSFUL')->count() }}</h3>
        </div>
        <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-800">
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">En attente / Échecs</p>
            <h3 class="text-2xl font-black text-orange-500">{{ $payments->where('status', '!=', 'SUCCESSFUL')->count() }}</h3>
        </div>
    </div>

    <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-800 overflow-hidden">
        <div class="p-6 border-b border-gray-50 dark:border-slate-800 flex justify-between items-center">
            <h4 class="text-xs font-black uppercase text-slate-400 tracking-tighter">Flux monétaires récents</h4>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50/50 dark:bg-slate-800/30">
                    <tr>
                        <th class="p-4 text-[10px] font-black uppercase text-slate-400">Réf. Commande</th>
                        <th class="p-4 text-[10px] font-black uppercase text-slate-400">Téléphone</th>
                        <th class="p-4 text-[10px] font-black uppercase text-slate-400">Montant</th>
                        <th class="p-4 text-[10px] font-black uppercase text-slate-400">Statut</th>
                        <th class="p-4 text-[10px] font-black uppercase text-slate-400">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 dark:divide-slate-800">
                    @forelse($payments as $payment)
                    <tr class="hover:bg-gray-50/50 dark:hover:bg-slate-800/20 transition">
                        <td class="p-4">
                            <span class="text-xs font-bold text-emerald-500">#{{ $payment->order_reference }}</span>
                        </td>
                        <td class="p-4 text-sm font-medium dark:text-slate-300">
                            {{ $payment->phone_number }}
                        </td>
                        <td class="p-4 text-sm font-black dark:text-white">
                            {{ number_format($payment->amount, 0, ',', ' ') }} <span class="text-[10px] text-slate-400 font-normal">XAF</span>
                        </td>
                        <td class="p-4">
                            @if($payment->status == 'SUCCESSFUL')
                                <span class="px-2 py-1 rounded-md bg-emerald-100 text-emerald-600 text-[10px] font-black uppercase">Succès</span>
                            @elseif($payment->status == 'PENDING')
                                <span class="px-2 py-1 rounded-md bg-orange-100 text-orange-600 text-[10px] font-black uppercase">Attente</span>
                            @else
                                <span class="px-2 py-1 rounded-md bg-rose-100 text-rose-600 text-[10px] font-black uppercase">Échec</span>
                            @endif
                        </td>
                        <td class="p-4 flex gap-2">
                            <form action="{{ route('payments.check', $payment->id) }}" method="POST">
                                @csrf
                                <button title="Sync" class="p-2 bg-emerald-500/10 text-emerald-500 rounded-lg">
                                    <i class="fas fa-sync-alt fa-sm"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="p-12 text-center text-slate-400 text-xs font-bold uppercase">Aucune transaction</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4">
            {{ $payments->links() }}
        </div>
    </div>
</div>
@endsection