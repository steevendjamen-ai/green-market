@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<style>
    .select2-container--default .select2-selection--single {
        background-color: rgba(0, 0, 0, 0.5) !important;
        border: 1px solid #6c757d !important;
        height: 50px !important;
        padding: 10px !important;
        color: white !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: white !important;
    }
    .select2-dropdown {
        background-color: #1a1a2e !important;
        color: white !important;
        border: 1px solid var(--gold-accent) !important;
    }
    .select2-results__option--highlighted[aria-selected] {
        background-color: var(--gold-accent) !important;
        color: black !important;
    }
</style>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="royal-card p-5 shadow-lg" style="border: 2px solid var(--gold-accent);">
            <div class="text-center mb-4">
                <i class="fas fa-edit fa-2x mb-3" style="color: var(--gold-accent);"></i>
                <h2 style="font-weight: 900; letter-spacing: 2px;">MODIFIER <span style="color: var(--gold-accent);">L'ACHAT</span></h2>
                <p class="text-white-50 small">Modification de la transaction #{{ $purchase->id }}</p>
            </div>
            
            <form action="{{ route('purchases.update', $purchase->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label class="form-label small fw-bold text-white-50">PRODUIT ACHETÉ</label>
                    <select name="product_id" id="product_select_edit" class="form-control" required>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}" {{ $purchase->product_id == $product->id ? 'selected' : '' }}>
                                🥗 {{ $product->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label class="form-label small fw-bold text-white-50">QUANTITÉ</label>
                        <input type="number" name="quantity" class="form-control bg-transparent text-white border-secondary" 
                               value="{{ $purchase->quantity }}" min="1" required style="height: 50px;">
                    </div>
                    <div class="col-md-6 mb-4">
                        <label class="form-label small fw-bold text-white-50">DATE</label>
                        <input type="date" name="purchase_date" class="form-control bg-transparent text-white border-secondary" 
                               value="{{ $purchase->purchase_date }}" required style="height: 50px;">
                    </div>
                </div>

                <div class="d-grid gap-2 mt-2">
                    <button type="submit" class="btn btn-gold py-3 fw-bold text-uppercase">
                        Enregistrer les modifications
                    </button>
                    <a href="{{ route('purchases.index') }}" class="btn btn-link text-white-50 mt-2">Annuler et retourner</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        $('#product_select_edit').select2({
            width: '100%'
        });
    });
</script>
@endsection