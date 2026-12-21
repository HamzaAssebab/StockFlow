@extends("layouts.base")
@section("content")

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Fournisseurs supprimés</h1>
        <a href="{{ route('suppliers.index') }}" class="btn btn-outline-secondary">
            <x-icons.back /> Retour à la liste
        </a>
    </div>

    @if($suppliers->isEmpty())
        <div class="alert alert-info">Aucun fournisseur supprimé.</div>
    @else
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Téléphone</th>
                    <th>Supprimé le</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($suppliers as $supplier)
                    <tr>
                        <td>{{ $supplier->name }}</td>
                        <td>{{ $supplier->email ?? '—' }}</td>
                        <td>{{ $supplier->phone ?? '—' }}</td>
                        <td>{{ $supplier->deleted_at->format('d/m/Y') }}</td>
                        <td class="text-end text-nowrap">
                            <form action="{{ route('suppliers.restore', $supplier->id) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Restaurer ce fournisseur ?');">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-outline-success">
                                    <x-icons.rotate /> Restaurer
                                </button>
                            </form>

                            @php $blocked = $supplier->orders_count > 0; @endphp

                            <span class="d-inline-block"
                                @if($blocked) title="Ce fournisseur a {{ $supplier->orders_count }} commande(s) : il peut être restauré, mais pas supprimé définitivement." @endif>
                                <form action="{{ route('suppliers.force-delete', $supplier->id) }}" method="POST" class="d-inline"
                                    onsubmit="return confirm('Supprimer définitivement ce fournisseur ? Cette action est irréversible.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger"
                                        @disabled($blocked)
                                        @if($blocked) style="pointer-events: none;" @endif>
                                        <x-icons.trash /> Supprimer définitivement
                                    </button>
                                </form>
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection