@extends('layouts.admin')

@section('title', 'Modifier le Profil - ' . $customer->name)

@section('content')
    <div class="min-h-screen bg-[#F8FAFC] flex items-center justify-center p-4">
        
        <div class="max-w-2xl w-full bg-white rounded-[3rem] shadow-2xl border border-slate-100 overflow-hidden">
            
            <div class="bg-slate-900 p-10 text-center relative overflow-hidden">
                <div class="relative z-10">
                    <div class="w-16 h-16 bg-blue-500 rounded-2xl flex items-center justify-center mx-auto mb-4 rotate-6 shadow-lg shadow-blue-500/30">
                        <i class="fas fa-user-edit text-white text-2xl"></i>
                    </div>
                    <h2 class="text-2xl font-black text-white uppercase italic tracking-tighter">Mise à jour <span class="text-blue-400">Client</span></h2>
                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-[0.4em] mt-2">ID Dossier : #{{ $customer->id }}</p>
                </div>
                <i class="fas fa-sync-alt absolute -right-10 -bottom-10 text-slate-800 text-[10rem] opacity-50 animate-spin-slow"></i>
            </div>

            <form action="{{ route('customers.update', $customer->id) }}" method="POST" class="p-12 space-y-8">
                @csrf 
                @method('PUT') 

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-2">Nom Complet</label>
                        <div class="relative">
                            <input type="text" name="name" value="{{ old('name', $customer->name) }}" required
                                   class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl p-4 pl-12 text-sm font-bold text-slate-700 focus:border-blue-500 focus:bg-white outline-none transition-all">
                            <i class="fas fa-user absolute left-4 top-1/2 -translate-y-1/2 text-slate-300"></i>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-2">Téléphone</label>
                        <div class="relative">
                            <input type="text" name="phone" value="{{ old('phone', $customer->phone) }}" required
                                   class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl p-4 pl-12 text-sm font-bold text-slate-700 focus:border-blue-500 focus:bg-white outline-none transition-all">
                            <i class="fas fa-phone absolute left-4 top-1/2 -translate-y-1/2 text-slate-300"></i>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-2">Email</label>
                        <div class="relative">
                            <input type="email" name="email" value="{{ old('email', $customer->email) }}"
                                   class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl p-4 pl-12 text-sm font-bold text-slate-700 focus:border-blue-500 focus:bg-white outline-none transition-all">
                            <i class="fas fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-slate-300"></i>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-2">Adresse</label>
                        <div class="relative">
                            <input type="text" name="address" value="{{ old('address', $customer->address) }}"
                                   class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl p-4 pl-12 text-sm font-bold text-slate-700 focus:border-blue-500 focus:bg-white outline-none transition-all">
                            <i class="fas fa-map-marker-alt absolute left-4 top-1/2 -translate-y-1/2 text-slate-300"></i>
                        </div>
                    </div>

                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-2">Préférences</label>
                    <textarea name="preference" rows="2" class="w-full bg-slate-50 border-2 border-slate-50 rounded-3xl p-5 text-sm font-bold text-slate-700 focus:border-blue-500 focus:bg-white outline-none transition-all">{{ old('preference', $customer->preference) }}</textarea>
                </div>

                <div class="pt-6 flex flex-col md:flex-row gap-4">
                    <button type="submit" class="flex-1 bg-slate-900 hover:bg-blue-600 text-white font-black uppercase tracking-widest p-6 rounded-2xl shadow-xl transition-all flex items-center justify-center gap-3">
                        <i class="fas fa-save text-blue-400"></i>
                        Enregistrer les modifications
                    </button>
                    
                    <a href="{{ route('customers.index') }}" class="flex-1 bg-slate-100 hover:bg-slate-200 text-slate-500 font-black uppercase tracking-widest p-6 rounded-2xl text-center transition-all">
                        Abandonner
                    </a>
                </div>
            </form>
        </div>
    </div>

    <style>
        @keyframes spin-slow {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        .animate-spin-slow { animation: spin-slow 10s linear infinite; }
    </style>
@endsection