@extends("layouts.base")
@section("content")
    <div class="container mt-5" style="max-width: 900px;">
        <h1 class="text-center mb-5">Ajouter un employé</h1>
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
                {{-- Row 1 --}}
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-4">
                            <label class="form-label fw-bold" for="last_name">Nom</label>
                            <input 
                                class="form-control @error('last_name') is-invalid @enderror"
                                value="{{ old('last_name') }}" 
                                type="text" name="last_name" id="last_name" placeholder="Saisissez le nom ici">
                            @error('last_name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-4">
                            <label class="form-label fw-bold" for="first_name">Prénom</label>
                            <input 
                                class="form-control @error('first_name') is-invalid @enderror"
                                value="{{ old('first_name') }}"
                                type="text" name="first_name" id="first_name" placeholder="Saisissez le prénom ici">
                            @error('first_name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                </div>
                {{-- Row 2 --}}
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-4">
                            <label class="form-label fw-bold" for="birth_date">Date de naissance</label>
                            <input
                                class="form-control @error('birth_date') is-invalid @enderror"
                                value="{{ old('birth_date') }}" 
                                type="date" name="birth_date" id="birth_date">
                            @error('birth_date')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-4">
                            <label class="form-label fw-bold" for="sex">Sexe</label>
                            <select
                                class="form-select @error('sex') is-invalid @enderror"
                                name="sex" id="sex">
                                <option value="m" @selected(old('sex') === 'm')>Homme</option>
                                <option value="f" @selected(old('sex') === 'f')>Femme</option>
                            </select>
                            @error('sex')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                </div>
                {{-- Row 3 --}}
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-4">
                            <label class="form-label fw-bold" for="email">Email</label>
                            <input 
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email') }}"
                                type="email" name="email" id="email" placeholder="Saisissez l'email ici">
                            @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-4">
                            <label class="form-label fw-bold" for="phone">Numéro de telephone</label>
                            <input 
                                class="form-control @error('phone') is-invalid @enderror"
                                value="{{ old('phone') }}"
                                type="text" name="phone" id="phone" placeholder="Saisissez le numéro de telephone ici">
                            @error('phone')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                </div>
                {{-- Submit button --}}
                <button class="btn btn-sm btn-success w-100" type="submit">
                    <x-icons.add />
                    Ajouter
                </button>
            </form>
        </div>
    </div>    
@endsection