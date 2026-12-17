@extends("layouts.base")
@section("content")
    <h1 class="mb-4">Créer une commande</h1>

    @include('orders._form', [
        'action' => route('orders.store'),
        'method' => 'POST',
        'submitLabel' => 'Enregistrer',
    ])
@endsection