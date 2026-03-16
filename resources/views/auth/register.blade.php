@extends('layouts.guest')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-slate-50 p-6">
    <div class="max-w-[500px] w-full">
        
        <div class="text-center mb-8">
            <div class="inline-flex w-16 h-16 bg-emerald-500 rounded-2xl items-center justify-center shadow-xl shadow-emerald-100 rotate-3 mb-4">
                <i class="fas fa-user-plus text-white text-2xl"></i>
            </div>
            <h1 class="text-3xl font-black text-slate-900 tracking-tighter uppercase italic">Créer un <span class="text-emerald-500">Compte</span></h1>
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.3em] mt-2">Rejoignez l'écosystème Green Market</p>
        </div>

        <div class="bg-white rounded-[2.5rem] shadow-2xl shadow-slate-200/50 p-10 border border-white">
            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf

                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase mb-2 ml-2">Nom Complet</label>
                    <div class="relative group">
                        <i class="fas fa-id-badge absolute left-5 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-emerald-500"></i>
                        <input type="text" name="name" required autofocus class="w-full bg-slate-50 border-none rounded-2xl py-4 pl-14 text-sm font-bold text-slate-700 focus:ring-2 focus:ring-emerald-500 outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase mb-2 ml-2">Email Professionnel</label>
                    <div class="relative group">
                        <i class="fas fa-envelope absolute left-5 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-emerald-500"></i>
                        <input type="email" name="email" required class="w-full bg-slate-50 border-none rounded-2xl py-4 pl-14 text-sm font-bold text-slate-700 focus:ring-2 focus:ring-emerald-500 outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase mb-2 ml-2">Mot de passe</label>
                        <input type="password" name="password" required class="w-full bg-slate-50 border-none rounded-2xl py-4 px-6 text-sm font-bold text-slate-700 focus:ring-2 focus:ring-emerald-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase mb-2 ml-2">Confirmation</label>
                        <input type="password" name="password_confirmation" required class="w-full bg-slate-50 border-none rounded-2xl py-4 px-6 text-sm font-bold text-slate-700 focus:ring-2 focus:ring-emerald-500 outline-none">
                    </div>
                </div>

                <button type="submit" class="w-full bg-slate-900 hover:bg-emerald-600 text-white font-black uppercase text-[11px] tracking-[0.2em] py-5 rounded-2xl shadow-xl transition-all mt-4">
                    Finaliser l'Inscription
                </button>

                <div class="text-center pt-4">
                    <p class="text-[10px] font-bold text-slate-400 uppercase">Déjà membre ? 
                        <a href="{{ route('login') }}" class="text-emerald-500 hover:underline">Se connecter</a>
                    </p>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection