@php
    $method = $method ?? 'POST';
    $prefillProducts = isset($order) ? $order->products->map(fn ($p) => $p->id)->all() : [''];
    $prefillQuantities = isset($order) ? $order->products->map(fn ($p) => $p->pivot->quantity)->all() : [1];
    $savedPrices = isset($order)
        ? $order->products->mapWithKeys(fn ($p) => [$p->id => $p->pivot->unit_price])->all()
        : [];

    $oldProducts = old('product_ids', $prefillProducts);
    $oldQuantities = old('quantities', $prefillQuantities);
    $supplierId = old('supplier_id', $order->supplier_id ?? null);
    $orderDate = old('order_date', isset($order) ? $order->order_date->format('Y-m-d') : now()->format('Y-m-d'));
@endphp

@if($errors->any())
    <div class="alert alert-danger">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<form action="{{ $action }}" method="POST" class="col-lg-10">
    @csrf
    @if($method === 'PUT')
        @method('PUT')
    @endif

    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <label for="supplier_id" class="form-label">Fournisseur *</label>
            <select id="supplier_id" name="supplier_id" class="form-select @error('supplier_id') is-invalid @enderror">
                <option value="">-- Choisir un fournisseur --</option>
                @foreach($suppliers as $supplier)
                    <option value="{{ $supplier->id }}" @selected($supplierId == $supplier->id)>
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
            <input type="date" id="order_date" name="order_date" value="{{ $orderDate }}"
                   class="form-control @error('order_date') is-invalid @enderror">
            @error('order_date')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <h5 class="mb-2">Produits commandés</h5>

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
                    <input type="text" readonly class="form-control price-field" placeholder="Prix unitaire"
                           value="{{ isset($savedPrices[$productId]) ? number_format($savedPrices[$productId], 2, '.', '') : '' }}">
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
            <x-icons.save /> {{ $submitLabel ?? 'Enregistrer' }}
        </button>
        <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">
            <x-icons.back /> Annuler
        </a>
    </div>
</form>

<script>
    const container = document.getElementById('lines');

    // force = true : on prend le base_price du produit choisi (changement manuel)
    // force = false : on ne remplit que si le prix est vide (prix enregistré conservé)
    function fillPrice(row, force) {
        const select = row.querySelector('.product-select');
        const field = row.querySelector('.price-field');
        const option = select.options[select.selectedIndex];

        if (force || field.value === '') {
            field.value = option && option.dataset.price
                ? parseFloat(option.dataset.price).toFixed(2)
                : '';
        }
    }

    function refreshAll() {
        const rows = container.querySelectorAll('.line-row');
        rows.forEach(row => {
            fillPrice(row, false);
            row.querySelector('.remove-line').disabled = rows.length === 1;
        });
    }

    container.addEventListener('change', e => {
        if (e.target.classList.contains('product-select')) {
            fillPrice(e.target.closest('.line-row'), true);
        }
    });

    container.addEventListener('click', e => {
        if (e.target.closest('.remove-line')) {
            e.target.closest('.line-row').remove();
            refreshAll();
        }
    });

    document.getElementById('add-line').addEventListener('click', () => {
        const clone = container.querySelector('.line-row').cloneNode(true);
        clone.querySelector('.product-select').selectedIndex = 0;
        clone.querySelector('input[name="quantities[]"]').value = 1;
        clone.querySelector('.price-field').value = '';
        container.appendChild(clone);
        refreshAll();
    });

    refreshAll();
</script>