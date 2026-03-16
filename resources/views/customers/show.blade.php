@extends('layouts.admin')

@section('title', 'Profil Client - ' . $customer->name)

@section('content')
<div class="min-h-screen bg-[#F8FAFC]">
    <div class="max-w-7xl mx-auto">
        
        <div class="mb-8 flex items-center justify-between">
            <a href="{{ route('customers.index') }}" class="text-slate-400 hover:text-slate-900 transition-colors flex items-center gap-2 text-[10px] font-black uppercase tracking-widest">
                <i class="fas fa-arrow-left"></i> Retour à la liste
            </a>
            <div class="flex gap-3">
                <a href="{{ route('customers.edit', $customer->id) }}" class="bg-white border border-slate-200 text-slate-600 px-6 py-3 rounded-xl font-black text-[10px] uppercase tracking-widest hover:bg-slate-50 transition-all">
                    Modifier le profil
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="space-y-8">
                <div class="bg-slate-900 rounded-[3rem] p-8 text-white shadow-2xl relative overflow-hidden">
                    <div class="relative z-10">
                        <div class="w-20 h-20 bg-emerald-500 rounded-3xl flex items-center justify-center text-2xl font-black mb-6 shadow-lg rotate-3">
                            {{ substr($customer->name, 0, 2) }}
                        </div>
                        <h3 class="text-2xl font-black uppercase italic tracking-tighter leading-none">{{ $customer->name }}</h3>
                        <p class="text-emerald-400 text-[10px] font-black uppercase tracking-[0.3em] mt-2">Membre depuis {{ $customer->created_at->format('M Y') }}</p>
                        
                        <div class="mt-8 pt-8 border-t border-white/10 space-y-4">
                            <div class="flex items-center gap-3">
                                <i class="fas fa-phone text-emerald-500 w-5"></i>
                                <span class="text-sm font-bold">{{ $customer->phone }}</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <i class="fas fa-envelope text-emerald-500 w-5"></i>
                                <span class="text-sm font-bold">{{ $customer->email ?? 'Non renseigné' }}</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <i class="fas fa-map-marker-alt text-emerald-500 w-5"></i>
                                <span class="text-sm font-bold">{{ $customer->address ?? 'Sans adresse' }}</span>
                            </div>
                        </div>
                    </div>
                    <i class="fas fa-id-card absolute -right-10 -bottom-10 text-white/5 text-[12rem] -rotate-12"></i>
                </div>

                <div class="bg-white rounded-[3rem] p-8 border border-slate-100 shadow-xl">
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-6">Compteur de Fidélité</p>
                    <div class="flex items-end gap-2">
                        <span class="text-5xl font-black text-slate-900 leading-none">{{ $customer->loyalty_points }}</span>
                        <span class="text-emerald-500 font-black uppercase text-xs mb-1">Points Green</span>
                    </div>
                    
                    <div class="mt-8 space-y-4">
                        <div class="w-full bg-slate-100 h-3 rounded-full overflow-hidden">
                            <div class="bg-emerald-500 h-full rounded-full" style="width: {{ min(($customer->loyalty_points / 1000) * 100, 100) }}%"></div>
                        </div>
                        <p class="text-[9px] font-bold text-slate-400 uppercase text-center tracking-widest">
                            {{ 1000 - $customer->loyalty_points }} points avant le prochain bonus
                        </p>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-2 space-y-8">
                <div class="bg-white rounded-[3rem] shadow-xl border border-slate-100 overflow-hidden">
                    <div class="p-8 border-b border-slate-50 flex justify-between items-center">
                        <h3 class="text-lg font-black text-slate-900 uppercase italic">Historique des <span class="text-emerald-500">Transactions</span></h3>
                        <span class="bg-slate-100 px-4 py-1 rounded-full text-[10px] font-black text-slate-500 uppercase">{{ $customer->sales->count() }} Achats</span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="p-6 text-[9px] font-black uppercase text-slate-400">Date</th>
                                    <th class="p-6 text-[9px] font-black uppercase text-slate-400">Produit</th>
                                    <th class="p-6 text-[9px] font-black uppercase text-slate-400 text-center">Quantité</th>
                                    <th class="p-6 text-[9px] font-black uppercase text-slate-400 text-right">Montant</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @forelse($customer->sales->sortByDesc('created_at') as $sale)
                                    <tr class="hover:bg-slate-50 transition-colors">
                                        <td class="p-6">
                                            <span class="text-xs font-black text-slate-900">{{ $sale->sale_date }}</span>
                                        </td>
                                        <td class="p-6">
                                            <div class="flex items-center gap-3">
                                                <div class="w-8 h-8 bg-emerald-50 text-emerald-600 rounded-lg flex items-center justify-center">
                                                    <i class="fas fa-shopping-basket text-xs"></i>
                                                </div>
                                                <span class="text-xs font-bold text-slate-700 uppercase">{{ $sale->product->name }}</span>
                                            </div>
                                        </td>
                                        <td class="p-6 text-center">
                                            <span class="text-xs font-black text-slate-600">{{ $sale->quantity }}</span>
                                        </td>
                                        <td class="p-6 text-right">
                                            <span class="text-sm font-black text-slate-900">{{ number_format($sale->total_price, 0, ',', ' ') }} F</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="p-20 text-center">
                                            <p class="text-slate-400 font-bold uppercase text-[10px] tracking-widest">Aucune transaction enregistrée pour ce client</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="bg-white rounded-[3rem] p-8 border border-slate-100 shadow-xl">
                    <h3 class="text-sm font-black text-slate-900 uppercase tracking-widest mb-6">Notes & Préférences</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="bg-orange-50 p-6 rounded-2xl border border-orange-100">
                            <p class="text-[9px] font-black text-orange-600 uppercase mb-2">Préférences</p>
                            <p class="text-sm font-bold text-slate-700">{{ $customer->preference ?? 'Aucune préférence enregistrée' }}</p>
                        </div>
                        <div class="bg-slate-50 p-6 rounded-2xl border border-slate-100">
                            <p class="text-[9px] font-black text-slate-400 uppercase mb-2">Notes Internes</p>
                            <p class="text-sm font-bold text-slate-700">{{ $customer->notes ?? 'Aucune note' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection