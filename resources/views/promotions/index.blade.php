@extends('layouts.admin')

@section('title', 'Gestion des Promotions')

@section('content')
<div class="bg-white rounded-[3rem] shadow-xl border border-slate-100 overflow-hidden">
    <div class="p-10 flex justify-between items-center bg-slate-900 text-white">
        <div>
            <h2 class="text-2xl font-black uppercase italic italic tracking-tighter">Coupons & <span class="text-emerald-400">Promotions</span></h2>
            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-1">Booster de ventes Green Market</p>
        </div>
        <a href="{{ route('promotions.create') }}" class="bg-emerald-500 hover:bg-emerald-600 px-6 py-3 rounded-2xl font-black text-xs uppercase tracking-widest transition-all">
            Nouveau Coupon
        </a>
    </div>

    <div class="p-10">
        <table class="w-full text-left">
            <thead>
                <tr class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] border-b border-slate-100">
                    <th class="pb-4">Code</th>
                    <th class="pb-4">Valeur</th>
                    <th class="pb-4">Utilisation</th>
                    <th class="pb-4">Expiration</th>
                    <th class="pb-4">Statut</th>
                    <th class="pb-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @foreach($promotions as $promo)
                <tr class="group hover:bg-slate-50 transition-all">
                    <td class="py-6">
                        <span class="bg-slate-100 text-slate-700 px-3 py-1 rounded-lg font-black text-sm border border-slate-200">
                            {{ $promo->code }}
                        </span>
                    </td>
                    <td class="py-6 font-bold text-slate-700">
                        {{ number_format($promo->reward, 0) }}{{ $promo->type == 'percent' ? '%' : ' CFA' }}
                    </td>
                    <td class="py-6">
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-bold">{{ $promo->used_count }}/{{ $promo->usage_limit }}</span>
                            <div class="w-16 h-1 bg-slate-100 rounded-full overflow-hidden">
                                <div class="bg-blue-500 h-full" style="width: {{ ($promo->used_count / $promo->usage_limit) * 100 }}%"></div>
                            </div>
                        </div>
                    </td>
                    <td class="py-6 text-xs font-bold {{ $promo->expires_at < now() ? 'text-red-500' : 'text-slate-500' }}">
                        {{ \Carbon\Carbon::parse($promo->expires_at)->format('d/m/Y') }}
                    </td>
                    <td class="py-6">
                        @if($promo->isValid())
                            <span class="bg-emerald-100 text-emerald-600 px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-widest">Actif</span>
                        @else
                            <span class="bg-red-100 text-red-600 px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-widest">Inactif</span>
                        @endif
                    </td>
                    <td class="py-6 text-right">
                        <form action="{{ route('promotions.destroy', $promo->id) }}" method="POST" onsubmit="return confirm('Supprimer ce coupon ?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-slate-300 hover:text-red-500 transition-colors">
                                <i class="fas fa-trash"></i>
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