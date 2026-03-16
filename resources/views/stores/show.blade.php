<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="text-4xl font-black tracking-tighter uppercase bg-gradient-to-r from-blue-400 to-cyan-300 bg-clip-text text-transparent">
                {{ $store->name }}
            </h2>
            <a href="{{ route('stores.index') }}" class="text-blue-400/60 hover:text-blue-400 font-bold uppercase text-[10px] tracking-widest transition-all">
                <i class="fas fa-arrow-left mr-2"></i> Retour au réseau
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-[#081b33] -m-8 min-h-screen p-8">
        <div class="max-w-7xl mx-auto space-y-8">
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-[#0f172a] p-8 rounded-[2rem] border border-blue-500/10 shadow-xl">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="w-10 h-10 bg-blue-500/10 rounded-xl flex items-center justify-center border border-blue-500/20">
                            <i class="fas fa-map-marker-alt text-blue-400"></i>
                        </div>
                        <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest">Emplacement</p>
                    </div>
                    <p class="text-lg font-bold text-white">{{ $store->location }}</p>
                </div>

                <div class="bg-[#0f172a] p-8 rounded-[2rem] border border-blue-500/10 shadow-xl">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="w-10 h-10 bg-emerald-500/10 rounded-xl flex items-center justify-center border border-emerald-500/20">
                            <i class="fas fa-box text-emerald-400"></i>
                        </div>
                        <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest">Articles en Stock</p>
                    </div>
                    <p class="text-3xl font-black text-white">{{ $store->products->count() }} <span class="text-xs text-slate-500 uppercase">Unités</span></p>
                </div>

                <div class="bg-[#0f172a] p-8 rounded-[2rem] border border-blue-500/10 shadow-xl">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="w-10 h-10 bg-amber-500/10 rounded-xl flex items-center justify-center border border-amber-500/20">
                            <i class="fas fa-coins text-amber-400"></i>
                        </div>
                        <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest">Valeur Estimée</p>
                    </div>
                    <p class="text-3xl font-black text-white">{{ number_format($store->products->sum(fn($p) => $p->price * $p->stock), 0, ',', ' ') }} <span class="text-xs text-slate-500 uppercase">CFA</span></p>
                </div>
            </div>

            <div class="bg-[#0f172a] rounded-[3rem] border border-blue-500/10 overflow-hidden shadow-2xl">
                <div class="p-8 border-b border-white/5 flex justify-between items-center">
                    <h3 class="text-xl font-black text-white uppercase tracking-tight italic">Inventaire du Bastion</h3>
                    <a href="{{ route('products.create') }}" class="text-emerald-400 text-[10px] font-black uppercase tracking-widest hover:text-emerald-300 transition-colors">
                        + Ajouter une gemme ici
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-blue-500/5">
                                <th class="px-8 py-5 text-[10px] font-black text-blue-400 uppercase tracking-widest">Produit</th>
                                <th class="px-8 py-5 text-[10px] font-black text-blue-400 uppercase tracking-widest">Catégorie</th>
                                <th class="px-8 py-5 text-[10px] font-black text-blue-400 uppercase tracking-widest">Prix Unitaire</th>
                                <th class="px-8 py-5 text-[10px] font-black text-blue-400 uppercase tracking-widest text-center">Stock</th>
                                <th class="px-8 py-5 text-[10px] font-black text-blue-400 uppercase tracking-widest text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5">
                            @forelse($store->products as $product)
                            <tr class="hover:bg-white/[0.02] transition-colors group">
                                <td class="px-8 py-6">
                                    <div class="flex items-center gap-4">
                                        <div class="w-8 h-8 rounded-lg bg-emerald-500/10 flex items-center justify-center">
                                            <i class="fas fa-gem text-emerald-400 text-xs"></i>
                                        </div>
                                        <span class="text-white font-bold">{{ $product->name }}</span>
                                    </div>
                                </td>
                                <td class="px-8 py-6">
                                    <span class="px-3 py-1 rounded-full bg-slate-800 text-slate-400 text-[9px] font-black uppercase tracking-widest border border-white/5">
                                        {{ $product->category ?? 'Général' }}
                                    </span>
                                </td>
                                <td class="px-8 py-6">
                                    <span class="text-white font-black">{{ number_format($product->price, 0, ',', ' ') }}</span>
                                    <span class="text-[9px] text-slate-500 font-bold uppercase ml-1">CFA</span>
                                </td>
                                <td class="px-8 py-6">
                                    <div class="flex flex-col items-center">
                                        <span class="text-lg font-black {{ $product->stock <= 5 ? 'text-rose-500' : 'text-white' }}">
                                            {{ $product->stock }}
                                        </span>
                                        <span class="text-[8px] text-slate-500 uppercase font-black">{{ $product->unit }}</span>
                                    </div>
                                </td>
                                <td class="px-8 py-6 text-right">
                                    <div class="flex justify-end gap-2">
                                        <a href="{{ route('products.edit', $product) }}" class="p-2 hover:bg-blue-500/20 text-blue-400 rounded-lg transition-colors">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('products.destroy', $product) }}" method="POST">
                                            @csrf @method('DELETE')
                                            <button class="p-2 hover:bg-rose-500/20 text-rose-500 rounded-lg transition-colors">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-8 py-20 text-center">
                                    <div class="flex flex-col items-center opacity-20">
                                        <i class="fas fa-box-open text-5xl mb-4"></i>
                                        <p class="text-xs font-black uppercase tracking-[0.3em]">Ce bastion est encore vide</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>