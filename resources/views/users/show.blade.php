@extends("layouts.base")
@section("content")
    <div class="container mt-5" style="max-width: 900px;">
        <h1 class="text-center mb-5">{{ $user->last_name }} {{ $user->first_name }}</h1>
        <div class="d-flex justify-content-between">
            <a href="{{ route('users.index') }}" class="btn btn-sm btn-dark">
                <x-icons.back />
                Retour
            </a>
            <div>
                <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-outline-secondary">
                    <x-icons.edit /> Modifier
                </a>

                <form action="{{ route('users.destroy', $user) }}" method="POST" class="d-inline"
                    onsubmit="return confirm('Supprimer cet utilisateur ?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger">
                        <x-icons.trash /> Supprimer
                    </button>
                </form>
            </div>
        </div>
        <hr>
        <div class="card mb-4">
            <div class="card-body">
                <h6 class="mb-3">Informations</h6>
                <div class="row g-3">
                    <div class="col-md-6"><strong>Email :</strong> {{ $user->email }}</div>
                    <div class="col-md-6"><strong>Téléphone :</strong> {{ $user->phone }}</div>
                    <div class="col-md-6"><strong>Date de naissance :</strong> {{ $user->birth_date->format('d/m/Y') }}</div>
                    <div class="col-md-6"><strong>Sexe :</strong> {{ $user->sex->label() }}</div>
                    <div class="col-md-6"><strong>Rôle :</strong> <span class="badge text-bg-primary">{{ $user->role->label() }}</span></div>
                    <div class="col-md-6">
                        <strong>Statut :</strong>
                        @if ($user->is_active)
                            <span class="badge text-bg-success">Actif</span>
                        @else
                            <span class="badge text-bg-secondary">Inactif</span>
                        @endif
                    </div>
                    <div class="col-md-6"><strong>Ajouté le :</strong> {{ $user->created_at->format('d/m/Y') }}</div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <h6 class="mb-3">Activité</h6>
                <div class="row g-3">
                    <div class="col-md-4"><strong>Commandes :</strong> {{ $user->orders_count }}</div>
                    <div class="col-md-4"><strong>Mouvements de stock :</strong> {{ $user->stock_movements_count }}</div>
                    <div class="col-md-4"><strong>Alertes résolues :</strong> {{ $user->resolved_alerts_count }}</div>
                </div>
            </div>
        </div>
    </div>
@endsection
