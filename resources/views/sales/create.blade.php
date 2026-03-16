@extends('layouts.admin')

@section('title', 'Finaliser la Vente')

@section('content')
    <div class="min-h-screen bg-[#F8FAFC] p-4 md:p-8 flex items-center justify-center transition-colors duration-300">
        
        <div class="max-w-md w-full bg-white rounded-[2.5rem] shadow-2xl border border-slate-100 overflow-hidden transform transition-all duration-300 hover:shadow-emerald-500/10 hover:border-emerald-100">
            
            {{-- HEADER --}}
            <div class="bg-slate-900 p-8 text-center text-white">
                <div class="w-16 h-16 bg-emerald-500 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg shadow-emerald-500/40 rotate-3">
                    <i class="fas fa-cash-register text-2xl"></i>
                </div>
                <h2 class="text-2xl font-black uppercase italic tracking-tight">Finaliser la <span class="text-emerald-400">Vente</span></h2>
                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-[0.3em] mt-2">Système de gestion GREEN.</p>
            </div>

            {{-- GESTION DES ERREURS --}}
            @if($errors->any())
                <div class="mx-10 mt-6 p-4 bg-rose-50 border-l-4 border-rose-500 text-rose-700 text-[10px] font-black uppercase tracking-widest space-y-1">
                    @foreach ($errors->all() as $error)
                        <div class="flex items-center gap-3">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $error }}
                        </div>
                    @endforeach
                </div>
            @endif

            {{-- Le formulaire utilise maintenant le format attendu par le contrôleur (items[0]) --}}
            <form action="{{ route('sales.store') }}" method="POST" id="sale-form" class="p-10 space-y-6">
                @csrf 

                {{-- On passe les données au format panier (items[0]) --}}
                @if(isset($selectedProduct))
                    <input type="hidden" name="items[0][product_id]" value="{{ $selectedProduct->id }}">
                @else
                    {{-- Sécurité si aucun produit n'est sélectionné --}}
                    <div class="text-center p-4 bg-amber-50 rounded-xl">
                        <p class="text-xs font-bold text-amber-600">Aucun produit sélectionné</p>
                        <a href="{{ route('products.index') }}" class="text-[10px] underline uppercase font-black">Retour au catalogue</a>
                    </div>
                @endif

                {{-- RÉCAPITULATIF PRODUIT --}}
                @if(isset($selectedProduct))
                <div class="bg-emerald-50 rounded-3xl p-6 border border-emerald-100 relative overflow-hidden">
                    <div class="relative z-10">
                        <p class="text-[10px] font-black text-emerald-600 uppercase mb-1">Article sélectionné</p>
                        <h3 class="text-xl font-black text-slate-900 uppercase leading-tight">{{ $selectedProduct->name }}</h3>
                        
                        <div class="flex justify-between mt-4 pt-4 border-t border-emerald-200/50 items-end">
                            <div>
                                <span class="text-[9px] font-bold text-slate-400 uppercase block">Prix Unit.</span>
                                <span class="text-md font-black text-slate-900 italic">
                                    <span id="unit-price">{{ $selectedProduct->price }}</span> CFA
                                </span>
                            </div>
                            <div class="text-right">
                                <span class="text-[9px] font-bold text-slate-400 uppercase block">Stock</span>
                                <span class="text-md font-black text-emerald-600">{{ $selectedProduct->stock }} {{ $selectedProduct->unit }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                {{-- SÉLECTION DU CLIENT --}}
                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-2 italic">Client (Fidélité)</label>
                    <div class="relative">
                        <select name="customer_id" class="w-full bg-slate-50 border-none rounded-2xl p-4 pl-12 text-sm font-bold text-slate-700 focus:ring-2 focus:ring-emerald-500 outline-none appearance-none cursor-pointer">
                            <option value="">-- Client Anonyme --</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}">{{ $customer->name }} ({{ $customer->phone }})</option>
                            @endforeach
                        </select>
                        <i class="fas fa-user-tag absolute left-4 top-1/2 -translate-y-1/2 text-emerald-500"></i>
                    </div>
                </div>

                {{-- QUANTITÉ --}}
                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-2">Quantité</label>
                    <div class="relative group">
                        {{-- Note le nom : items[0][quantity] --}}
                        <input type="number" name="items[0][quantity]" id="quantity-input" min="1" max="{{ $selectedProduct->stock ?? 1 }}" value="1" required
                               class="w-full bg-slate-100 border-2 border-slate-100 rounded-2xl p-4 text-2xl font-black text-slate-900 focus:border-emerald-300 outline-none">
                        <span class="absolute right-4 top-1/2 -translate-y-1/2 font-black text-slate-300 uppercase text-xs">{{ $selectedProduct->unit ?? 'Unité' }}</span>
                    </div>
                </div>

                {{-- COUPON DE RÉDUCTION --}}
                <div class="space-y-2">
                    <label class="text-[10px] font-black text-orange-500 uppercase tracking-widest ml-2 italic">Code Promo</label>
                    <div class="relative">
                        <input type="text" name="coupon_code" id="coupon-input" placeholder="Ex: SOLDES20"
                               class="w-full bg-orange-50 border-2 border-orange-50 rounded-2xl p-4 pl-12 text-sm font-black text-slate-700 focus:border-orange-300 outline-none uppercase">
                        <i class="fas fa-ticket-alt absolute left-4 top-1/2 -translate-y-1/2 text-orange-400"></i>
                    </div>
                </div>

                {{-- CALCUL DU TOTAL --}}
                <div class="border-t border-slate-100 pt-6 space-y-2">
                    <div class="flex justify-between items-center px-2">
                        <span class="text-[10px] font-black text-slate-400 uppercase">Sous-total</span>
                        <span class="text-sm font-bold text-slate-600"><span id="subtotal-display">{{ number_format($selectedProduct->price ?? 0, 0, ',', ' ') }}</span> CFA</span>
                    </div>
                    <div class="flex justify-between items-center px-2 pt-2">
                        <span class="text-[10px] font-black text-slate-900 uppercase tracking-widest">Total Net</span>
                        <span class="text-2xl font-black text-emerald-600 italic">
                            <span id="total-display">{{ number_format($selectedProduct->price ?? 0, 0, ',', ' ') }}</span> CFA
                        </span>
                    </div>
                </div>

                <button type="submit" class="w-full bg-slate-900 hover:bg-emerald-600 text-white font-black uppercase tracking-[0.2em] p-6 rounded-2xl shadow-xl transition-all flex items-center justify-center group">
                    <span>Valider la vente</span>
                    <i class="fas fa-arrow-right ml-3 group-hover:translate-x-2 transition-transform"></i>
                </button>
            </form>
        </div>
    </div>

    <script>
        const quantityInput = document.getElementById('quantity-input');
        const totalDisplay = document.getElementById('total-display');
        const subtotalDisplay = document.getElementById('subtotal-display');
        
        const unitPrice = {{ $selectedProduct->price ?? 0 }};

        function calculateTotal() {
            const qty = quantityInput.value || 0;
            const subtotal = qty * unitPrice;
            
            subtotalDisplay.innerText = new Intl.NumberFormat('fr-FR').format(subtotal);
            totalDisplay.innerText = new Intl.NumberFormat('fr-FR').format(subtotal);
        }

        quantityInput.addEventListener('input', calculateTotal);
    </script>
@endsection