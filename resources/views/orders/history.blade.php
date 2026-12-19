@extends("layouts.base")
@section("content")

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <h1 class="mb-3">Historique des commandes</h1>

    <div class="btn-group mb-4" role="group">
        <a href="{{ route('orders.history') }}"
           class="btn btn-sm {{ $status === null ? 'btn-secondary' : 'btn-outline-secondary' }}">Toutes</a>
        <a href="{{ route('orders.history', ['status' => 'received']) }}"
           class="btn btn-sm {{ $status === 'received' ? 'btn-success' : 'btn-outline-success' }}">Réceptionnées</a>
        <a href="{{ route('orders.history', ['status' => 'cancelled']) }}"
           class="btn btn-sm {{ $status === 'cancelled' ? 'btn-warning' : 'btn-outline-warning' }}">Annulées</a>
    </div>

    @if($orders->isEmpty())
        <div class="alert alert-info">Aucune commande dans l'historique.</div>
    @else
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Numéro</th>
                    <th>Fournisseur</th>
                    <th>Date de commande</th>
                    <th>Statut</th>
                    <th>Date de réception</th>
                    <th>Produits</th>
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
                        <td>{{ $order->received_at?->format('d/m/Y') ?? '—' }}</td>
                        <td>{{ $order->products->pluck('name')->join(', ') }}</td>
                        <td class="text-end">
                            {{ number_format($order->products->sum(fn ($p) => $p->pivot->quantity * $p->pivot->unit_price), 2, ',', ' ') }} MAD
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-outline-secondary">
                                <x-icons.receipt /> Détails
                            </a>

                            @if($order->status === \App\Enums\OrderStatus::Cancelled)
                                <form action="{{ route('orders.destroy', $order) }}" method="POST" class="d-inline"
                                    onsubmit="return confirm('Supprimer définitivement cette commande ? Cette action est irréversible.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <x-icons.trash /> Supprimer
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection