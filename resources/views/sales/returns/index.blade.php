@extends('layouts.admin')

@section('title', 'Gestion des Retours & SAV')

@section('content')

<div class="mb-8 flex justify-between items-center">
    <div>
        <h3 class="font-black text-slate-900 uppercase italic tracking-tight text-2xl">
            Gestion des <span class="text-rose-500">Retours</span>
        </h3>
        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">Service après-vente et remboursements</p>
    </div>
</div>

<div class="bg-white rounded-[2.5rem] shadow-xl border border-slate-100 overflow-hidden">
    <table class="w-full text-left">
        <thead class="bg-slate-50 text-[10px] uppercase font-black text-slate-400 tracking-widest">
            <tr>
                <th class="px-8 py-6">Vente #</th>
                <th class="px-6 py-6">Produit</th>
                <th class="px-6 py-6">Raison</th>
                <th class="px-6 py-6">Statut</th>
                <th class="px-8 py-6 text-right">Action</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-50">
            @foreach($returns as $return)
            <tr class="hover:bg-slate-50/50 transition-colors">
                <td class="px-8 py-5">
                    <span class="font-black uppercase text-xs">REF-{{ $return->sale_id }}</span>
                </td>
                <td class="px-6 py-5">
                    <div class="flex flex-col">
                        <span class="text-xs font-bold">{{ $return->product->name }}</span>
                        <span class="text-[10px] text-rose-500 font-black italic">Qté: {{ $return->quantity }}</span>
                    </div>
                </td>
                <td class="px-6 py-5 text-[11px] font-medium text-slate-500 italic">
                    "{{ $return->reason }}"
                </td>
                <td class="px-6 py-5">
                    <span class="px-3 py-1 rounded-full text-[9px] font-black uppercase {{ $return->status == 'approved' ? 'bg-emerald-100 text-emerald-600' : 'bg-amber-100 text-amber-600' }}">
                        {{ $return->status }}
                    </span>
                </td>
                <td class="px-8 py-5 text-right">
                    @if($return->status == 'pending')
                    <form action="{{ route('returns.approve', $return->id) }}" method="POST">
                        @csrf
                        <button class="bg-emerald-500 text-white text-[10px] font-black uppercase px-4 py-2 rounded-xl shadow-lg shadow-emerald-200">
                            Approuver & Réintégrer
                        </button>
                    </form>
                    @else
                    <i class="fas fa-check-double text-emerald-500"></i>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection