@extends("layouts.base")
@section("content")
    @php
        $labels = [
            'pending' => 'En attente',
            'ordered' => 'Commandée',
            'received' => 'Réceptionnée',
            'cancelled' => 'Annulée',
        ];
    @endphp

    <h1 class="mb-1">Tableau de bord</h1>
    <p class="text-secondary mb-4">Suivi général des approvisionnements.</p>

    <div class="row g-3 mb-4">
        @foreach($stats as $stat)
            <div class="col-sm-6">
                <div class="card h-100">
                    <div class="card-body">
                        <h6 class="text-secondary">{{ $stat['label'] }}</h6>
                        <p class="fs-2 fw-bold mb-2">{{ $stat['value'] }}</p>
                        <div class="progress" role="progressbar" aria-valuenow="{{ $stat['percent'] }}" aria-valuemin="0" aria-valuemax="100">
                            <div class="progress-bar" style="width: {{ $stat['percent'] }}%"></div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="d-flex justify-content-between align-items-center mb-2">
        <h5 class="mb-0">Commandes récentes</h5>
        <a href="{{ route('orders.index') }}" class="btn btn-sm btn-outline-info">Voir tout</a>
    </div>

    @if($recentOrders->isEmpty())
        <div class="alert alert-info">Aucune commande pour le moment.</div>
    @else
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Référence</th>
                    <th>Fournisseur</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentOrders as $order)
                    <tr>
                        <td>{{ $order->order_number }}</td>
                        <td>{{ $order->supplier?->name ?? '—' }}</td>
                        <td>{{ $labels[$order->status->value] ?? $order->status->value }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <div class="card mt-4">
        <div class="card-body">
            <h6 class="mb-3">Actions rapides</h6>
            <div class="list-group list-group-flush">
                <a href="{{ route('orders.create') }}" class="list-group-item list-group-item-action">
                    <x-icons.add /> Créer une commande
                </a>
                <a href="{{ route('suppliers.index') }}" class="list-group-item list-group-item-action">
                    <x-icons.truck-ramp-box /> Consulter les fournisseurs
                </a>
            </div>
        </div>
    </div>
@endsection