@extends("layouts.base")
@section("content")
    <h1 class="mb-4">Commandes d'achat</h1>

    @if($orders->isEmpty())
        <div class="alert alert-info">Aucune commande pour le moment.</div>
    @else
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Numéro</th>
                    <th>Fournisseur</th>
                    <th>Date</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                    <tr>
                        <td>{{ $order->order_number }}</td>
                        <td>{{ $order->supplier?->name ?? '—' }}</td>
                        <td>{{ $order->order_date->format('d/m/Y') }}</td>
                        <td>{{ $order->status->value }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection