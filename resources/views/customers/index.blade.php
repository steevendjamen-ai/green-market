@extends('layouts.admin')

@section('title', 'Gestion des Clients')

@section('content')
<div class="min-h-screen bg-[#F8FAFC]">
    <div class="max-w-7xl mx-auto">
        
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-6">
            <div>
                <h1 class="text-3xl font-black text-slate-900 uppercase italic tracking-tighter">
                    Portefeuille <span class="text-emerald-500">Clients</span>
                </h1>
                <p class="text-slate-400 text-xs font-bold uppercase tracking-[0.3em] mt-1">Base de données & Fidélisation.</p>
            </div>

            <a href="{{ route('customers.create') }}" class="bg-slate-900 text-white px-8 py-4 rounded-2xl font-black text-[10px] uppercase tracking-widest hover:bg-emerald-600 transition-all flex items-center gap-2 shadow-lg">
                <i class="fas fa-user-plus text-emerald-400"></i> Nouveau Client
            </a>
        </div>

        <div class="bg-white rounded-[2.5rem] shadow-xl border border-slate-100 overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-900 text-white">
                        <th class="p-6 text-[10px] font-black uppercase tracking-widest text-center w-20">ID</th>
                        <th class="p-6 text-[10px] font-black uppercase tracking-widest">Client</th>
                        <th class="p-6 text-[10px] font-black uppercase tracking-widest">Contact</th>
                        <th class="p-6 text-[10px] font-black uppercase tracking-widest text-center">Fidélité</th>
                        <th class="p-6 text-[10px] font-black uppercase tracking-widest text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($customers as $customer)
                        <tr class="hover:bg-slate-50 transition-colors group">
                            <td class="p-6 text-center">
                                <span class="text-xs font-black text-slate-300">#{{ $customer->id }}</span>
                            </td>
                            <td class="p-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-emerald-100 text-emerald-600 rounded-xl flex items-center justify-center font-black text-xs uppercase">
                                        {{ substr($customer->name, 0, 2) }}
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="text-sm font-black text-slate-900 uppercase">{{ $customer->name }}</span>
                                        <span class="text-[9px] font-bold text-slate-400 italic">{{ $customer->preference ?? 'Aucune préférence' }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="p-6">
                                <div class="flex flex-col">
                                    <span class="text-xs font-bold text-slate-700"><i class="fas fa-phone mr-2 text-emerald-500"></i>{{ $customer->phone }}</span>
                                    <span class="text-xs text-slate-400">{{ $customer->email ?? 'Pas d\'email' }}</span>
                                </div>
                            </td>
                            <td class="p-6 text-center">
                                <div class="inline-flex flex-col items-center">
                                    <span class="px-4 py-1 rounded-full text-[10px] font-black 
                                        {{ $customer->loyalty_points > 500 ? 'bg-orange-100 text-orange-600' : 'bg-slate-100 text-slate-600' }}">
                                        {{ $customer->loyalty_points }} PTS
                                    </span>
                                    @if($customer->loyalty_points > 500)
                                        <span class="text-[8px] font-black text-orange-400 uppercase mt-1">Client VIP</span>
                                    @endif
                                </div>
                            </td>
                            <td class="p-6 text-right">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('customers.show', $customer->id) }}" class="w-8 h-8 bg-slate-100 text-slate-400 rounded-lg flex items-center justify-center hover:bg-emerald-500 hover:text-white transition-all">
                                        <i class="fas fa-eye text-xs"></i>
                                    </a>
                                    <a href="{{ route('customers.edit', $customer->id) }}" class="w-8 h-8 bg-slate-100 text-slate-400 rounded-lg flex items-center justify-center hover:bg-blue-500 hover:text-white transition-all">
                                        <i class="fas fa-edit text-xs"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-20 text-center">
                                <div class="opacity-20 mb-4 text-slate-300">
                                    <i class="fas fa-users-slash text-6xl"></i>
                                </div>
                                <p class="text-slate-400 font-bold uppercase text-xs tracking-widest">Aucun client dans la base</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection