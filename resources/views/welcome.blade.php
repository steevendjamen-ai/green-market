<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Green Market | Le Centre Commercial de l'Agriculture Bio</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .glass { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(10px); }
        .bg-green-gradient { background: linear-gradient(135deg, #10b981 0%, #059669 100%); }
    </style>
</head>
<body class="bg-slate-50 font-sans antialiased text-slate-900">

    <nav class="fixed w-full z-50 glass border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <div class="bg-green-gradient p-2 rounded-lg shadow-lg">
                    <i class="fas fa-leaf text-white text-xl"></i>
                </div>
                <span class="text-2xl font-black tracking-tighter italic uppercase text-slate-900">
                    GREEN<span class="text-emerald-500">MARKET</span>
                </span>
            </div>
            
            <div class="hidden md:flex items-center gap-8 font-bold text-sm uppercase tracking-widest text-slate-600">
                <a href="#produits" class="hover:text-emerald-500 transition">Catalogue</a>
                <a href="#services" class="hover:text-emerald-500 transition">Services</a>
                <a href="#stats" class="hover:text-emerald-500 transition">Impact</a>
            </div>

            <div class="flex items-center gap-4">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="px-6 py-3 bg-slate-900 text-white rounded-2xl font-black text-xs uppercase tracking-widest shadow-xl hover:bg-emerald-500 transition-all">Mon Espace</a>
                    @else
                        <a href="{{ route('login') }}" class="hidden sm:block px-6 py-3 text-slate-600 font-black text-xs uppercase tracking-widest hover:text-emerald-500 transition">Connexion</a>
                        <a href="{{ route('register') }}" class="px-6 py-3 bg-green-gradient text-white rounded-2xl font-black text-xs uppercase tracking-widest shadow-lg shadow-emerald-500/20 hover:scale-105 transition-all">Nous Rejoindre</a>
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    <section class="relative pt-48 pb-32 px-6 overflow-hidden">
        <div class="absolute top-0 right-0 -translate-y-1/2 translate-x-1/4 w-[600px] h-[600px] bg-emerald-500/10 rounded-full blur-3xl"></div>
        
        <div class="max-w-7xl mx-auto grid lg:grid-cols-2 gap-16 items-center">
            <div class="relative z-10">
                <div class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-100 text-emerald-700 rounded-full text-[10px] font-black uppercase tracking-[0.2em] mb-8">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                    </span>
                    Ouvert 24h/7 • Gestion en temps réel
                </div>
                <h1 class="text-7xl font-black text-slate-900 tracking-tighter leading-[0.9] mb-8">
                    Le Futur du <br> <span class="text-emerald-500 underline decoration-8 decoration-emerald-200 underline-offset-8">Commerce</span> Bio.
                </h1>
                <p class="text-xl text-slate-500 mb-10 leading-relaxed max-w-lg font-medium">
                    Une plateforme intelligente pour les centres commerciaux et producteurs. Gérez vos stocks, analysez vos ventes et dominez le marché local.
                </p>
                <div class="flex flex-wrap gap-6">
                    <a href="#produits" class="px-10 py-5 bg-slate-900 text-white rounded-[2rem] font-black uppercase tracking-widest shadow-2xl hover:bg-emerald-600 transition-all flex items-center gap-3">
                        Voir les stocks <i class="fas fa-arrow-down"></i>
                    </a>
                </div>
            </div>
            
            <div class="relative">
                <div class="bg-white p-4 rounded-[3rem] shadow-2xl border border-slate-200 relative z-10">
                    <img src="https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=800&q=80" alt="Supermarché Bio" class="rounded-[2.5rem] w-full h-[500px] object-cover">
                    <div class="absolute -bottom-6 -left-6 bg-white p-6 rounded-3xl shadow-xl border border-slate-100 animate-bounce">
                        <i class="fas fa-shopping-basket text-3xl text-emerald-500"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="produits" class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex justify-between items-end mb-16">
                <div>
                    <h2 class="text-xs font-black text-emerald-500 uppercase tracking-[0.3em] mb-4 italic">En Rayon</h2>
                    <h3 class="text-4xl font-black text-slate-900 uppercase tracking-tighter leading-none">Nos derniers arrivages</h3>
                </div>
                <a href="{{ route('login') }}" class="text-sm font-black text-slate-400 uppercase hover:text-emerald-500 transition">Voir tout le catalogue <i class="fas fa-chevron-right ml-2"></i></a>
            </div>

            <div class="grid md:grid-cols-3 gap-10">
                @forelse($latestProducts as $product)
                    <div class="group bg-slate-50 rounded-[2.5rem] p-4 border border-transparent hover:border-emerald-500/20 hover:bg-white hover:shadow-2xl transition-all duration-500">
                        <div class="h-64 rounded-[2rem] bg-slate-200 mb-6 overflow-hidden relative">
                            <div class="absolute top-4 right-4 bg-white px-4 py-2 rounded-full text-[10px] font-black text-emerald-600 shadow-sm uppercase tracking-widest">
                                En Stock
                            </div>
                            <img src="https://images.unsplash.com/photo-1610348725531-843dff563e2c?auto=format&fit=crop&w=400&q=80" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                        </div>
                        <div class="px-4 pb-4">
                            <h4 class="text-xl font-black text-slate-900 mb-2 uppercase tracking-tight">{{ $product->name }}</h4>
                            <div class="flex justify-between items-center">
                                <span class="text-2xl font-black text-emerald-500">{{ number_format($product->price, 0, ',', ' ') }} FCFA</span>
                                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest italic">{{ $product->category->name ?? 'Frais' }}</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center py-20 bg-slate-50 rounded-[3rem] border-2 border-dashed border-slate-200 text-slate-400">
                        <i class="fas fa-box-open text-5xl mb-4"></i>
                        <p class="font-bold uppercase tracking-widest">Aucun produit en vitrine pour le moment</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section id="stats" class="py-24 bg-slate-900 text-white overflow-hidden relative">
        <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-4 gap-12 text-center">
            <div>
                <p class="text-5xl font-black text-emerald-400 mb-2">+150</p>
                <p class="text-[10px] font-black uppercase tracking-widest opacity-60 italic">Producteurs Actifs</p>
            </div>
            <div>
                <p class="text-5xl font-black text-emerald-400 mb-2">98%</p>
                <p class="text-[10px] font-black uppercase tracking-widest opacity-60 italic">Clients Satisfaits</p>
            </div>
            <div>
                <p class="text-5xl font-black text-emerald-400 mb-2">24h</p>
                <p class="text-[10px] font-black uppercase tracking-widest opacity-60 italic">Livraison Moyenne</p>
            </div>
            <div>
                <p class="text-5xl font-black text-emerald-400 mb-2">10k</p>
                <p class="text-[10px] font-black uppercase tracking-widest opacity-60 italic">Ventes Mensuelles</p>
            </div>
        </div>
    </section>

    <footer class="bg-white py-20 border-t border-slate-100">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <div class="flex items-center justify-center gap-2 mb-8">
                <i class="fas fa-leaf text-emerald-500 text-xl"></i>
                <span class="text-xl font-black tracking-tighter italic uppercase text-slate-900">GREEN MARKET</span>
            </div>
            <p class="text-xs font-bold text-slate-400 uppercase tracking-[0.4em] mb-10">
                L'intelligence artificielle au service de la terre
            </p>
            <div class="flex justify-center gap-6 mb-12 text-slate-400">
                <a href="#" class="hover:text-emerald-500 transition text-xl"><i class="fab fa-facebook-f"></i></a>
                <a href="#" class="hover:text-emerald-500 transition text-xl"><i class="fab fa-instagram"></i></a>
                <a href="#" class="hover:text-emerald-500 transition text-xl"><i class="fab fa-linkedin-in"></i></a>
            </div>
            <p class="text-[10px] font-black text-slate-300 uppercase tracking-widest">
                © {{ date('Y') }} Green Market Center. Tous droits réservés. Créé par Steeve.
            </p>
        </div>
    </footer>

</body>
</html>