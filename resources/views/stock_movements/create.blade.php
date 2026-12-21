
{{-- Utilise le layout principal de l'application. --}}
@extends('layouts.base')

{{-- Définit la section principale de la page. --}}
@section('content')

    {{-- Centre le formulaire et limite sa largeur. --}}
    <div class="container mt-5" style="max-width: 750px;">

        {{-- Affiche le titre de la page. --}}
        <h1 class="text-center mb-5">Ajouter un mouvement de stock</h1>

        {{-- Fournit un lien pour revenir à l'historique. --}}
        <a href="{{ route('stock-movements.index') }}" class="btn btn-sm btn-dark">
            {{-- Affiche l'icône de retour. --}}
            <x-icons.back />
            {{-- Texte du lien. --}}
            Retour
        </a>

        {{-- Ajoute une séparation visuelle. --}}
        <hr>

        {{-- Crée le formulaire d'enregistrement d'un mouvement. --}}
        <form method="POST" action="{{ route('stock-movements.store') }}">

            {{-- Protège le formulaire contre les attaques CSRF. --}}
            @csrf

            {{-- Regroupe le champ de sélection du produit. --}}
            <div class="mb-4">

                {{-- Affiche le libellé du champ. --}}
                <label class="form-label fw-bold" for="product_id">Produit</label>

                {{-- Permet de sélectionner un produit existant. --}}
                <select
                    class="form-select @error('product_id') is-invalid @enderror"
                    name="product_id"
                    id="product_id">

                    {{-- Invite à sélectionner un produit. --}}
                    <option value="">-- Sélectionnez un produit --</option>

                    {{-- Parcourt les produits transmis par le contrôleur. --}}
                    @foreach ($products as $product)

                        {{-- Affiche le produit et son stock actuel. --}}
                        <option
                            value="{{ $product->id }}"
                            {{ old('product_id') == $product->id ? 'selected' : '' }}>
                            {{ $product->name }} — Stock : {{ $product->quantity }}
                        </option>

                    {{-- Termine la boucle des produits. --}}
                    @endforeach

                {{-- Termine la liste des produits. --}}
                </select>

                {{-- Affiche une éventuelle erreur de validation. --}}
                @error('product_id')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror

            {{-- Termine le groupe du produit. --}}
            </div>

            {{-- Regroupe le champ du type de mouvement. --}}
            <div class="mb-4">

                {{-- Affiche le libellé du champ. --}}
                <label class="form-label fw-bold" for="type">Type de mouvement</label>

                {{-- Permet de choisir une entrée ou une sortie. --}}
                <select
                    class="form-select @error('type') is-invalid @enderror"
                    name="type"
                    id="type">

                    {{-- Invite à choisir un type. --}}
                    <option value="">-- Sélectionnez un type --</option>

                    {{-- Parcourt les types transmis par le contrôleur. --}}
                    @foreach ($types as $type)

                        {{-- Affiche chaque type avec son libellé français. --}}
                        <option
                            value="{{ $type->value }}"
                            {{ old('type') === $type->value ? 'selected' : '' }}>
                            {{ $type->value === 'in' ? 'Entrée' : 'Sortie' }}
                        </option>

                    {{-- Termine la boucle des types. --}}
                    @endforeach

                {{-- Termine la liste des types. --}}
                </select>

                {{-- Affiche une éventuelle erreur de validation. --}}
                @error('type')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror

            {{-- Termine le groupe du type. --}}
            </div>

            {{-- Regroupe le champ du motif. --}}
            <div class="mb-4">

                {{-- Affiche le libellé du champ. --}}
                <label class="form-label fw-bold" for="reason">Motif</label>

                {{-- Permet de sélectionner le motif du mouvement. --}}
                <select
                    class="form-select @error('reason') is-invalid @enderror"
                    name="reason"
                    id="reason">

                    {{-- Invite à choisir un motif. --}}
                    <option value="">-- Sélectionnez un motif --</option>

                    {{-- Parcourt les motifs transmis par le contrôleur. --}}
                    @foreach ($reasons as $reason)

                        {{-- Traduit chaque motif en français. --}}
                        <option
                            value="{{ $reason->value }}"
                            {{ old('reason') === $reason->value ? 'selected' : '' }}>
                            @switch($reason->value)
                                @case('purchase')
                                    Achat
                                    @break
                                @case('delivery')
                                    Livraison
                                    @break
                                @case('sale')
                                    Vente
                                    @break
                                @case('internal_use')
                                    Utilisation interne
                                    @break
                                @case('adjustment')
                                    Ajustement
                                    @break
                            @endswitch
                        </option>

                    {{-- Termine la boucle des motifs. --}}
                    @endforeach

                {{-- Termine la liste des motifs. --}}
                </select>

                {{-- Affiche une éventuelle erreur de validation. --}}
                @error('reason')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror

            {{-- Termine le groupe du motif. --}}
            </div>

            {{-- Regroupe le champ de quantité. --}}
            <div class="mb-4">

                {{-- Affiche le libellé du champ. --}}
                <label class="form-label fw-bold" for="quantity">Quantité</label>

                {{-- Permet de saisir la quantité à ajouter ou retirer. --}}
                <input
                    class="form-control @error('quantity') is-invalid @enderror"
                    type="number"
                    name="quantity"
                    id="quantity"
                    value="{{ old('quantity') }}"
                    min="1"
                    step="1"
                    placeholder="Saisissez une quantité">

                {{-- Affiche une éventuelle erreur de validation. --}}
                @error('quantity')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror

            {{-- Termine le groupe de quantité. --}}
            </div>

            {{-- Regroupe le champ des notes facultatives. --}}
            <div class="mb-4">

                {{-- Affiche le libellé du champ. --}}
                <label class="form-label fw-bold" for="notes">Notes (facultatif)</label>

                {{-- Permet d'ajouter des informations complémentaires. --}}
                <textarea
                    class="form-control @error('notes') is-invalid @enderror"
                    name="notes"
                    id="notes"
                    rows="4"
                    placeholder="Ajoutez une observation si nécessaire">{{ old('notes') }}</textarea>

                {{-- Affiche une éventuelle erreur de validation. --}}
                @error('notes')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror

            {{-- Termine le groupe des notes. --}}
            </div>

            {{-- Crée le bouton de soumission du formulaire. --}}
            <button class="btn btn-success w-100" type="submit">
                {{-- Affiche l'icône d'ajout. --}}
                <x-icons.add />
                {{-- Texte du bouton. --}}
                Enregistrer le mouvement
            </button>

        {{-- Termine le formulaire. --}}
        </form>

    {{-- Termine le conteneur principal. --}}
    </div>

{{-- Termine la section principale. --}}
@endsection
