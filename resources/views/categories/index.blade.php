
{{-- Utilise le layout principal de l'application. --}}
@extends("layouts.base")

{{-- Définit la section qui sera injectée dans le layout. --}}
@section("content")

    {{-- Centre le contenu et ajoute une marge supérieure. --}}
    <div class="container mt-5">

        {{-- Affiche le titre de la page. --}}
        <h1 class="text-center mb-5">Liste des catégories</h1>

        {{-- Vérifie si un message de succès est présent dans la session. --}}
        @session('success')
            {{-- Affiche le message de succès avec le composant d'alerte. --}}
            <x-alert type="success">
                {{ session('success') }}
            </x-alert>
        @endsession

        {{-- Vérifie si un avertissement est présent dans la session. --}}
        @session('warning')
            {{-- Affiche l'avertissement avec le composant d'alerte. --}}
            <x-alert type="warning">
                {{ session('warning') }}
            </x-alert>
        @endsession

        {{-- Vérifie si un message d'échec est présent dans la session. --}}
        @session('failure')
            {{-- Affiche le message d'échec avec le composant d'alerte. --}}
            <x-alert type="danger">
                {{ session('failure') }}
            </x-alert>
        @endsession

        {{-- Fournit un lien vers le formulaire de création. --}}
        <a href="{{ route('categories.create') }}" class="btn btn-sm btn-success">
            {{-- Affiche l'icône d'ajout déjà utilisée dans le projet. --}}
            <x-icons.add />
            {{-- Indique l'action proposée par le bouton. --}}
            Catégorie
        </a>

        {{-- Ajoute une ligne de séparation. --}}
        <hr />

        {{-- Permet au tableau de défiler horizontalement sur les petits écrans. --}}
        <div class="table-responsive">

            {{-- Affiche les catégories sous forme de tableau Bootstrap. --}}
            <table class="table table-striped table-hover text-center">

                {{-- Définit l'en-tête du tableau. --}}
                <thead>
                    {{-- Commence la ligne d'en-tête. --}}
                    <tr>
                        {{-- Affiche la colonne de l'identifiant. --}}
                        <th>ID</th>
                        {{-- Affiche la colonne du nom. --}}
                        <th>Nom</th>
                        {{-- Affiche la colonne de la description. --}}
                        <th>Description</th>
                        {{-- Affiche la colonne de l'image. --}}
                        <th>Image</th>
                        {{-- Affiche la colonne des actions. --}}
                        <th>Actions</th>
                    {{-- Termine la ligne d'en-tête. --}}
                    </tr>
                {{-- Termine l'en-tête du tableau. --}}
                </thead>

                {{-- Commence le corps du tableau. --}}
                <tbody>

                    {{-- Parcourt les catégories transmises par le contrôleur. --}}
                    @forelse ($categories as $category)

                        {{-- Crée une ligne pour chaque catégorie. --}}
                        <tr>
                            {{-- Affiche l'identifiant de la catégorie. --}}
                            <td>{{ $category->id }}</td>

                            {{-- Affiche le nom de la catégorie. --}}
                            <td>{{ $category->name }}</td>

                            {{-- Affiche la description ou deux tirets si elle est vide. --}}
                            <td>{{ $category->description ?? '__' }}</td>

                            {{-- Vérifie si une image est associée à la catégorie. --}}
                            <td>
                                @if ($category->image)
                                    {{-- Affiche l'image enregistrée dans le stockage public. --}}
                                    <img src="{{ asset('storage/' . $category->image) }}" alt="Image de catégorie" width="60" height="60" style="object-fit: cover;">
                                @else
                                    {{-- Affiche un texte si aucune image n'est disponible. --}}
                                    __
                                @endif
                            </td>

                            {{-- Regroupe les actions de modification et de suppression. --}}
                            <td>
                                {{-- Fournit un lien vers le formulaire de modification. --}}
                                <a href="{{ route('categories.edit', $category) }}" class="btn btn-sm btn-secondary">
                                    {{-- Affiche l'icône de modification. --}}
                                    <x-icons.edit />
                                {{-- Termine le lien de modification. --}}
                                </a>

                                {{-- Crée un formulaire pour supprimer la catégorie. --}}
                                <form action="{{ route('categories.destroy', $category) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer cette catégorie ?');">
                                    {{-- Ajoute le jeton de sécurité CSRF. --}}
                                    @csrf
                                    {{-- Transforme la requête POST en requête DELETE. --}}
                                    @method('DELETE')

                                    {{-- Déclenche la suppression lors du clic. --}}
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        {{-- Affiche l'icône de suppression. --}}
                                        <x-icons.trash />
                                    {{-- Termine le bouton. --}}
                                    </button>
                                {{-- Termine le formulaire de suppression. --}}
                                </form>
                            {{-- Termine la colonne des actions. --}}
                            </td>
                        {{-- Termine la ligne de la catégorie. --}}
                        </tr>

                    {{-- Exécute ce bloc si aucune catégorie n'a été trouvée. --}}
                    @empty
                        {{-- Affiche une ligne indiquant que la liste est vide. --}}
                        <tr>
                            {{-- Fusionne les cinq colonnes pour afficher le message. --}}
                            <td colspan="5" class="text-center text-muted">
                                {{-- Informe l'utilisateur qu'aucune catégorie n'existe. --}}
                                Aucune catégorie trouvée.
                            {{-- Termine la cellule du message. --}}
                            </td>
                        {{-- Termine la ligne vide. --}}
                        </tr>
                    {{-- Termine la boucle conditionnelle. --}}
                    @endforelse

                {{-- Termine le corps du tableau. --}}
                </tbody>

            {{-- Termine le tableau. --}}
            </table>

        {{-- Termine le conteneur responsive. --}}
        </div>

    {{-- Termine le conteneur principal. --}}
    </div>

{{-- Termine la section content. --}}
@endsection
