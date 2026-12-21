<?php

namespace App\Http\Controllers;

use App\Enums\MovementReason; // Importe les motifs autorisés des mouvements.
use App\Enums\MovementType; // Importe les types de mouvements.
use App\Models\Product; // Importe le modèle des produits.
use App\Models\StockMovement; // Importe le modèle des mouvements de stock.
use Illuminate\Http\Request; // Importe la classe permettant de récupérer les données du formulaire.
use Illuminate\Support\Facades\DB; // Importe DB pour gérer les transactions SQL.
use Illuminate\Validation\Rule; // Importe Rule pour valider les valeurs des énumérations.


class StockMovementController extends Controller
{
    // Affiche l'historique des mouvements de stock.
    public function index()
    {
        // Récupère les mouvements avec les produits et les utilisateurs associés.
        $movements = StockMovement::with(['product', 'user'])
            ->latest() // Trie les mouvements du plus récent au plus ancien.
            ->paginate(10); // Affiche dix mouvements par page.

        // Transmet les mouvements à la vue de l'historique.
        return view('stock_movements.index', compact('movements'));
    }

    // Affiche le formulaire de création d'un mouvement.
    public function create()
    {
        // Récupère les produits disponibles, classés par ordre alphabétique.
        $products = Product::orderBy('name')->get();

        // Transmet les produits, les types et les motifs à la vue.
        return view('stock_movements.create', [
            // Fournit la liste des produits disponibles.
            'products' => $products,

            // Fournit les types de mouvements : entrée et sortie.
            'types' => MovementType::cases(),

            // Fournit les motifs autorisés pour un mouvement.
            'reasons' => MovementReason::cases(),
        ]);
    }
// Enregistre un mouvement et met à jour le stock dans une transaction sécurisée.
public function store(Request $request)
{
    // Valide les informations envoyées par le formulaire.
    $data = $request->validate([
        // Vérifie que le produit existe et n'est pas supprimé.
        'product_id' => [
            'required',
            Rule::exists('products', 'id')->whereNull('deleted_at'),
        ],

        // Vérifie que le type est une valeur autorisée.
        'type' => ['required', Rule::enum(MovementType::class)],

        // Vérifie que le motif est une valeur autorisée.
        'reason' => ['required', Rule::enum(MovementReason::class)],

        // Exige une quantité entière supérieure ou égale à un.
        'quantity' => ['required', 'integer', 'min:1'],

        // Autorise des notes facultatives.
        'notes' => ['nullable', 'string'],
    ]);


    // Vérifie que le motif choisi correspond au type de mouvement.
    $validReasons = [
        // Un achat augmente le stock.
        MovementReason::Purchase->value => MovementType::In->value,

        // Une livraison diminue le stock.
        MovementReason::Delivery->value => MovementType::Out->value,

        // Une vente diminue le stock.
        MovementReason::Sale->value => MovementType::Out->value,

        // Une utilisation interne diminue le stock.
        MovementReason::InternalUse->value => MovementType::Out->value,
    ];

    // Vérifie si le motif impose un type de mouvement particulier.
    if (
        isset($validReasons[$data['reason']]) &&
        $validReasons[$data['reason']] !== $data['type']
    ) {
        // Retourne au formulaire avec les données saisies et une erreur.
        return back()
            ->withInput()
            ->withErrors([
                'reason' => 'Le motif sélectionné ne correspond pas au type de mouvement choisi.',
            ]);
    }


    // Lance une transaction pour protéger les modifications de la base.
    $result = DB::transaction(function () use ($data) {

        // Récupère et verrouille le produit pendant la transaction.
        $lockedProduct = Product::whereKey($data['product_id'])
            ->lockForUpdate()
            ->firstOrFail();

        // Vérifie le stock disponible après avoir obtenu le verrou.
        if (
            $data['type'] === MovementType::Out->value &&
            $lockedProduct->quantity < $data['quantity']
        ) {
            // Retourne la quantité disponible sans modifier le stock.
            return [
                'available' => $lockedProduct->quantity,
            ];
        }

        // Ajoute la quantité si le mouvement est une entrée.
        if ($data['type'] === MovementType::In->value) {
            $lockedProduct->quantity += $data['quantity'];
        } else {
            // Retire la quantité si le mouvement est une sortie.
            $lockedProduct->quantity -= $data['quantity'];
        }

        // Enregistre la nouvelle quantité du produit.
        $lockedProduct->save();

        // Crée l'enregistrement du mouvement dans la même transaction.
        StockMovement::create([
            // Associe le mouvement au produit concerné.
            'product_id' => $lockedProduct->id,

            // Utilise temporairement le premier utilisateur enregistré.
            'user_id' => \App\Models\User::query()->value('id'),

            // N'associe aucune commande à ce mouvement manuel.
            'order_id' => null,

            // Enregistre le type du mouvement.
            'type' => $data['type'],

            // Enregistre le motif du mouvement.
            'reason' => $data['reason'],

            // Enregistre la quantité déplacée.
            'quantity' => $data['quantity'],

            // Enregistre les notes si elles existent.
            'notes' => $data['notes'] ?? null,
        ]);

        // Signale que le mouvement a été correctement enregistré.
        return null;
    });

    // Vérifie si le stock était insuffisant après le verrouillage.
    if ($result !== null) {
        // Retourne au formulaire avec les données et un message explicatif.
        return back()
            ->withInput()
            ->withErrors([
                'quantity' => 'Stock insuffisant. Quantité disponible : ' . $result['available'] . '.',
            ]);
    }

    // Redirige vers l'historique après un enregistrement réussi.
    return redirect()->route('stock-movements.index')
        ->with('success', 'Mouvement de stock enregistré avec succès.');
    }

}
