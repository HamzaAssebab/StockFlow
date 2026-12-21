@extends("layouts.base")
@section("content")
    <div class="container mt-5" >
        <h1 class="text-center mb-5">Liste des Fournisseurs</h1>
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
        <div class="d-flex gap-2 mb-4">
            <a href="{{ route('suppliers.create') }}" class="btn btn-outline-primary">
                <x-icons.add /> Ajouter un fournisseur
            </a>
            <a href="{{ route('suppliers.trashed') }}" class="btn btn-outline-secondary">
                <x-icons.archive /> Fournisseurs supprimés
            </a>
        </div>
        <hr />
        <div class="table-responsive">
            <table class="table table-striped table-hover text-center">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Adresse</th>
                        <th>Email</th>
                        <th>Téléphone</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($suppliers as $supplier)
                        <tr>
                            <td>{{ $supplier->id }}</td>
                            <td>{{ $supplier->name }}</td>
                            <td>{{ $supplier->address ?? "__" }}</td>
                            <td>{{ $supplier->email ?? "__" }}</td>
                            <td>{{ $supplier->phone ?? "__" }}</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('suppliers.edit', $supplier) }}" class="btn btn-sm btn-outline-secondary">
                                    <x-icons.edit /> Modifier
                                </a>

                                <form action="{{ route('suppliers.destroy', $supplier) }}" method="POST" class="d-inline"
                                    onsubmit="return confirm('Supprimer ce fournisseur ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <x-icons.trash /> Supprimer
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6"
                                class="text-center text-muted">
                                Aucun fournisseur trouvé
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection