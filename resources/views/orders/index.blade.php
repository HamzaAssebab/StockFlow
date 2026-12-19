@extends("layouts.base")
@section("content")

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Commandes d'achat</h1>
        <a href="{{ route('orders.create') }}" class="btn btn-primary">
            <x-icons.add /> Nouvelle commande
        </a>
    </div>
    <div class="btn-group mb-4" role="group">
        <a href="{{ route('orders.index') }}"
        class="btn btn-sm {{ $status === null ? 'btn-secondary' : 'btn-outline-secondary' }}">Toutes</a>
        <a href="{{ route('orders.index', ['status' => 'pending']) }}"
        class="btn btn-sm {{ $status === 'pending' ? 'btn-secondary' : 'btn-outline-secondary' }}">En attente</a>
        <a href="{{ route('orders.index', ['status' => 'ordered']) }}"
        class="btn btn-sm {{ $status === 'ordered' ? 'btn-primary' : 'btn-outline-primary' }}">Commandées</a>
    </div>

    @if($orders->isEmpty())
        <div class="alert alert-info">Aucune commande en cours.</div>
    @else
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Numéro</th>
                    <th>Fournisseur</th>
                    <th>Date</th>
                    <th>Statut</th>
                    <th>Nb Produits</th>
                    <th class="text-end">Total</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                    <tr>
                        <td>{{ $order->order_number }}</td>
                        <td>{{ $order->supplier?->name ?? '—' }}</td>
                        <td>{{ $order->order_date->format('d/m/Y') }}</td>
                        <td>{{ $order->status->label() }}</td>
                        <td>{{ $order->products->count() }}</td>
                        <td class="text-end">
                            {{ number_format($order->products->sum(fn ($p) => $p->pivot->quantity * $p->pivot->unit_price), 2, ',', ' ') }} MAD
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-outline-secondary">
                                <x-icons.receipt /> Détails
                            </a>

                            @if($order->status === \App\Enums\OrderStatus::Pending)
                                <a href="{{ route('orders.edit', $order) }}" class="btn btn-sm btn-outline-secondary">
                                    <x-icons.edit /> Modifier
                                </a>

                                <form action="{{ route('orders.status', $order) }}" method="POST" class="d-inline"
                                    onsubmit="return confirm('Passer cette commande en cours ?');">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="ordered">
                                    <button type="submit" class="btn btn-sm btn-outline-primary">
                                        <x-icons.truck-fast /> Commander
                                    </button>
                                </form>

                                <form action="{{ route('orders.status', $order) }}" method="POST" class="d-inline"
                                    onsubmit="return confirm('Annuler cette commande ?');">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="cancelled">
                                    <button type="submit" class="btn btn-sm btn-outline-warning">
                                        <x-icons.ban /> Annuler
                                    </button>
                                </form>
                            @endif

                            @if($order->status === \App\Enums\OrderStatus::Ordered)
                                <a href="{{ route('orders.receive', $order) }}" class="btn btn-sm btn-outline-success">
                                    <x-icons.truck-ramp-box /> Réceptionner
                                </a>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection