@extends("layouts.base")
@section("content")
    <div class="container mt-5" style="max-width: 900px;">
        <h1 class="text-center mb-5">Modifier un utilisateur</h1>
        @session('success')
            <x-alert type="success">
                {{ session('success') }}
            </x-alert>
        @endsession
        @session('warning')
            <x-alert type="warning">
                {{ session('warning') }}
            </x-alert>
        @endsession
        @session('failure')
            <x-alert type="danger">
                {{ session('failure') }}
            </x-alert>
        @endsession
        <a href="{{ route('users.index') }}" class="btn btn-sm btn-dark">
            <x-icons.back />
            Retour
        </a>
        <hr>
        <div>
            <form method="POST" action="{{ route("users.update", $user) }}">
                @method("PUT")
                @csrf
                @include('users._form')
                {{-- Submit button --}}
                <button class="btn btn-success w-100" type="submit">
                    <x-icons.save />
                    Enregistrer
                </button>
            </form>
        </div>
    </div>
@endsection
