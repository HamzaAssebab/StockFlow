
{{-- Utilise le layout principal de l'application. --}}
@extends("layouts.base")

{{-- Définit la section principale de la page. --}}
@section("content")

    {{-- Centre le formulaire et limite sa largeur. --}}
    <div class="container mt-5" style="max-width: 750px;">

        {{-- Affiche le titre de la page. --}}
        <h1 class="text-center mb-5">Modifier un produit</h1>

        {{-- Fournit un lien pour revenir à la liste des produits. --}}
        <a href="{{ route('products.index') }}" class="btn btn-sm btn-dark">
            {{-- Affiche l'icône de retour. --}}
            <x-icons.back />
            Retour
        </a>

        {{-- Ajoute une ligne de séparation. --}}
        <hr>

        {{-- Crée le formulaire de modification du produit. --}}
        <form method="POST" action="{{ route('products.update', $product) }}" enctype="multipart/form-data">

            {{-- Protège le formulaire contre les attaques CSRF. --}}
            @csrf

            {{-- Indique à Laravel que le formulaire envoie une requête PUT. --}}
            @method('PUT')

            {{-- Regroupe le champ de référence. --}}
            <div class="mb-4">
                {{-- Affiche le libellé du champ. --}}
                <label class="form-label fw-bold" for="reference">Référence du produit</label>

                {{-- Permet de modifier la référence du produit. --}}
                <input
                    class="form-control @error('reference') is-invalid @enderror"
                    value="{{ old('reference', $product->reference) }}"
                    type="text"
                    name="reference"
                    id="reference">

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

                {{-- Permet de modifier le nom du produit. --}}
                <input
                    class="form-control @error('name') is-invalid @enderror"
                    value="{{ old('name', $product->name) }}"
                    type="text"
                    name="name"
                    id="name">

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

                    {{-- Parcourt les catégories disponibles. --}}
                    @foreach ($categories as $category)
                        {{-- Affiche chaque catégorie et sélectionne celle du produit. --}}
                        <option
                            value="{{ $category->id }}"
                            {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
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

                    {{-- Permet de ne sélectionner aucun fournisseur. --}}
                    <option value="">-- Aucun fournisseur --</option>

                    {{-- Parcourt les fournisseurs disponibles. --}}
                    @foreach ($suppliers as $supplier)
                        {{-- Affiche chaque fournisseur et sélectionne celui du produit. --}}
                        <option
                            value="{{ $supplier->id }}"
                            {{ old('supplier_id', $product->supplier_id) == $supplier->id ? 'selected' : '' }}>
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

                {{-- Permet de modifier la description du produit. --}}
                <textarea
                    class="form-control @error('description') is-invalid @enderror"
                    name="description"
                    id="description"
                    rows="4">{{ old('description', $product->description) }}</textarea>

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
                <label class="form-label fw-bold" for="image">Image du produit</label>

                {{-- Vérifie si le produit possède déjà une image. --}}
                @if ($product->image)
                    {{-- Affiche l'image actuellement enregistrée. --}}
                    <div class="mb-2">
                        <img
                            src="{{ asset('storage/' . $product->image) }}"
                            alt="Image actuelle du produit"
                            width="100"
                            height="100"
                            style="object-fit: cover;">
                    </div>
                @endif

                {{-- Permet de sélectionner une nouvelle image. --}}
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

                {{-- Précise que l'image actuelle est conservée si aucune nouvelle image n'est choisie. --}}
                <small class="text-muted">Laissez ce champ vide pour conserver l'image actuelle. Formats autorisés : JPG, JPEG, PNG et WEBP. Taille maximale : 2 Mo.</small>
            </div>

            {{-- Regroupe le champ du prix de base. --}}
            <div class="mb-4">
                {{-- Affiche le libellé du champ. --}}
                <label class="form-label fw-bold" for="base_price">Prix unitaire (MAD)</label>

                {{-- Permet de modifier le prix du produit. --}}
                <input
                    class="form-control @error('base_price') is-invalid @enderror"
                    value="{{ old('base_price', $product->base_price) }}"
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

            {{-- Regroupe le champ de quantité. --}}
            <div class="mb-4">
                {{-- Affiche le libellé du champ. --}}
                <label class="form-label fw-bold" for="quantity">Quantité</label>

                {{-- Permet de modifier la quantité du produit. --}}
                <input
                    class="form-control @error('quantity') is-invalid @enderror"
                    value="{{ old('quantity', $product->quantity) }}"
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

                {{-- Permet de modifier le seuil minimum du produit. --}}
                <input
                    class="form-control @error('min_threshold') is-invalid @enderror"
                    value="{{ old('min_threshold', $product->min_threshold) }}"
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
                {{-- Affiche l'icône de modification. --}}
                <x-icons.edit />
                Modifier le produit
            </button>

        {{-- Termine le formulaire. --}}
        </form>

    {{-- Termine le conteneur principal. --}}
    </div>

{{-- Termine la section content. --}}
@endsection
