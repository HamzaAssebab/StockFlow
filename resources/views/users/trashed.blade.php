@extends("layouts.base")
@section("content")
    <div class="container mt-5">
        <h1 class="text-center mb-5">Utilisateurs supprimés</h1>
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
                        <th>Supprimé le</th>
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
                            <td>{{ $user->deleted_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <form action="{{ route('users.restore', $user) }}" method="POST" class="d-inline"
                                    onsubmit="return confirm('Restaurer cet utilisateur ?');">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-success" title="Restaurer" aria-label="Restaurer">
                                        <x-icons.rotate />
                                    </button>
                                </form>
                                @if ($user->orders_exists || $user->stock_movements_exists)
                                    {{-- The title is on the span because a disabled button shows no tooltip --}}
                                    <span class="d-inline-block"
                                        title="Suppression définitive impossible : cet utilisateur est lié à des commandes ou à des mouvements de stock.">
                                        <button type="button" class="btn btn-sm btn-danger" aria-label="Supprimer définitivement" disabled>
                                            <x-icons.trash />
                                        </button>
                                    </span>
                                @else
                                    <form action="{{ route('users.force-delete', $user) }}" method="POST" class="d-inline"
                                        onsubmit="return confirm('Supprimer définitivement cet utilisateur ? Cette action est irréversible.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Supprimer définitivement" aria-label="Supprimer définitivement">
                                            <x-icons.trash />
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted">Aucun utilisateur supprimé</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $users->links() }}
    </div>
@endsection
