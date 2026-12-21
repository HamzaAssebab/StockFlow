
{{-- Utilise le layout principal de l'application. --}}
@extends('layouts.base')

{{-- Définit la section principale de la page. --}}
@section('content')

    {{-- Centre le contenu et ajoute une marge supérieure. --}}
    <div class="container mt-5">

        {{-- Affiche le titre de la page. --}}
        <h1 class="text-center mb-5">Historique des mouvements de stock</h1>

        {{-- Affiche un message de succès après un enregistrement. --}}
        @session('success')
            <x-alert type="success">
                {{ session('success') }}
            </x-alert>
        @endsession

        {{-- Affiche un message d'erreur éventuel. --}}
        @session('failure')
            <x-alert type="danger">
                {{ session('failure') }}
            </x-alert>
        @endsession

        {{-- Fournit un lien vers le formulaire d'ajout. --}}
        <a href="{{ route('stock-movements.create') }}" class="btn btn-sm btn-success">
            {{-- Affiche l'icône d'ajout. --}}
            <x-icons.add />
            {{-- Indique l'action proposée. --}}
            Nouveau mouvement
        </a>

        {{-- Ajoute une séparation visuelle. --}}
        <hr>

        {{-- Permet le défilement horizontal sur les petits écrans. --}}
        <div class="table-responsive">

            {{-- Affiche les mouvements sous forme de tableau. --}}
            <table class="table table-striped table-hover text-center align-middle">

                {{-- Définit les colonnes du tableau. --}}
                <thead>
                    <tr>
                        {{-- Identifiant du mouvement. --}}
                        <th>ID</th>
                        {{-- Date de création du mouvement. --}}
                        <th>Date</th>
                        {{-- Produit concerné. --}}
                        <th>Produit</th>
                        {{-- Type du mouvement. --}}
                        <th>Type</th>
                        {{-- Motif du mouvement. --}}
                        <th>Motif</th>
                        {{-- Quantité déplacée. --}}
                        <th>Quantité</th>
                        {{-- Utilisateur ayant effectué l'opération. --}}
                        <th>Utilisateur</th>
                        {{-- Notes éventuelles. --}}
                        <th>Notes</th>
                    </tr>
                </thead>

                {{-- Commence le contenu du tableau. --}}
                <tbody>

                    {{-- Parcourt les mouvements transmis par le contrôleur. --}}
                    @forelse ($movements as $movement)

                        {{-- Crée une ligne pour chaque mouvement. --}}
                        <tr>

                            {{-- Affiche l'identifiant du mouvement. --}}
                            <td>{{ $movement->id }}</td>

                            {{-- Affiche la date et l'heure de création. --}}
                            <td>{{ $movement->created_at->format('d/m/Y H:i') }}</td>

                            {{-- Affiche le nom du produit concerné. --}}
                            <td>{{ $movement->product->name ?? '__' }}</td>

                            {{-- Traduit le type de mouvement en français. --}}
                            <td>
                                @if ($movement->type->value === 'in')
                                    {{-- Affiche une entrée en vert. --}}
                                    <span class="badge bg-success">Entrée</span>
                                @else
                                    {{-- Affiche une sortie en rouge. --}}
                                    <span class="badge bg-danger">Sortie</span>
                                @endif
                            </td>

                            {{-- Traduit le motif en français. --}}
                            <td>
                                @switch($movement->reason->value)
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
                                    @default
                                        {{ $movement->reason->value }}
                                @endswitch
                            </td>

                            {{-- Affiche la quantité déplacée. --}}
                            <td>{{ $movement->quantity }}</td>

                            {{-- Affiche le nom complet de l'utilisateur. --}}
                            <td>
                                {{ $movement->user->first_name ?? '__' }}
                                {{ $movement->user->last_name ?? '' }}
                            </td>

                            {{-- Affiche les notes ou deux tirets. --}}
                            <td>{{ $movement->notes ?? '__' }}</td>

                        </tr>

                    {{-- Affiche un message si aucun mouvement n'existe. --}}
                    @empty
                        <tr>
                            {{-- Fusionne les huit colonnes du tableau. --}}
                            <td colspan="8" class="text-center text-muted">
                                Aucun mouvement de stock enregistré.
                            </td>
                        </tr>
                    @endforelse

                {{-- Termine le corps du tableau. --}}
                </tbody>

            {{-- Termine le tableau. --}}
            </table>

        {{-- Termine la zone responsive. --}}
        </div>

        {{-- Affiche les liens de pagination. --}}
        <div class="d-flex justify-content-center">
            {{ $movements->links() }}
        </div>

    {{-- Termine le conteneur principal. --}}
    </div>

{{-- Termine la section principale. --}}
@endsection
