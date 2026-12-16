@extends("layouts.base")
@section("content")
    <h1 class="mb-4">Réception de la commande {{ $order->order_number }}</h1>

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('orders.receive.store', $order) }}" method="POST" class="col-lg-10">
        @csrf

        <table class="table align-middle">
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
                        <td>{{ $product->name }}</td>
                        <td class="text-end">{{ $product->pivot->quantity }}</td>
                        <td class="text-end">{{ $product->pivot->received_quantity }}</td>
                        <td class="text-end">{{ $remaining }}</td>
                        <td>
                            <input type="number" min="0" max="{{ $remaining }}"
                                   name="received[{{ $product->id }}]"
                                   value="{{ old("received.{$product->id}", 0) }}"
                                   class="form-control @error("received.{$product->id}") is-invalid @enderror">
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <button type="submit" class="btn btn-primary">Enregistrer la réception</button>
        <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">Annuler</a>
    </form>
@endsection