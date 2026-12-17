@extends("layouts.base")
@section("content")
    <div class="container mt-5" style="max-width: 650px;">
        <h1 class="text-center mb-5">Ajouter un fournisseur</h1>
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
        <a href="{{ route('suppliers.index') }}" class="btn btn-sm btn-dark">
            <x-icons.back />
            Retour
        </a>
        <hr>
        <div>
            <form method="POST" action="{{ route("suppliers.store") }}">
                @method("POST")
                @csrf
                {{-- Name --}}
                <div class="mb-4">
                    <label class="form-label fw-bold" for="name">Nom de fournisseur</label>
                    <input 
                        class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name') }}" 
                        type="text" name="name" id="name" placeholder="Saisissez le nom de fournisseur ici">
                    @error('name')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
                {{-- Address --}}
                <div class="mb-4">
                    <label class="form-label fw-bold" for="address">Adresse (facultatif)</label>
                    <input 
                        class="form-control @error('address') is-invalid @enderror"
                        value="{{ old('address') }}" 
                        type="text" name="address" id="address" placeholder="Saisissez l'adresse de fournisseur ici">
                    @error('address')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
                {{-- Email --}}
                <div class="mb-4">
                    <label class="form-label fw-bold" for="email">E-mail (facultatif)</label>
                    <input 
                        class="form-control @error('email') is-invalid @enderror"
                        value="{{ old('email') }}" 
                        type="text" name="email" id="email" placeholder="Saisissez l'email de fournisseur ici">
                    @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
                {{-- Phone --}}
                <div class="mb-4">
                    <label class="form-label fw-bold" for="phone">Téléphone (facultatif)</label>
                    <input 
                        class="form-control @error('phone') is-invalid @enderror"
                        value="{{ old('phone') }}" 
                        type="text" name="phone" id="phone" placeholder="Saisissez le numéro de téléphone du fournisseur ici">
                    @error('phone')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
                {{-- Submit button --}}
                <button class="btn btn-success w-100" type="submit">
                    <x-icons.add />
                    Ajouter
                </button>
            </form>
        </div>
    </div>
@endsection