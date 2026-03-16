<x-guest-layout>
    <div class="mb-8 text-center">
        <div class="inline-flex items-center justify-center w-16 h-16 bg-emerald-500 rounded-2xl shadow-lg shadow-emerald-500/30 mb-4 rotate-3">
            <i class="fas fa-leaf text-white text-2xl"></i>
        </div>
        <h2 class="text-2xl font-black text-slate-900 uppercase tracking-tighter italic">
            Connexion <span class="text-emerald-500 underline decoration-2 underline-offset-4">Green</span> Market
        </h2>
        <p class="text-xs font-bold text-slate-400 uppercase tracking-[0.2em] mt-2">Accès sécurisé Administrateur</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-6">
        @csrf

        <div>
            <label for="email" class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1 italic">Adresse Email</label>
            <div class="relative group">
                <input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" 
                    class="w-full bg-slate-50 border-2 border-slate-100 rounded-2xl p-4 pl-12 text-sm font-bold text-slate-700 outline-none focus:border-emerald-500 focus:ring-0 transition-all">
                <i class="fas fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-emerald-500 transition-colors"></i>
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-[10px] font-bold uppercase" />
        </div>

        <div class="mt-4">
            <label for="password" class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1 italic">Mot de passe</label>
            <div class="relative group">
                <input id="password" type="password" name="password" required autocomplete="current-password"
                    class="w-full bg-slate-50 border-2 border-slate-100 rounded-2xl p-4 pl-12 text-sm font-bold text-slate-700 outline-none focus:border-emerald-500 focus:ring-0 transition-all">
                <i class="fas fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-emerald-500 transition-colors"></i>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-[10px] font-bold uppercase" />
        </div>

        <div class="flex items-center justify-between mt-4 px-1">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" class="rounded border-slate-300 text-emerald-600 shadow-sm focus:ring-emerald-500" name="remember">
                <span class="ms-2 text-[10px] font-black text-slate-500 uppercase">Se souvenir de moi</span>
            </label>
            
            @if (Route::has('password.request'))
                <a class="text-[10px] font-black text-emerald-600 uppercase hover:underline" href="{{ route('password.request') }}">
                    Oublié ?
                </a>
            @endif
        </div>

        <div class="pt-2">
            <button type="submit" class="w-full bg-slate-900 hover:bg-emerald-600 text-white font-black uppercase tracking-[0.2em] p-5 rounded-2xl shadow-xl transition-all flex items-center justify-center group">
                <span>Entrer dans le Bastion</span>
                <i class="fas fa-arrow-right ml-3 group-hover:translate-x-2 transition-transform"></i>
            </button>
        </div>
    </form>
</x-guest-layout>