@extends('layouts.admin')

@section('title', 'Gestion des Stocks')

@section('content')

{{-- 🔍 BLOC DE RECHERCHE ET FILTRAGE AVANCÉ --}}
<div class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-100 mb-8 animate-fade-in-down transition-colors duration-300">
    <form action="{{ route('products.index') }}" method="GET" class="flex flex-wrap gap-4 items-end">
        
        <div class="flex-1 min-w-[250px] space-y-2">
            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-2">Rechercher un produit</label>
            <div class="relative">
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="Nom de l'article..." 
                       class="w-full bg-slate-50 border-none rounded-2xl p-4 pl-12 text-sm font-bold text-slate-700 focus:ring-2 focus:ring-emerald-500 outline-none transition-all">
                <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-300"></i>
            </div>
        </div>

        <div class="w-48 space-y-2">
            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-2">Catégorie</label>
            <select name="category" class="w-full bg-slate-50 border-none rounded-2xl p-4 text-sm font-bold text-slate-600 focus:ring-2 focus:ring-emerald-500 cursor-pointer transition-all">
                <option value="">Toutes</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                @endforeach
            </select>
        </div>

        <div class="w-48 space-y-2">
            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-2">Disponibilité</label>
            <select name="stock_status" class="w-full bg-slate-50 border-none rounded-2xl p-4 text-sm font-bold text-slate-600 focus:ring-2 focus:ring-emerald-500 cursor-pointer transition-all">
                <option value="">Tous les stocks</option>
                <option value="low" {{ request('stock_status') == 'low' ? 'selected' : '' }}>Stock critique (≤10)</option>
                <option value="out" {{ request('stock_status') == 'out' ? 'selected' : '' }}>En rupture (0)</option>
            </select>
        </div>

        <div class="flex gap-2">
            <button type="submit" class="bg-slate-900 text-white p-4 rounded-2xl hover:bg-emerald-600 transition-all shadow-lg shadow-slate-200 group">
                <i class="fas fa-filter text-emerald-400 group-hover:text-white transition-colors"></i>
            </button>
            
            @if(request()->anyFilled(['search', 'category', 'stock_status']))
                <a href="{{ route('products.index') }}" class="bg-rose-50 text-rose-500 p-4 rounded-2xl hover:bg-rose-500 hover:text-white transition-all">
                    <i class="fas fa-times"></i>
                </a>
            @endif
        </div>
    </form>
</div>

{{-- 📊 TABLEAU DES PRODUITS --}}
<div class="bg-white rounded-[2.5rem] shadow-xl border border-slate-100 overflow-hidden transition-colors duration-300">
    <div class="p-8 border-b border-gray-50 flex flex-col md:flex-row justify-between items-center bg-slate-50/50 gap-4">
        <div>
            <h3 class="font-black text-slate-900 uppercase italic tracking-tight text-xl">Catalogue <span class="text-emerald-500">Produits</span></h3>
            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">Total : {{ $products->count() }} articles trouvés</p>
        </div>
        <a href="{{ route('products.create') }}" class="bg-slate-900 hover:bg-emerald-600 text-white px-6 py-4 rounded-2xl text-xs font-black uppercase tracking-widest transition-all shadow-lg shadow-slate-200 flex items-center gap-3">
            <i class="fas fa-plus-circle text-emerald-400"></i> Nouveau Produit
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-white text-slate-400 text-[10px] uppercase font-black tracking-[0.2em] transition-colors border-b border-slate-50">
                <tr>
                    <th class="px-8 py-6">Désignation</th>
                    <th class="px-6 py-6">Catégorie</th>
                    <th class="px-6 py-6">Boutique</th>
                    <th class="px-6 py-6">Prix Unitaire</th>
                    <th class="px-6 py-6">Stock Actuel</th>
                    <th class="px-8 py-6 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($products as $product)
                <tr class="hover:bg-slate-50/50 transition-colors group">
                    <td class="px-8 py-5">
                        <div class="flex flex-col">
                            <span class="font-black text-slate-900 uppercase text-sm group-hover:text-emerald-600 transition-colors leading-tight">{{ $product->name }}</span>
                            
                            {{-- ⭐ ÉVALUATION PAR ÉTOILES --}}
                            <div class="flex items-center mt-1 gap-1">
                                @php 
                                    // Utilisation de la méthode reviews_avg_rating si elle existe, sinon calcul manuel
                                    $rating = $product->reviews()->avg('rating') ?? 0; 
                                    $fullStars = floor($rating);
                                @endphp
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star text-[9px] {{ $i <= $fullStars ? 'text-yellow-400' : 'text-slate-200' }}"></i>
                                @endfor
                                <span class="text-[9px] ml-1 text-slate-400 font-bold">({{ $product->reviews()->count() }})</span>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-5">
                        <span class="text-[11px] font-bold text-slate-500 bg-slate-100 px-3 py-1 rounded-lg">{{ $product->category }}</span>
                    </td>
                    <td class="px-6 py-5">
                        <div class="flex items-center gap-2">
                            <i class="fas fa-store text-[10px] text-emerald-500"></i>
                            <span class="text-xs font-bold text-slate-700">{{ $product->store->name ?? 'Dépôt Central' }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-5">
                        <span class="font-black text-slate-900 italic text-sm">{{ number_format($product->price, 0, ',', ' ') }} <small class="text-[10px] not-italic text-slate-400">CFA</small></span>
                    </td>
                    <td class="px-6 py-5">
                        <div class="flex flex-col">
                            @if($product->stock <= 10)
                                <span class="text-rose-500 font-black text-sm flex items-center gap-1">
                                    <i class="fas fa-exclamation-circle animate-pulse"></i> {{ $product->stock }}
                                </span>
                                <span class="text-[9px] font-bold text-rose-300 uppercase italic leading-none">Alerte Stock</span>
                            @else
                                <span class="text-slate-900 font-black text-sm">{{ $product->stock }}</span>
                                <span class="text-[9px] font-bold text-emerald-400 uppercase leading-none">En stock</span>
                            @endif
                            <span class="text-[10px] text-slate-400 italic">{{ $product->unit }}</span>
                        </div>
                    </td>
                    <td class="px-8 py-5 text-right flex justify-end gap-2">
                        {{-- 🛒 BOUTON VENDRE --}}
                        <a href="{{ route('sales.create', ['product_id' => $product->id]) }}" class="inline-flex items-center justify-center w-10 h-10 bg-emerald-50 text-emerald-500 rounded-xl hover:bg-emerald-500 hover:text-white transition-all shadow-sm" title="Vendre">
                            <i class="fas fa-shopping-basket"></i>
                        </a>

                        {{-- ✏️ BOUTON EDIT --}}
                        <a href="{{ route('products.edit', $product) }}" class="inline-flex items-center justify-center w-10 h-10 bg-blue-50 text-blue-500 rounded-xl hover:bg-blue-500 hover:text-white transition-all" title="Modifier">
                            <i class="fas fa-edit"></i>
                        </a>
                        
                        {{-- 🗑️ BOUTON DELETE --}}
                        <form action="{{ route('products.destroy', $product) }}" method="POST" class="inline">
                            @csrf @method('DELETE')
                            <button type="submit" onclick="return confirm('Supprimer ce produit ?')" class="inline-flex items-center justify-center w-10 h-10 bg-rose-50 text-rose-400 rounded-xl hover:bg-rose-500 hover:text-white transition-all" title="Supprimer">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="py-20 text-center">
                        <div class="flex flex-col items-center">
                            <i class="fas fa-search text-slate-200 text-6xl mb-4"></i>
                            <p class="text-slate-400 font-black uppercase text-[10px] tracking-widest">Aucun produit ne correspond à votre recherche</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- AJOUT : Bouton flottant pour retour rapide en haut (Optionnel) --}}
@endsection