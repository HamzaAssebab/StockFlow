
{{-- Utilise le layout principal de l'application. --}}
@extends("layouts.base")

{{-- Définit la section principale de la page. --}}
@section("content")

    {{-- Centre le formulaire et limite sa largeur. --}}
    <div class="container mt-5" style="max-width: 650px;">

        {{-- Affiche le titre de la page. --}}
        <h1 class="text-center mb-5">Modifier une catégorie</h1>

        {{-- Fournit un lien pour revenir à la liste des catégories. --}}
        <a href="{{ route('categories.index') }}" class="btn btn-sm btn-dark">

            {{-- Affiche l'icône de retour. --}}
            <x-icons.back />

            {{-- Texte du lien de retour. --}}
            Retour

        {{-- Termine le lien de retour. --}}
        </a>

        {{-- Ajoute une ligne de séparation. --}}
        <hr>

        {{-- Crée le formulaire de modification de la catégorie. --}}
        <form method="POST" action="{{ route('categories.update', $category) }}" enctype="multipart/form-data">

            {{-- Protège le formulaire contre les attaques CSRF. --}}
            @csrf

            {{-- Indique à Laravel que le formulaire utilise la méthode PUT. --}}
            @method('PUT')

            {{-- Regroupe le champ du nom de la catégorie. --}}
            <div class="mb-4">

                {{-- Affiche le libellé du champ nom. --}}
                <label class="form-label fw-bold" for="name">Nom de la catégorie</label>

                {{-- Permet de modifier le nom de la catégorie. --}}
                <input
                    class="form-control @error('name') is-invalid @enderror"
                    value="{{ old('name', $category->name) }}"
                    type="text"
                    name="name"
                    id="name"
                    placeholder="Saisissez le nom de la catégorie">

                {{-- Vérifie si une erreur concerne le nom. --}}
                @error('name')

                    {{-- Affiche le message d'erreur correspondant. --}}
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

                {{-- Permet de modifier la description de la catégorie. --}}
                <textarea
                    class="form-control @error('description') is-invalid @enderror"
                    name="description"
                    id="description"
                    rows="4"
                    placeholder="Décrivez brièvement la catégorie">{{ old('description', $category->description) }}</textarea>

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

            {{-- Regroupe l'affichage de l'image actuelle et le choix d'une nouvelle image. --}}
            <div class="mb-4">

                {{-- Affiche le libellé du champ image. --}}
                <label class="form-label fw-bold" for="image">Image de la catégorie</label>

                {{-- Vérifie si une image est déjà enregistrée. --}}
                @if ($category->image)

                    {{-- Affiche un texte pour identifier l'image actuelle. --}}
                    <p class="text-muted">Image actuelle :</p>

                    {{-- Affiche l'image actuellement associée à la catégorie. --}}
                    <img
                        src="{{ asset('storage/' . $category->image) }}"
                        alt="Image actuelle de la catégorie"
                        width="100"
                        height="100"
                        style="object-fit: cover;">

                {{-- Termine la condition concernant l'image actuelle. --}}
                @endif

                {{-- Permet de sélectionner une nouvelle image sans imposer son remplacement. --}}
                <input
                    class="form-control mt-3 @error('image') is-invalid @enderror"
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

                {{-- Explique le fonctionnement du remplacement de l'image. --}}
                <small class="text-muted">Laissez ce champ vide pour conserver l'image actuelle. Formats acceptés : JPG, JPEG, PNG et WEBP. Taille maximale : 2 Mo.</small>

            {{-- Termine le bloc de l'image. --}}
            </div>

            {{-- Crée le bouton de soumission du formulaire. --}}
            <button class="btn btn-success w-100" type="submit">

                {{-- Affiche l'icône de modification. --}}
                <x-icons.edit />

                {{-- Texte du bouton. --}}
                Modifier la catégorie

            {{-- Termine le bouton. --}}
            </button>

        {{-- Termine le formulaire. --}}
        </form>

    {{-- Termine le conteneur principal. --}}
    </div>

{{-- Termine la section content. --}}
@endsection
