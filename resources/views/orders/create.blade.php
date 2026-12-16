@extends("layouts.base")
@section("content")
    <h1 class="mb-4">Créer une commande</h1>

    <form action="{{ route('orders.store') }}" method="POST" class="col-md-8 col-lg-6">
        @csrf

        <div class="mb-3">
            <label for="supplier_id" class="form-label">Fournisseur *</label>
            <select id="supplier_id" name="supplier_id" class="form-select @error('supplier_id') is-invalid @enderror">
                <option value="">-- Choisir un fournisseur --</option>
                @foreach($suppliers as $supplier)
                    <option value="{{ $supplier->id }}" @selected(old('supplier_id') == $supplier->id)>
                        {{ $supplier->name }}
                    </option>
                @endforeach
            </select>
            @error('supplier_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="order_date" class="form-label">Date de commande *</label>
            <input type="date" id="order_date" name="order_date"
                   value="{{ old('order_date', now()->format('Y-m-d')) }}"
                   class="form-control @error('order_date') is-invalid @enderror">
            @error('order_date')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        
        <h5 class="mt-4">Produits commandés</h5>

        @error('lines')
            <div class="alert alert-danger">{{ $message }}</div>
        @enderror

        @for($i = 0; $i < 5; $i++)
            @php $line = old("lines.$i", []); @endphp
            <div class="row g-2 mb-2">
                <div class="col-md-6">
                    <select name="lines[{{ $i }}][product_id]" class="form-select">
                        <option value="">-- Aucun produit --</option>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}" @selected(($line['product_id'] ?? null) == $product->id)>
                                {{ $product->name }} ({{ $product->reference }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <input type="number" min="1" name="lines[{{ $i }}][quantity]"
                        value="{{ $line['quantity'] ?? '' }}" placeholder="Quantité" class="form-control">
                </div>
                <div class="col-md-3">
                    <input type="number" step="0.01" min="0" name="lines[{{ $i }}][unit_price]"
                        value="{{ $line['unit_price'] ?? '' }}" placeholder="Prix unitaire" class="form-control">
                </div>
            </div>
        @endfor
        <button type="submit" class="btn btn-primary">Enregistrer</button>
        <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">Annuler</a>
    </form>
@endsection