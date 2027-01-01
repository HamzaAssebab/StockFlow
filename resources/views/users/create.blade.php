@extends("layouts.base")
@section("content")
    <div class="container mt-5" style="max-width: 900px;">
        <h1 class="text-center mb-5">Ajouter un utilisateur</h1>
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
        @session('employee-credentials')
            <x-alert type="primary">
                Voici les identifiants d'authentification de l'utilisateur créé<br>
                L'adresse E-mail: <strong>{{ session('employee-credentials')["email"] }}</strong><br>
                Mot de passe: <strong>{{ session('employee-credentials')["password"] }}</strong>
            </x-alert>
        @endsession
        <a href="{{ route('users.index') }}" class="btn btn-sm btn-dark">
            <x-icons.back />
            Retour
        </a>
        <hr>
        <div>
            <form method="POST" action="{{ route("users.store") }}">
                @method("POST")
                @csrf
                @include('users._form')
                {{-- Submit button --}}
                <button class="btn btn-success w-100" type="submit">
                    <x-icons.add />
                    Ajouter
                </button>
            </form>
        </div>
    </div>
@endsection
