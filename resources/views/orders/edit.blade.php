@extends("layouts.base")
@section("content")
    <h1 class="mb-4">Modifier la commande {{ $order->order_number }}</h1>

    @include('orders._form', [
        'action' => route('orders.update', $order),
        'method' => 'PUT',
        'submitLabel' => 'Enregistrer les modifications',
    ])
@endsection