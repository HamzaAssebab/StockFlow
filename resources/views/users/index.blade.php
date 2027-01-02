@extends("layouts.base")
@section("content")
    <div class="container mt-5">
        <h1 class="text-center mb-5">Liste des utilisateurs</h1>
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
            <a href="{{ route('users.create') }}" class="btn btn-sm btn-success">
                <x-icons.add />
                Nouveau
            </a>
            <a href="{{ route('users.trashed') }}" class="btn btn-sm btn-secondary">
                <x-icons.archive />
                Utilisateurs supprimés
            </a>
        </div>
        <hr>
        <div class="table-responsive">
            <table class="table table-striped table-hover text-center align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Email</th>
                        <th>Téléphone</th>
                        <th>Rôle</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr class="text-center">
                            <td>{{ $user->id }}</td>
                            <td class="cell-truncate" title="{{ $user->last_name }}">{{ $user->last_name }}</td>
                            <td class="cell-truncate" title="{{ $user->first_name }}">{{ $user->first_name }}</td>
                            <td class="cell-truncate cell-truncate-lg" title="{{ $user->email }}">{{ $user->email }}</td>
                            <td>{{ $user->phone }}</td>
                            <td><span class="badge badge-even w-100 {{ $user->role->badgeClass() }}">{{ $user->role->label() }}</span></td>
                            <td>
                                @if ($user->is_active)
                                    <span class="badge badge-even badge-light-green">Actif</span>
                                @else
                                    <span class="badge badge-even badge-light-gray">Inactif</span>
                                @endif
                            </td>
                            <td class="">
                                <a href="{{ route('users.show', $user) }}" class="btn btn-sm btn-dark">
                                    <x-icons.eye />
                                </a>
                                <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-secondary">
                                    <x-icons.edit />
                                </a>
                                <form action="{{ route('users.destroy', $user) }}" method="POST" class="d-inline"
                                    onsubmit="return confirm('Supprimer cet utilisateur ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <x-icons.trash />
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted">Aucun utilisateur trouvé</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $users->links() }}
    </div>
@endsection
