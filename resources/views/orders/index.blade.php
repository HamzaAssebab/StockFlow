@extends("layouts.base")
@section("content")

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Commandes d'achat</h1>
        <a href="{{ route('orders.create') }}" class="btn btn-primary">Nouvelle commande</a>
    </div>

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