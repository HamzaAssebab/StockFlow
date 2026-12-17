@extends("layouts.base")
@section("content")
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1><x-icons.truck-ramp-box /> Réception {{ $order->order_number }}</h1>
        <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">
            <x-icons.back /> Retour
        </a>
    </div>

    <p class="text-secondary mb-4">
        Fournisseur : {{ $order->supplier?->name ?? '—' }} · Date : {{ $order->order_date->format('d/m/Y') }}
    </p>

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('orders.receive.store', $order) }}" method="POST">
        @csrf

        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>Produit</th>
                    <th class="text-end">Commandé</th>
                    <th class="text-end">Déjà reçu</th>
                    <th class="text-end">Reste à recevoir</th>
                    <th style="width: 180px;">Reçu maintenant</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->products as $product)
                    @php $remaining = $product->pivot->quantity - $product->pivot->received_quantity; @endphp
                    <tr>
                        <td>
                            {{ $product->name }}
                            <small class="text-secondary">({{ $product->reference }})</small>
                        </td>
                        <td class="text-end">{{ $product->pivot->quantity }}</td>
                        <td class="text-end">{{ $product->pivot->received_quantity }}</td>
                        <td class="text-end">
                            @if($remaining === 0)
                                <span class="badge text-bg-success">Complet</span>
                            @else
                                {{ $remaining }}
                            @endif
                        </td>
                        <td>
                            <input type="number" min="0" max="{{ $remaining }}"
                                name="received[{{ $product->id }}]"
                                value="{{ old("received.{$product->id}", 0) }}"
                                @disabled($remaining === 0)
                                class="form-control @error("received.{$product->id}") is-invalid @enderror">
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <button type="submit" class="btn btn-primary">
            <x-icons.save /> Enregistrer la réception
        </button>
        <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">
            <x-icons.back /> Annuler
        </a>
    </form>
@endsection