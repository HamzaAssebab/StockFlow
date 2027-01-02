@extends("layouts.base")
@section("content")
    <div class="container mt-5" style="max-width: 900px;">
        <h1 class="text-center mb-5">Détails de l'utilisateur</h1>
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
        <div class="d-flex flex-column flex-md-row gap-2">
            <a href="{{ route('users.index') }}" class="btn btn-sm btn-dark">
                <x-icons.back />
                Retour
            </a>
            <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-secondary">
                <x-icons.edit />
                Modifier
            </a>
            <button type="button" class="btn btn-sm btn-steel" data-bs-toggle="modal" data-bs-target="#roleModal">
                <x-icons.user-tag />
                Changer le rôle
            </button>
            <form method="POST" action="{{ route('users.toggle-status', $user) }}"
                onsubmit="return confirm('{{ $user->is_active ? 'Désactiver' : 'Activer' }} cet utilisateur ?');">
                @csrf
                @method('PATCH')
                @if ($user->is_active)
                    <button type="submit" class="btn btn-sm btn-warning w-100">
                        <x-icons.user-slash />
                        Désactiver
                    </button>
                @else
                    <button type="submit" class="btn btn-sm btn-success w-100">
                        <x-icons.user-check />
                        Activer
                    </button>
                @endif
            </form>
            <form method="POST" action="{{ route('users.destroy', $user) }}"
                onsubmit="return confirm('Supprimer cet utilisateur ?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-danger w-100">
                    <x-icons.trash />
                    Supprimer
                </button>
            </form>
        </div>
        <hr>
        <table class="table">
            <tbody>
                <tr>
                    <th>Nom</th>
                    <td class="text-wrap text-break">{{ $user->last_name }}</td>
                </tr>
                <tr>
                    <th>Prénom</th>
                    <td class="text-wrap text-break">{{ $user->first_name }}</td>
                </tr>
                <tr>
                    <th>Date de naissance</th>
                    <td>{{ $user->birth_date->format('d/m/Y') }}</td>
                </tr>
                <tr>
                    <th>Âge</th>
                    <td>{{ $user->age }} ans</td>
                </tr>
                <tr>
                    <th>Sexe</th>
                    <td><span class="badge badge-even {{ $user->sex->badgeClass() }}">{{ $user->sex->label() }}</span></td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td class="text-wrap text-break">{{ $user->email }}</td>
                </tr>
                <tr>
                    <th>Téléphone</th>
                    <td>{{ $user->phone }}</td>
                </tr>
                <tr>
                    <th>Rôle</th>
                    <td><span class="badge badge-even {{ $user->role->badgeClass() }}">{{ $user->role->label() }}</span></td>
                </tr>
                <tr>
                    <th>Statut</th>
                    <td>
                        @if ($user->is_active)
                            <span class="badge badge-even badge-light-green">Actif</span>
                        @else
                            <span class="badge badge-even badge-light-gray">Inactif</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Ajouté le</th>
                    <td>{{ $user->created_at->format('d/m/Y à H:i:s') }}</td>
                </tr>
            </tbody>
        </table>

        {{-- Change role modal (reopened on load when the form has an error) --}}
        <div class="modal fade" id="roleModal" tabindex="-1" aria-labelledby="roleModalLabel" aria-hidden="true"
            @error('role') data-show-on-load @enderror>
            <div class="modal-dialog modal-dialog-centered">
                <form class="modal-content" method="POST" action="{{ route('users.update-role', $user) }}">
                    @csrf
                    @method('PATCH')
                    <div class="modal-header">
                        <h2 class="modal-title fs-5" id="roleModalLabel">Changer le rôle</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                    </div>
                    <div class="modal-body">
                        <label class="form-label fw-bold" for="role">Rôle</label>
                        <select class="form-select @error('role') is-invalid @enderror" name="role" id="role">
                            @foreach ($roles as $role)
                                <option value="{{ $role->value }}" @selected($role === $user->role)>{{ $role->label() }}</option>
                            @endforeach
                        </select>
                        @error('role')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-sm btn-dark" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-sm btn-success">
                            <x-icons.save />
                            Enregistrer
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
