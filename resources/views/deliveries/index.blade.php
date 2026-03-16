@extends('layouts.admin')

@section('title', 'Gestion Logistique')

@section('content')

{{-- 🚚 RÉSUMÉ LOGISTIQUE --}}
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8 animate-fade-in-down">
    <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-100">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-amber-100 rounded-2xl flex items-center justify-center text-amber-600">
                <i class="fas fa-clock"></i>
            </div>
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">En attente</p>
                <h4 class="text-xl font-black">{{ $deliveries->where('status', 'pending')->count() }}</h4>
            </div>
        </div>
    </div>

    <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-100">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-blue-100 rounded-2xl flex items-center justify-center text-blue-600">
                <i class="fas fa-truck-fast"></i>
            </div>
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">En transit</p>
                <h4 class="text-xl font-black">{{ $deliveries->where('status', 'shipped')->count() }}</h4>
            </div>
        </div>
    </div>

    <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-100">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-emerald-100 rounded-2xl flex items-center justify-center text-emerald-600">
                <i class="fas fa-check-double"></i>
            </div>
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Livrés</p>
                <h4 class="text-xl font-black">{{ $deliveries->where('status', 'delivered')->count() }}</h4>
            </div>
        </div>
    </div>

    <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-100">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-rose-100 rounded-2xl flex items-center justify-center text-rose-600">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Retards/Échecs</p>
                <h4 class="text-xl font-black">{{ $deliveries->where('status', 'failed')->count() }}</h4>
            </div>
        </div>
    </div>
</div>

