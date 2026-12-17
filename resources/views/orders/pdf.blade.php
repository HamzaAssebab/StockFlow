<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #222; }
        h1 { font-size: 20px; margin: 0 0 4px 0; }
        .subtitle { color: #555; margin-bottom: 16px; }
        .meta td { padding: 2px 16px 2px 0; }
        table.lines { width: 100%; border-collapse: collapse; margin-top: 16px; }
        table.lines th, table.lines td { border-bottom: 1px solid #ccc; padding: 6px; text-align: left; }
        table.lines th { background: #eee; }
        .right { text-align: right; }
        .total { font-size: 14px; font-weight: bold; margin-top: 12px; }
    </style>
</head>
<body>
    @php
        $labels = [
            'pending' => 'En attente',
            'ordered' => 'Commandée',
            'received' => 'Réceptionnée',
            'cancelled' => 'Annulée',
        ];
        $total = $order->products->sum(fn ($p) => $p->pivot->quantity * $p->pivot->unit_price);
    @endphp

    <h1>StockFlow — Bon de commande</h1>
    <div class="subtitle">Commande {{ $order->order_number }}</div>

    <table class="meta">
        <tr>
            <td><strong>Fournisseur :</strong></td>
            <td>{{ $order->supplier?->name ?? '—' }}</td>
            <td><strong>Date :</strong></td>
            <td>{{ $order->order_date->format('d/m/Y') }}</td>
        </tr>
        <tr>
            <td><strong>Statut :</strong></td>
            <td>{{ $labels[$order->status->value] }}</td>
            <td><strong>Créée par :</strong></td>
            <td>{{ $order->user?->first_name }} {{ $order->user?->last_name }}</td>
        </tr>
    </table>

    <table class="lines">
        <thead>
            <tr>
                <th>Produit</th>
                <th>Référence</th>
                <th class="right">Quantité</th>
                <th class="right">Prix unitaire</th>
                <th class="right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->products as $product)
                <tr>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->reference }}</td>
                    <td class="right">{{ $product->pivot->quantity }}</td>
                    <td class="right">{{ number_format($product->pivot->unit_price, 2, ',', ' ') }} MAD</td>
                    <td class="right">{{ number_format($product->pivot->quantity * $product->pivot->unit_price, 2, ',', ' ') }} MAD</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="right total">Total : {{ number_format($total, 2, ',', ' ') }} MAD</div>
</body>
</html>