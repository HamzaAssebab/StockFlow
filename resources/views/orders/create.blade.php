@extends("layouts.base")
@section("content")
    <h1 class="mb-4">Créer une commande</h1>

    @if($errors->has('lines') || $errors->has('product_ids.*') || $errors->has('quantities.*'))
        <div class="alert alert-danger">
            @error('lines'){{ $message }}@enderror
            @error('product_ids.*'){{ $message }}@enderror
            @error('quantities.*'){{ $message }}@enderror
        </div>
    @endif

    <form action="{{ route('orders.store') }}" method="POST" class="col-lg-10">
        @csrf

        <div class="row g-3 mb-4">
            <div class="col-md-6">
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

            <div class="col-md-6">
                <label for="order_date" class="form-label">Date de commande *</label>
                <input type="date" id="order_date" name="order_date"
                       value="{{ old('order_date', now()->format('Y-m-d')) }}"
                       class="form-control @error('order_date') is-invalid @enderror">
                @error('order_date')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <h5 class="mb-2">Produits commandés</h5>

        @php
            $oldProducts = old('product_ids', ['']);
            $oldQuantities = old('quantities', [1]);
        @endphp

        <div id="lines">
            @foreach($oldProducts as $i => $productId)
                <div class="row g-2 mb-2 line-row align-items-center">
                    <div class="col-md-6">
                        <select name="product_ids[]" class="form-select product-select">
                            <option value="">-- Choisir un produit --</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}"
                                        data-price="{{ $product->base_price }}"
                                        @selected($productId == $product->id)>
                                    {{ $product->name }} ({{ $product->reference }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <input type="number" min="1" name="quantities[]"
                               value="{{ $oldQuantities[$i] ?? 1 }}" placeholder="Quantité" class="form-control">
                    </div>
                    <div class="col-md-2">
                        <input type="text" readonly class="form-control price-field" placeholder="Prix unitaire">
                    </div>
                    <div class="col-md-2 text-end">
                        <button type="button" class="btn btn-outline-danger remove-line">
                        <x-icons.trash /> Supprimer
                    </button>
                    </div>
                </div>
            @endforeach
        </div>

        <button type="button" id="add-line" class="btn btn-outline-secondary mb-4">
            <x-icons.add /> Ajouter une ligne
        </button>

        <div>
            <button type="submit" class="btn btn-primary">
                <x-icons.save /> Enregistrer
            </button>
            <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">Annuler</a>
        </div>
    </form>

    <script>
        const container = document.getElementById('lines');

        function refreshRow(row) {
            const select = row.querySelector('.product-select');
            const option = select.options[select.selectedIndex];
            row.querySelector('.price-field').value =
                option && option.dataset.price ? parseFloat(option.dataset.price).toFixed(2) : '';
        }

        function refreshAll() {
            const rows = container.querySelectorAll('.line-row');
            rows.forEach(row => {
                refreshRow(row);
                // Au moins une ligne doit rester
                row.querySelector('.remove-line').disabled = rows.length === 1;
            });
        }

        container.addEventListener('change', e => {
            if (e.target.classList.contains('product-select')) {
                refreshRow(e.target.closest('.line-row'));
            }
        });

        container.addEventListener('click', e => {
            if (e.target.classList.contains('remove-line')) {
                e.target.closest('.line-row').remove();
                refreshAll();
            }
        });

        document.getElementById('add-line').addEventListener('click', () => {
            const clone = container.querySelector('.line-row').cloneNode(true);
            clone.querySelector('.product-select').selectedIndex = 0;
            clone.querySelector('input[name="quantities[]"]').value = 1;
            container.appendChild(clone);
            refreshAll();
        });

        refreshAll();
    </script>
@endsection