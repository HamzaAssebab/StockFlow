
{{-- Utilise le layout principal de l'application. --}}
@extends("layouts.base")

{{-- Définit la section qui sera injectée dans le layout. --}}
@section("content")

    {{-- Centre le contenu et ajoute une marge supérieure. --}}
    <div class="container mt-5">

        {{-- Affiche le titre de la page. --}}
        <h1 class="text-center mb-5">Liste des produits</h1>

        {{-- Vérifie si un message de succès est présent dans la session. --}}
        @session('success')
            {{-- Affiche le message de succès. --}}
            <x-alert type="success">
                {{ session('success') }}
            </x-alert>
        @endsession

        {{-- Vérifie si un avertissement est présent dans la session. --}}
        @session('warning')
            {{-- Affiche l'avertissement. --}}
            <x-alert type="warning">
                {{ session('warning') }}
            </x-alert>
        @endsession

        {{-- Vérifie si un message d'échec est présent dans la session. --}}
        @session('failure')
            {{-- Affiche le message d'échec. --}}
            <x-alert type="danger">
                {{ session('failure') }}
            </x-alert>
        @endsession

        {{-- Fournit un lien vers le formulaire de création d'un produit. --}}
        <a href="{{ route('products.create') }}" class="btn btn-sm btn-success">
            {{-- Affiche l'icône d'ajout du projet. --}}
            <x-icons.add />
            {{-- Indique l'action proposée. --}}
            Produit
        </a>

        {{-- Ajoute une ligne de séparation. --}}
        <hr />

        {{-- Permet au tableau de défiler horizontalement sur les petits écrans. --}}
        <div class="table-responsive">

            {{-- Affiche les produits sous forme de tableau Bootstrap. --}}
            <table class="table table-striped table-hover text-center align-middle">

                {{-- Définit l'en-tête du tableau. --}}
                <thead>
                    <tr>
                        {{-- Affiche les différentes colonnes. --}}
                        <th>ID</th>
                        <th>Image</th>
                        <th>Référence</th>
                        <th>Nom</th>
                        <th>Catégorie</th>
                        <th>Fournisseur</th>
                        <th>Prix unitaire</th>
                        <th>Quantité</th>
                        <th>Seuil minimum</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                {{-- Commence le corps du tableau. --}}
                <tbody>

                    {{-- Parcourt les produits transmis par le contrôleur. --}}
                    @forelse ($products as $product)

                        {{-- Crée une ligne pour chaque produit. --}}
                        <tr>
                            {{-- Affiche l'identifiant du produit. --}}
                            <td>{{ $product->id }}</td>

                            {{-- Affiche l'image du produit si elle existe. --}}
                            <td>
                                @if ($product->image)
                                    {{-- Charge l'image depuis le stockage public. --}}
                                    <img
                                        src="{{ asset('storage/' . $product->image) }}"
                                        alt="Image du produit"
                                        width="60"
                                        height="60"
                                        style="object-fit: cover;">
                                @else
                                    {{-- Indique qu'aucune image n'est disponible. --}}
                                    __
                                @endif
                            </td>

                            {{-- Affiche la référence du produit. --}}
                            <td>{{ $product->reference }}</td>

                            {{-- Affiche le nom du produit. --}}
                            <td>{{ $product->name }}</td>

                            {{-- Affiche le nom de la catégorie associée. --}}
                            <td>{{ $product->category->name ?? '__' }}</td>

                            {{-- Affiche le nom du fournisseur ou deux tirets. --}}
                            <td>{{ $product->supplier->name ?? '__' }}</td>

                            {{-- Affiche le prix avec deux chiffres après la virgule. --}}
                            <td>{{ number_format($product->base_price, 2, ',', ' ') }}</td>

                            {{-- Affiche la quantité disponible. --}}
                            <td>{{ $product->quantity }}</td>

                            {{-- Affiche le seuil minimum de stock. --}}
                            <td>{{ $product->min_threshold }}</td>

                            {{-- Regroupe les actions de modification et de suppression. --}}
                            <td>
                                {{-- Fournit un lien vers le formulaire de modification. --}}
                                <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-secondary">
                                    {{-- Affiche l'icône de modification. --}}
                                    <x-icons.edit />
                                </a>

                                {{-- Crée un formulaire pour supprimer le produit. --}}
                                <form
                                    action="{{ route('products.destroy', $product) }}"
                                    method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('Voulez-vous vraiment supprimer ce produit ?');">

                                    {{-- Ajoute le jeton de sécurité CSRF. --}}
                                    @csrf

                                    {{-- Transforme la requête POST en requête DELETE. --}}
                                    @method('DELETE')

                                    {{-- Déclenche la suppression lors du clic. --}}
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        {{-- Affiche l'icône de suppression. --}}
                                        <x-icons.trash />
                                    </button>
                                </form>
                            </td>
                        </tr>

                    {{-- Affiche ce bloc si aucun produit n'est disponible. --}}
                    @empty
                        <tr>
                            {{-- Fusionne les dix colonnes pour afficher le message. --}}
                            <td colspan="10" class="text-center text-muted">
                                Aucun produit trouvé.
                            </td>
                        </tr>
                    @endforelse

                {{-- Termine le corps du tableau. --}}
                </tbody>

            {{-- Termine le tableau. --}}
            </table>
        </div>

        {{-- Affiche les liens de navigation entre les pages de résultats. --}}
        <div class="d-flex justify-content-center">
            {{ $products->links() }}
        </div>

    {{-- Termine le conteneur principal. --}}
    </div>

{{-- Termine la section content. --}}
@endsection
