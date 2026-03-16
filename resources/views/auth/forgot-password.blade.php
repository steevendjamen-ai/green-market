@extends('layouts.guest')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-slate-50 p-6">
    <div class="max-w-[400px] w-full">
        <div class="bg-white rounded-[2.5rem] shadow-2xl p-10 border border-white text-center">
            <div class="w-16 h-16 bg-slate-100 rounded-2xl flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-key text-slate-400 text-xl"></i>
            </div>
            
            <h2 class="text-2xl font-black text-slate-900 uppercase tracking-tighter mb-4">Accès <span class="text-emerald-500">Perdu</span> ?</h2>
            <p class="text-xs text-slate-400 font-medium leading-relaxed mb-8">
                Pas de panique. Indiquez votre email et nous vous enverrons un lien de récupération sécurisé.
            </p>

            <form method="POST" action="{{ route('password.email') }}">
                @csrf
                <div class="mb-6">
                    <input type="email" name="email" required autofocus placeholder="votre@email.com"
                           class="w-full bg-slate-50 border-none rounded-2xl py-4 px-6 text-sm font-bold text-slate-700 focus:ring-2 focus:ring-emerald-500 outline-none text-center">
                </div>

                <button type="submit" class="w-full bg-emerald-500 hover:bg-emerald-600 text-white font-black uppercase text-[10px] tracking-[0.2em] py-5 rounded-2xl shadow-lg shadow-emerald-100 transition-all">
                    Envoyer le lien de reset
                </button>
            </form>
            
            <a href="{{ route('login') }}" class="inline-block mt-8 text-[10px] font-black text-slate-300 uppercase hover:text-slate-500 transition-colors">
                <i class="fas fa-arrow-left mr-2"></i> Retour au login
            </a>
        </div>
    </div>
</div>
@endsection