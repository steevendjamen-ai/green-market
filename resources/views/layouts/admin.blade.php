<!DOCTYPE html>
<html lang="fr" class="transition-colors duration-300">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Green Market - @yield('title')</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        dark: {
                            bg: '#020617',
                            card: '#0f172a'
                        }
                    }
                }
            }
        }

        // Détection immédiate du thème pour éviter le flash blanc
        if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
    
    <style>
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-thumb { background: #10b981; border-radius: 10px; }
        .active-link { background-color: #1e293b; border-left: 4px solid #10b981; color: white !important; }
        .active-link i { color: #10b981 !important; }
        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in-down { animation: fadeInDown 0.3s ease-out; }
    </style>
</head>
{{-- AJOUT : bg-gray-100 --}}
<body class="bg-gray-100 font-sans antialiased transition-colors duration-300">

    <div class="flex h-screen overflow-hidden">
        
        {{-- SIDEBAR --}}
        <aside class="w-64 bg-slate-900 text-white flex-shrink-0 shadow-xl flex flex-col z-20 border-r border-slate-800">
            <div class="p-6">
                <h1 class="text-xl font-black tracking-tighter text-emerald-500 italic uppercase">
                    <i class="fas fa-leaf mr-2"></i>GREEN MARKET
                </h1>
            </div>

            <nav class="flex-1 px-4 space-y-1 overflow-y-auto">
                <p class="px-3 text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2">Principal</p>
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-slate-800 transition group {{ request()->routeIs('dashboard') ? 'active-link' : '' }}">
                    <i class="fas fa-th-large text-slate-400 group-hover:text-emerald-400"></i>
                    <span class="text-sm font-medium">Tableau de bord</span>
                </a>

                <a href="{{ route('analytics.index') }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-slate-800 transition group {{ request()->routeIs('analytics.*') ? 'active-link' : '' }}">
                    <i class="fas fa-chart-pie text-slate-400 group-hover:text-emerald-400"></i>
                    <span class="text-sm font-medium">Analyses Ventes</span>
                </a>

                <p class="px-3 pt-4 text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2">Intelligence</p>
                <a href="{{ route('products.forecast') }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-slate-800 transition group {{ request()->routeIs('products.forecast') ? 'active-link' : '' }}">
                    <i class="fas fa-brain text-slate-400 group-hover:text-emerald-400"></i>
                    <span class="text-sm font-medium">IA & Prévisions</span>
                </a>

                <p class="px-3 pt-4 text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2">Logistique & Flux</p>
                
                <a href="{{ route('deliveries.index') }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-slate-800 transition group {{ request()->routeIs('deliveries.*') ? 'active-link' : '' }}">
                    <i class="fas fa-shipping-fast text-slate-400 group-hover:text-emerald-400"></i>
                    <span class="text-sm font-medium">Suivi Livraisons</span>
                </a>

                <a href="{{ route('stores.index') }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-slate-800 transition group {{ request()->routeIs('stores.*') ? 'active-link' : '' }}">
                    <i class="fas fa-store text-slate-400 group-hover:text-emerald-400"></i>
                    <span class="text-sm font-medium">Gestion Bastions</span>
                </a>

                <a href="{{ route('products.index') }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-slate-800 transition group {{ request()->routeIs('products.index') ? 'active-link' : '' }}">
                    <i class="fas fa-box text-slate-400 group-hover:text-emerald-400"></i>
                    <span class="text-sm font-medium">Catalogue Produits</span>
                </a>

                <a href="{{ route('products.low_stock') }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-slate-800 transition group {{ request()->routeIs('products.low_stock') ? 'active-link' : '' }}">
                    <i class="fas fa-exclamation-triangle text-slate-400 group-hover:text-orange-400"></i>
                    <span class="text-sm font-medium">Stock Bas</span>
                </a>

                <p class="px-3 pt-4 text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2">Mouvements & SAV</p>
                
                <a href="{{ route('purchases.index') }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-slate-800 transition group {{ request()->routeIs('purchases.*') ? 'active-link' : '' }}">
                    <i class="fas fa-truck-loading text-slate-400 group-hover:text-blue-400"></i>
                    <span class="text-sm font-medium">Gestion d'Achats</span>
                </a>

                <a href="{{ route('sales.index') }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-slate-800 transition group {{ request()->routeIs('sales.index') ? 'active-link' : '' }}">
                    <i class="fas fa-file-invoice-dollar text-slate-400 group-hover:text-emerald-400"></i>
                    <span class="text-sm font-medium">Journal Ventes</span>
                </a>

                <a href="{{ route('sales.returns.index') }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-slate-800 transition group {{ request()->routeIs('sales.returns.') || request()->routeIs('returns.') ? 'active-link' : '' }}">
                    <i class="fas fa-undo text-slate-400 group-hover:text-rose-400"></i>
                    <span class="text-sm font-medium">Retours & SAV</span>
                </a>

                <p class="px-3 pt-4 text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2">Marketing & CRM</p>
                
                <a href="{{ route('promotions.index') }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-slate-800 transition group {{ request()->routeIs('promotions.*') ? 'active-link' : '' }}">
                    <i class="fas fa-ticket-alt text-slate-400 group-hover:text-orange-400"></i>
                    <span class="text-sm font-medium">Promotions</span>
                </a>

                <a href="{{ route('customers.index') }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-slate-800 transition group {{ request()->routeIs('customers.*') ? 'active-link' : '' }}">
                    <i class="fas fa-users-cog text-slate-400 group-hover:text-emerald-400"></i>
                    <span class="text-sm font-medium">Gestion Clients</span>
                </a>

                <a href="{{ route('employees.index') }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-slate-800 transition group {{ request()->routeIs('employees.*') ? 'active-link' : '' }}">
                    <i class="fas fa-user-shield text-slate-400 group-hover:text-emerald-400"></i>
                    <span class="text-sm font-medium">Gestion Équipe</span>
                </a>
            </nav>

            <div class="p-4 bg-slate-950 border-t border-slate-800">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-emerald-500 flex items-center justify-center text-xs font-bold text-white shadow-lg">ST</div>
                        <div>
                            <p class="text-xs font-bold">Steeve</p>
                            <p class="text-[10px] text-slate-500 italic">Administrateur</p>
                        </div>
                    </div>
                </div>
            </div>
        </aside>

        {{-- MAIN CONTENT AREA --}}
        <div class="flex-1 flex flex-col overflow-hidden">
            
            {{-- MODIF : bg-white --}}
            <header class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-8 shadow-sm transition-colors duration-300">
                <h2 class="text-sm font-black text-slate-400 uppercase tracking-widest">
                    <i class="fas fa-chevron-right mr-2 text-emerald-500"></i> @yield('title')
                </h2>
                
                <div class="flex items-center gap-6">
                    {{-- BOUTON DARK MODE CORRIGÉ --}}
                    <button onclick="toggleDarkMode()" class="relative p-2.5 rounded-xl bg-slate-50 text-slate-400 hover:scale-110 transition-all border border-slate-100 shadow-sm">
                        <i class="fas fa-moon"></i>
                        <i class="fas fa-sun hidden text-yellow-400"></i>
                    </button>

                    <span class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] bg-slate-50 px-4 py-2 rounded-full border border-slate-100">
                        <i class="far fa-calendar-alt mr-2 text-emerald-500"></i> {{ now()->translatedFormat('d M Y') }}
                    </span>
                </div>
            </header>

            {{-- MODIF : bg-gray-50 --}}
            <main class="flex-1 overflow-y-auto p-8 bg-gray-50 transition-colors duration-300">
                {{-- MESSAGE DE SUCCÈS --}}
                @if(session('success'))
                    <div class="mb-6 flex items-center justify-between bg-emerald-50 border-l-4 border-emerald-500 p-4 shadow-sm rounded-r-xl animate-fade-in-down text-emerald-800">
                        <div class="flex items-center gap-3">
                            <i class="fas fa-check-circle text-lg"></i>
                            <span class="text-xs font-black uppercase tracking-tight">{{ session('success') }}</span>
                        </div>
                    </div>
                @endif

                {{-- GESTION DES ERREURS --}}
                @if($errors->any())
                    <div class="mb-6 bg-rose-50 border-l-4 border-rose-500 p-4 shadow-sm rounded-r-xl animate-fade-in-down text-rose-800">
                        <div class="flex items-center gap-3 mb-2">
                            <i class="fas fa-exclamation-circle text-lg"></i>
                            <span class="text-xs font-black uppercase">Erreur de saisie</span>
                        </div>
                        <ul class="list-disc list-inside text-[10px] font-bold uppercase">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                @yield('content')
            </main>
        </div>
    </div>

    <script>
        function toggleDarkMode() {
            const html = document.documentElement;
            if (html.classList.contains('dark')) {
                html.classList.remove('dark');
                localStorage.setItem('theme', 'light');
            } else {
                html.classList.add('dark');
                localStorage.setItem('theme', 'dark');
            }
        }
    </script>
</body>
</html>