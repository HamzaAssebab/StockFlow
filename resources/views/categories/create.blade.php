
{{-- Utilise le layout principal de l'application. --}}
@extends("layouts.base")

{{-- Définit la section principale de la page. --}}
@section("content")

    {{-- Centre le formulaire et limite sa largeur. --}}
    <div class="container mt-5" style="max-width: 650px;">

        {{-- Affiche le titre de la page. --}}
        <h1 class="text-center mb-5">Ajouter une catégorie</h1>

        {{-- Affiche un lien pour revenir à la liste des catégories. --}}
        <a href="{{ route('categories.index') }}" class="btn btn-sm btn-dark">

            {{-- Affiche l'icône de retour utilisée dans le projet. --}}
            <x-icons.back />

            {{-- Texte du lien de retour. --}}
            Retour
        </a>

        {{-- Ajoute une ligne de séparation. --}}
        <hr>

        {{-- Crée le formulaire d'ajout d'une catégorie. --}}
        <form method="POST" action="{{ route('categories.store') }}" enctype="multipart/form-data">

            {{-- Protège le formulaire contre les attaques CSRF. --}}
            @csrf

            {{-- Regroupe le champ du nom de la catégorie. --}}
            <div class="mb-4">

                {{-- Affiche le libellé du champ nom. --}}
                <label class="form-label fw-bold" for="name">Nom de la catégorie</label>

                {{-- Permet de saisir le nom de la catégorie. --}}
                <input
                    class="form-control @error('name') is-invalid @enderror"
                    value="{{ old('name') }}"
                    type="text"
                    name="name"
                    id="name"
                    placeholder="Saisissez le nom de la catégorie">

                {{-- Vérifie si une erreur concerne le champ name. --}}
                @error('name')

                    {{-- Affiche le message d'erreur de validation. --}}
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>

                {{-- Termine la condition de validation. --}}
                @enderror

            {{-- Termine le bloc du nom. --}}
            </div>

            {{-- Regroupe le champ de description. --}}
            <div class="mb-4">

                {{-- Affiche le libellé de la description. --}}
                <label class="form-label fw-bold" for="description">Description (facultatif)</label>

                {{-- Permet de saisir une description sur plusieurs lignes. --}}
                <textarea
                    class="form-control @error('description') is-invalid @enderror"
                    name="description"
                    id="description"
                    rows="4"
                    placeholder="Décrivez brièvement la catégorie">{{ old('description') }}</textarea>

                {{-- Vérifie si une erreur concerne la description. --}}
                @error('description')

                    {{-- Affiche le message d'erreur correspondant. --}}
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>

                {{-- Termine la condition de validation. --}}
                @enderror

            {{-- Termine le bloc de description. --}}
            </div>

            {{-- Regroupe le champ de sélection de l'image. --}}
            <div class="mb-4">

                {{-- Affiche le libellé du champ image. --}}
                <label class="form-label fw-bold" for="image">Image (facultatif)</label>

                {{-- Permet de sélectionner une image depuis l'ordinateur. --}}
                <input
                    class="form-control @error('image') is-invalid @enderror"
                    type="file"
                    name="image"
                    id="image"
                    accept=".jpg,.jpeg,.png,.webp">

                {{-- Vérifie si une erreur concerne l'image. --}}
                @error('image')

                    {{-- Affiche le message d'erreur correspondant. --}}
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>

                {{-- Termine la condition de validation. --}}
                @enderror

                {{-- Indique les formats et la taille acceptés. --}}
                <small class="text-muted">Formats autorisés : JPG, JPEG, PNG et WEBP. Taille maximale : 2 Mo.</small>

            {{-- Termine le bloc de l'image. --}}
            </div>

            {{-- Crée le bouton de soumission du formulaire. --}}
            <button class="btn btn-success w-100" type="submit">

                {{-- Affiche l'icône d'ajout. --}}
                <x-icons.add />

                {{-- Texte du bouton. --}}
                Ajouter la catégorie

            {{-- Termine le bouton. --}}
            </button>

        {{-- Termine le formulaire. --}}
        </form>

    {{-- Termine le conteneur principal. --}}
    </div>

{{-- Termine la section content. --}}
@endsection
