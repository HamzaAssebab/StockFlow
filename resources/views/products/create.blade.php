
{{-- Utilise le layout principal de l'application. --}}
@extends("layouts.base")

{{-- Définit la section principale de la page. --}}
@section("content")

    {{-- Centre le formulaire et limite sa largeur. --}}
    <div class="container mt-5" style="max-width: 750px;">

        {{-- Affiche le titre de la page. --}}
        <h1 class="text-center mb-5">Ajouter un produit</h1>

        {{-- Fournit un lien pour revenir à la liste des produits. --}}
        <a href="{{ route('products.index') }}" class="btn btn-sm btn-dark">
            {{-- Affiche l'icône de retour du projet. --}}
            <x-icons.back />
            {{-- Texte du lien. --}}
            Retour
        </a>

        {{-- Ajoute une ligne de séparation. --}}
        <hr>

        {{-- Crée le formulaire d'ajout d'un produit. --}}
        <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">

            {{-- Protège le formulaire contre les attaques CSRF. --}}
            @csrf

            {{-- Regroupe le champ de référence. --}}
            <div class="mb-4">
                {{-- Affiche le libellé du champ. --}}
                <label class="form-label fw-bold" for="reference">Référence du produit</label>

                {{-- Permet de saisir la référence du produit. --}}
                <input
                    class="form-control @error('reference') is-invalid @enderror"
                    value="{{ old('reference') }}"
                    type="text"
                    name="reference"
                    id="reference"
                    placeholder="Exemple : PROD-001">

                {{-- Affiche une éventuelle erreur de validation. --}}
                @error('reference')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            {{-- Regroupe le champ du nom. --}}
            <div class="mb-4">
                {{-- Affiche le libellé du champ. --}}
                <label class="form-label fw-bold" for="name">Nom du produit</label>

                {{-- Permet de saisir le nom du produit. --}}
                <input
                    class="form-control @error('name') is-invalid @enderror"
                    value="{{ old('name') }}"
                    type="text"
                    name="name"
                    id="name"
                    placeholder="Saisissez le nom du produit">

                {{-- Affiche une éventuelle erreur de validation. --}}
                @error('name')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            {{-- Regroupe le champ de sélection de la catégorie. --}}
            <div class="mb-4">
                {{-- Affiche le libellé du champ. --}}
                <label class="form-label fw-bold" for="category_id">Catégorie</label>

                {{-- Permet de sélectionner une catégorie existante. --}}
                <select
                    class="form-select @error('category_id') is-invalid @enderror"
                    name="category_id"
                    id="category_id">

                    {{-- Invite l'utilisateur à sélectionner une catégorie. --}}
                    <option value="">-- Sélectionnez une catégorie --</option>

                    {{-- Parcourt les catégories transmises par le contrôleur. --}}
                    @foreach ($categories as $category)
                        {{-- Affiche chaque catégorie disponible. --}}
                        <option
                            value="{{ $category->id }}"
                            {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>

                {{-- Affiche une éventuelle erreur de validation. --}}
                @error('category_id')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            {{-- Regroupe le champ de sélection du fournisseur. --}}
            <div class="mb-4">
                {{-- Affiche le libellé du champ. --}}
                <label class="form-label fw-bold" for="supplier_id">Fournisseur (facultatif)</label>

                {{-- Permet de sélectionner un fournisseur existant. --}}
                <select
                    class="form-select @error('supplier_id') is-invalid @enderror"
                    name="supplier_id"
                    id="supplier_id">

                    {{-- Indique que le fournisseur est facultatif. --}}
                    <option value="">-- Aucun fournisseur --</option>

                    {{-- Parcourt les fournisseurs transmis par le contrôleur. --}}
                    @foreach ($suppliers as $supplier)
                        {{-- Affiche chaque fournisseur disponible. --}}
                        <option
                            value="{{ $supplier->id }}"
                            {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
                            {{ $supplier->name }}
                        </option>
                    @endforeach
                </select>

                {{-- Affiche une éventuelle erreur de validation. --}}
                @error('supplier_id')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            {{-- Regroupe le champ de description. --}}
            <div class="mb-4">
                {{-- Affiche le libellé du champ. --}}
                <label class="form-label fw-bold" for="description">Description (facultatif)</label>

                {{-- Permet de saisir une description sur plusieurs lignes. --}}
                <textarea
                    class="form-control @error('description') is-invalid @enderror"
                    name="description"
                    id="description"
                    rows="4"
                    placeholder="Décrivez brièvement le produit">{{ old('description') }}</textarea>

                {{-- Affiche une éventuelle erreur de validation. --}}
                @error('description')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            {{-- Regroupe le champ de sélection de l'image. --}}
            <div class="mb-4">
                {{-- Affiche le libellé du champ. --}}
                <label class="form-label fw-bold" for="image">Image (facultatif)</label>

                {{-- Permet de sélectionner une image depuis l'ordinateur. --}}
                <input
                    class="form-control @error('image') is-invalid @enderror"
                    type="file"
                    name="image"
                    id="image"
                    accept=".jpg,.jpeg,.png,.webp">

                {{-- Affiche une éventuelle erreur de validation. --}}
                @error('image')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror

                {{-- Indique les formats et la taille acceptés. --}}
                <small class="text-muted">Formats autorisés : JPG, JPEG, PNG et WEBP. Taille maximale : 2 Mo.</small>
            </div>

            {{-- Regroupe le champ du prix de base. --}}
            <div class="mb-4">
                {{-- Affiche le libellé du champ. --}}
                <label class="form-label fw-bold" for="base_price">Prix unitaire (MAD)</label>

                {{-- Permet de saisir le prix du produit. --}}
                <input
                    class="form-control @error('base_price') is-invalid @enderror"
                    value="{{ old('base_price', 0) }}"
                    type="number"
                    name="base_price"
                    id="base_price"
                    min="0"
                    step="0.01">

                {{-- Affiche une éventuelle erreur de validation. --}}
                @error('base_price')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            {{-- Regroupe le champ de quantité initiale. --}}
            <div class="mb-4">
                {{-- Affiche le libellé du champ. --}}
                <label class="form-label fw-bold" for="quantity">Quantité initiale</label>

                {{-- Permet de saisir la quantité de départ du produit. --}}
                <input
                    class="form-control @error('quantity') is-invalid @enderror"
                    value="{{ old('quantity', 0) }}"
                    type="number"
                    name="quantity"
                    id="quantity"
                    min="0"
                    step="1">

                {{-- Affiche une éventuelle erreur de validation. --}}
                @error('quantity')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            {{-- Regroupe le champ du seuil minimum. --}}
            <div class="mb-4">
                {{-- Affiche le libellé du champ. --}}
                <label class="form-label fw-bold" for="min_threshold">Seuil minimum de stock</label>

                {{-- Permet de définir la quantité minimale souhaitée. --}}
                <input
                    class="form-control @error('min_threshold') is-invalid @enderror"
                    value="{{ old('min_threshold', 0) }}"
                    type="number"
                    name="min_threshold"
                    id="min_threshold"
                    min="0"
                    step="1">

                {{-- Affiche une éventuelle erreur de validation. --}}
                @error('min_threshold')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            {{-- Crée le bouton de soumission du formulaire. --}}
            <button class="btn btn-success w-100" type="submit">
                {{-- Affiche l'icône d'ajout du projet. --}}
                <x-icons.add />
                {{-- Texte du bouton. --}}
                Ajouter le produit
            </button>

        {{-- Termine le formulaire. --}}
        </form>

    {{-- Termine le conteneur principal. --}}
    </div>

{{-- Termine la section content. --}}
@endsection
