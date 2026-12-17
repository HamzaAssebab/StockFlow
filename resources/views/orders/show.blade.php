@extends("layouts.base")
@section("content")
    @php
        $labels = [
            'pending' => 'En attente',
            'ordered' => 'Commandée',
            'received' => 'Réceptionnée',
            'cancelled' => 'Annulée',
        ];
        $total = 0;
    @endphp

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Commande {{ $order->order_number }}</h1>
        <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">
            <x-icons.back /> Retour
        </a>
        <a href="{{ route('orders.pdf', $order) }}" class="btn btn-outline-primary">
            <x-icons.receipt /> Télécharger PDF
        </a>
    </div>

    <div class="row mb-4">
        <div class="col-md-3"><strong>Fournisseur :</strong> {{ $order->supplier?->name ?? '—' }}</div>
        <div class="col-md-3"><strong>Date :</strong> {{ $order->order_date->format('d/m/Y') }}</div>
        <div class="col-md-3"><strong>Statut :</strong> {{ $labels[$order->status->value] }}</div>
        <div class="col-md-3"><strong>Créée par :</strong> {{ $order->user?->first_name }} {{ $order->user?->last_name }}</div>
    </div>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>Produit</th>
                <th>Référence</th>
                <th class="text-end">Commandé</th>
                <th class="text-end">Reçu</th>
                <th class="text-end">Prix unitaire</th>
                <th class="text-end">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->products as $product)
                @php
                    $lineTotal = $product->pivot->quantity * $product->pivot->unit_price;
                    $total += $lineTotal;
                @endphp
                <tr>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->reference }}</td>
                    <td class="text-end">{{ $product->pivot->quantity }}</td>
                    <td class="text-end">{{ $product->pivot->received_quantity }}</td>
                    <td class="text-end">{{ number_format($product->pivot->unit_price, 2, ',', ' ') }} MAD</td>
                    <td class="text-end">{{ number_format($lineTotal, 2, ',', ' ') }} MAD</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="5" class="text-end">Total de la commande</th>
                <th class="text-end">{{ number_format($total, 2, ',', ' ') }} MAD</th>
            </tr>
        </tfoot>
    </table>
@endsection