{{-- 📦 LISTE DES LIVRAISONS --}}
<div class="bg-white rounded-[2.5rem] shadow-xl border border-slate-100 overflow-hidden transition-colors duration-300">
    <div class="p-8 border-b border-gray-50 flex justify-between items-center bg-slate-50/50">
        <div>
            <h3 class="font-black text-slate-900 uppercase italic tracking-tight text-xl">Suivi des <span class="text-emerald-500">Livraisons</span></h3>
            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">Flux logistique en temps réel</p>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="text-slate-400 text-[10px] uppercase font-black tracking-[0.2em]">
                <tr>
                    <th class="px-8 py-6">Réf. Vente</th>
                    <th class="px-6 py-6">Client & Destination</th>
                    <th class="px-6 py-6">Logistique / Livreur</th>
                    <th class="px-6 py-6">Itinéraire</th>
                    <th class="px-6 py-6">Statut</th>
                    <th class="px-8 py-6 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($deliveries as $delivery)
                <tr class="hover:bg-slate-50/30 transition-colors group">
                    <td class="px-8 py-5">
                        <span class="font-black text-slate-900 uppercase text-sm">#SAL-{{ $delivery->sale_id }}</span>
                        <p class="text-[9px] text-slate-400 font-bold">{{ $delivery->tracking_number ?? 'SANS TRACKING' }}</p>
                    </td>
                    <td class="px-6 py-5">
                        <div class="flex flex-col">
                            <span class="font-bold text-slate-700 text-xs">{{ $delivery->sale->customer->name ?? 'Client Divers' }}</span>
                            <span class="text-[10px] text-slate-400 italic"><i class="fas fa-map-marker-alt text-rose-400 mr-1"></i> {{ $delivery->delivery_address }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-5">
                        @if($delivery->driver_name)
                            <div class="flex items-center gap-2">
                                <div class="w-7 h-7 rounded-full bg-slate-100 flex items-center justify-center text-slate-400">
                                    <i class="fas fa-user-tag text-[10px]"></i>
                                </div>
                                <div class="flex flex-col">
                                    <span class="text-[11px] font-black text-slate-700 uppercase">{{ $delivery->driver_name }}</span>
                                    <span class="text-[9px] text-slate-400 font-bold">{{ $delivery->driver_phone }}</span>
                                </div>
                            </div>
                        @else
                            <span class="text-[10px] font-bold text-rose-400 uppercase italic">Non assigné</span>
                        @endif
                    </td>
                    <td class="px-6 py-5">
                        <div class="max-w-[150px]">
                            <p class="text-[10px] font-bold text-emerald-500 truncate uppercase">{{ $delivery->route_itinerary ?? '---' }}</p>
                            @if($delivery->estimated_arrival)
                                <p class="text-[9px] text-slate-400 italic">Prévu: {{ $delivery->estimated_arrival->format('d/m H:i') }}</p>
                            @endif
                        </div>
                    </td>
                    <td class="px-6 py-5">
                        @php
                            $statusClasses = [
                                'pending' => 'bg-amber-100 text-amber-600',
                                'shipped' => 'bg-blue-100 text-blue-600',
                                'delivered' => 'bg-emerald-100 text-emerald-600',
                                'failed' => 'bg-rose-100 text-rose-600',
                            ];
                        @endphp
                        <span class="px-3 py-1 rounded-lg text-[9px] font-black uppercase tracking-tighter {{ $statusClasses[$delivery->status] }}">
                            {{ $delivery->status_label }}
                        </span>
                    </td>
                    <td class="px-8 py-5 text-right space-x-2">
                        {{-- Bouton pour assigner/modifier --}}
                        <button onclick="openAssignModal({{ $delivery->id }})" class="inline-flex items-center justify-center w-9 h-9 bg-slate-900 text-white rounded-xl hover:scale-110 transition-all shadow-lg shadow-slate-200">
                            <i class="fas fa-shipping-fast text-xs"></i>
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="py-20 text-center">
                        <i class="fas fa-box-open text-slate-200 text-6xl mb-4"></i>
                        <p class="text-slate-400 font-black uppercase text-[10px]">Aucune livraison enregistrée</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="p-6 bg-slate-50/50 border-t">
        {{ $deliveries->links() }}
    </div>
</div>

{{-- 🚨 MODAL D'ASSIGNATION (Simplifié) --}}
<div id="assignModal" class="fixed inset-0 bg-slate-900/80 backdrop-blur-sm hidden z-50 flex items-center justify-center">
    <div class="bg-white w-full max-w-md p-8 rounded-[2.5rem] shadow-2xl border">
        <h4 class="text-lg font-black uppercase mb-6 italic">Assigner un <span class="text-emerald-500">Livreur</span></h4>
        <form id="assignForm" method="POST">
            @csrf @method('PUT')
            <div class="space-y-4">
                <div>
                    <label class="text-[10px] font-black text-slate-400 uppercase ml-2">Nom du chauffeur</label>
                    <input type="text" name="driver_name" required class="w-full bg-slate-50 border-none rounded-2xl p-4 text-sm font-bold mt-1">
                </div>
                <div>
                    <label class="text-[10px] font-black text-slate-400 uppercase ml-2">Itinéraire (Ex: Douala -> Yaoundé)</label>
                    <input type="text" name="route_itinerary" required class="w-full bg-slate-50 border-none rounded-2xl p-4 text-sm font-bold mt-1">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="text-[10px] font-black text-slate-400 uppercase ml-2">Arrivée prévue</label>
                        <input type="datetime-local" name="estimated_arrival" required class="w-full bg-slate-50 border-none rounded-2xl p-4 text-sm font-bold mt-1">
                    </div>
                    <div>
                        <label class="text-[10px] font-black text-slate-400 uppercase ml-2">Coût Liv.</label>
                        <input type="number" name="delivery_cost" class="w-full bg-slate-50 border-none rounded-2xl p-4 text-sm font-bold mt-1">
                    </div>
                </div>
            </div>
            <div class="flex gap-3 mt-8">
                <button type="button" onclick="closeModal()" class="flex-1 bg-slate-100 text-slate-500 font-black uppercase text-[10px] py-4 rounded-2xl">Annuler</button>
                <button type="submit" class="flex-1 bg-emerald-500 text-white font-black uppercase text-[10px] py-4 rounded-2xl shadow-lg shadow-emerald-200">Confirmer l'expédition</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openAssignModal(id) {
        const modal = document.getElementById('assignModal');
        const form = document.getElementById('assignForm');
        form.action = /logistics/deliveries/${id}/assign;
        modal.classList.remove('hidden');
    }

    function closeModal() {
        document.getElementById('assignModal').classList.add('hidden');
    }
</script>

@endsection