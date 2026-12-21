<?php

namespace App\Http\Controllers;
// Importe l'énumération des motifs de mouvements de stock.
use App\Enums\MovementReason;

// Importe l'énumération des types de mouvements de stock.
use App\Enums\MovementType;

// Importe le modèle qui enregistre les mouvements de stock.
use App\Models\StockMovement;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use App\Models\Product;
use Barryvdh\DomPDF\Facade\Pdf;

class OrderController extends Controller
{
public function index(Request $request)
{
    $status = $request->query('status');
    $open = [OrderStatus::Pending->value, OrderStatus::Ordered->value];

    $query = Order::with(['supplier', 'products'])->latest();

    if (in_array($status, $open, true)) {
        $query->where('status', $status);
    } else {
        $status = null;
        $query->whereIn('status', $open);
    }

    $orders = $query->get();

    return view('orders.index', compact('orders', 'status'));
}

public function history(Request $request)
{
    $status = $request->query('status');
    $closed = [OrderStatus::Received->value, OrderStatus::Cancelled->value];

    $query = Order::with(['supplier', 'products'])->latest();

    if (in_array($status, $closed, true)) {
        $query->where('status', $status);
    } else {
        $status = null;
        $query->whereIn('status', $closed);
    }

    $orders = $query->get();

    return view('orders.history', compact('orders', 'status'));
}

    public function create()
    {
        $suppliers = Supplier::orderBy('name')->get();
        $products = Product::orderBy('name')->get();

        return view('orders.create', compact('suppliers', 'products'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'supplier_id' => ['required', Rule::exists('suppliers', 'id')->whereNull('deleted_at')],
            'order_date' => ['required', 'date'],
            'product_ids' => ['required', 'array', 'min:1'],
            'product_ids.*' => ['required', Rule::exists('products', 'id')->whereNull('deleted_at')],
            'quantities' => ['required', 'array'],
            'quantities.*' => ['required', 'integer', 'min:1'],
        ]);

        if (count($data['product_ids']) !== count($data['quantities'])) {
            return back()->withInput()
                ->withErrors(['lines' => 'Chaque ligne doit avoir un produit et une quantité.']);
        }

        if (count($data['product_ids']) !== count(array_unique($data['product_ids']))) {
            return back()->withInput()
                ->withErrors(['lines' => 'Un même produit ne peut être ajouté qu\'une seule fois.']);
        }

        $products = Product::whereIn('id', $data['product_ids'])->get()->keyBy('id');

        DB::transaction(function () use ($data, $products) {
            $order = Order::create([
                'supplier_id' => $data['supplier_id'],
                'user_id' => User::first()->id, // TEMPORAIRE : sera remplacé par auth()->id()
                'order_number' => 'CMD-' . now()->format('Ymd') . '-' . Str::upper(Str::random(4)),
                'status' => OrderStatus::Pending,
                'order_date' => $data['order_date'],
            ]);

            $pivot = [];
            foreach ($data['product_ids'] as $i => $productId) {
                $pivot[$productId] = [
                    'quantity' => $data['quantities'][$i],
                    'unit_price' => $products[$productId]->base_price,
                ];
            }

            $order->products()->attach($pivot);
        });

        return redirect()->route('orders.index')
            ->with('success', 'Commande créée avec succès.');
    }

    public function edit(Order $order)
{
    if ($order->status !== OrderStatus::Pending) {
        return redirect()->route('orders.index')
            ->with('error', 'Seule une commande en attente peut être modifiée.');
    }

    $order->load('products');

    return view('orders.edit', [
        'order' => $order,
        'suppliers' => Supplier::orderBy('name')->get(),
        'products' => Product::orderBy('name')->get(),
    ]);
}

public function update(Request $request, Order $order)
{
    if ($order->status !== OrderStatus::Pending) {
        return redirect()->route('orders.index')
            ->with('error', 'Seule une commande en attente peut être modifiée.');
    }

    $data = $request->validate([
        'supplier_id' => ['required', Rule::exists('suppliers', 'id')->whereNull('deleted_at')],
        'order_date' => ['required', 'date'],
        'product_ids' => ['required', 'array', 'min:1'],
        'product_ids.*' => ['required', Rule::exists('products', 'id')->whereNull('deleted_at')],
        'quantities' => ['required', 'array'],
        'quantities.*' => ['required', 'integer', 'min:1'],
    ]);

    if (count($data['product_ids']) !== count($data['quantities'])) {
        return back()->withInput()
            ->withErrors(['lines' => 'Chaque ligne doit avoir un produit et une quantité.']);
    }

    if (count($data['product_ids']) !== count(array_unique($data['product_ids']))) {
        return back()->withInput()
            ->withErrors(['lines' => 'Un même produit ne peut être ajouté qu\'une seule fois.']);
    }

    $products = Product::whereIn('id', $data['product_ids'])->get()->keyBy('id');

    // Prix déjà enregistrés pour les lignes existantes
    $order->load('products');
    $savedPrices = $order->products
        ->mapWithKeys(fn ($p) => [$p->id => $p->pivot->unit_price])
        ->all();

    $pivot = [];
    foreach ($data['product_ids'] as $i => $productId) {
        $pivot[$productId] = [
            'quantity' => $data['quantities'][$i],
            // Ligne existante : on garde le prix enregistré.
            // Nouvelle ligne : on prend le base_price actuel du produit.
            'unit_price' => $savedPrices[$productId] ?? $products[$productId]->base_price,
        ];
    }

    DB::transaction(function () use ($order, $data, $pivot) {
        $order->update([
            'supplier_id' => $data['supplier_id'],
            'order_date' => $data['order_date'],
        ]);

        // sync retire les lignes supprimées, ajoute les nouvelles et met à jour les quantités
        $order->products()->sync($pivot);
    });

    return redirect()->route('orders.index')
        ->with('success', 'Commande modifiée avec succès.');
}

    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in([OrderStatus::Ordered->value, OrderStatus::Cancelled->value])],
        ]);

        // On ne change le statut que d'une commande en attente
        if ($order->status !== OrderStatus::Pending) {
            return back()->withErrors(['status' => 'Seule une commande en attente peut changer de statut.']);
        }

        $order->update(['status' => $data['status']]);

        return redirect()->route('orders.index')
        ->with('success', $data['status'] === OrderStatus::Cancelled->value
            ? 'Commande annulée. Elle est disponible dans l\'historique.'
            : 'Statut de la commande mis à jour.');
    }

    public function destroy(Order $order)
{
    if ($order->status !== OrderStatus::Cancelled) {
        return back()->withErrors(['status' => 'Seule une commande annulée peut être supprimée définitivement.']);
    }

    DB::transaction(function () use ($order) {
        $order->products()->detach();
        $order->delete();
    });

    return redirect()->route('orders.history')
    ->with('success', 'Commande supprimée définitivement.');
}

        public function receiveForm(Order $order)
    {
        if ($order->status !== OrderStatus::Ordered) {
            return redirect()->route('orders.index')
                ->withErrors(['status' => 'Seule une commande commandée peut être réceptionnée.']);
        }

        $order->load('products');

        return view('orders.receive', compact('order'));
    }


    // Enregistre une réception de commande et actualise le stock de manière sécurisée.
    public function receive(Request $request, Order $order)
    {
        // Vérifie que les quantités reçues sont des nombres entiers positifs ou nuls.
        $data = $request->validate([
            // Autorise l'absence du tableau si aucune quantité n'est reçue.
            'received' => ['nullable', 'array'],

            // Vérifie chaque quantité reçue individuellement.
            'received.*' => ['nullable', 'integer', 'min:0'],
        ]);

        // Démarre une transaction pour garantir la cohérence des trois opérations.
        $result = DB::transaction(function () use ($order, $data) {

            // Recharge et verrouille la commande pour empêcher deux réceptions simultanées.
            $lockedOrder = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Vérifie que la commande est toujours dans le statut commandé.
            if ($lockedOrder->status !== OrderStatus::Ordered) {
                // Retourne une erreur sans modifier les données.
                return ['status_error' => true];
            }

            // Récupère et verrouille toutes les lignes de produits de cette commande.
            $orderLines = DB::table('order_product')
                ->where('order_id', $lockedOrder->id)
                ->orderBy('product_id')
                ->lockForUpdate()
                ->get();

            // Prépare la liste des réceptions à effectuer.
            $receipts = [];

            // Prépare la liste des erreurs de quantité.
            $errors = [];

            // Récupère les identifiants des produits réellement présents dans la commande.
            $orderProductIds = $orderLines->pluck('product_id')->map(fn ($id) => (string) $id)->all();

            // Récupère les identifiants des produits envoyés par le formulaire.
            $submittedProductIds = array_map('strval', array_keys($data['received'] ?? []));

            // Recherche les identifiants envoyés qui ne font pas partie de la commande.
            $unknownProductIds = array_diff($submittedProductIds, $orderProductIds);

            // Vérifie si le formulaire contient des produits étrangers à cette commande.
            if (!empty($unknownProductIds)) {

                // Retourne un indicateur sans effectuer de modification.
                return ['invalid_products' => true];
            }

            // Parcourt les lignes de la commande.
            foreach ($orderLines as $line) {

                // Récupère la quantité saisie pour ce produit.
                $input = (int) ($data['received'][$line->product_id] ?? 0);

                // Calcule la quantité restant à recevoir.
                $remaining = $line->quantity - $line->received_quantity;

                // Vérifie que la quantité saisie ne dépasse pas le reste à recevoir.
                if ($input > $remaining) {

                    // Ajoute une erreur associée au produit concerné.
                    $errors["received.{$line->product_id}"] =
                        "Quantité supérieure au reste à recevoir ({$remaining}).";

                    // Passe à la ligne suivante.
                    continue;
                }

                // Ignore les produits pour lesquels aucune nouvelle quantité n'est reçue.
                if ($input === 0) {
                    continue;
                }

                // Récupère et verrouille le produit concerné.
                $product = Product::whereKey($line->product_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Prépare les informations nécessaires à cette réception.
                $receipts[] = [
                    'line' => $line,
                    'product' => $product,
                    'quantity' => $input,
                ];
            }

            // Vérifie toutes les erreurs avant de modifier la moindre donnée.
            if (!empty($errors)) {

                // Retourne les erreurs afin de conserver le stock inchangé.
                return ['errors' => $errors];
            }

            // Vérifie qu'au moins une quantité positive a été préparée pour la réception.
            if (empty($receipts)) {
                // Retourne un indicateur sans modifier le stock ni la commande.
                return ['empty_receipt' => true];
            }

            // Parcourt les réceptions validées.
            foreach ($receipts as $receipt) {

                // Récupère la ligne de commande concernée.
                $line = $receipt['line'];

                // Récupère le produit concerné.
                $product = $receipt['product'];

                // Récupère uniquement la nouvelle quantité reçue.
                $input = $receipt['quantity'];

                // Calcule le nouveau cumul des quantités réceptionnées.
                $totalReceived = $line->received_quantity + $input;

                // Met à jour la quantité reçue sur la ligne de commande.
                DB::table('order_product')
                    ->where('order_id', $lockedOrder->id)
                    ->where('product_id', $product->id)
                    ->update([
                        'received_quantity' => $totalReceived,
                        'updated_at' => now(),
                    ]);

                // Ajoute uniquement la nouvelle quantité au stock du produit.
                $product->quantity += $input;

                // Enregistre la nouvelle quantité en stock.
                $product->save();

                // Crée le mouvement de stock correspondant à cette réception.
                StockMovement::create([
                    // Associe le mouvement au produit réceptionné.
                    'product_id' => $product->id,

                    // Utilise provisoirement le créateur de la commande.
                    'user_id' => $lockedOrder->user_id,

                    // Associe le mouvement à la commande fournisseur.
                    'order_id' => $lockedOrder->id,

                    // Indique qu'il s'agit d'une entrée en stock.
                    'type' => MovementType::In,

                    // Indique que l'entrée provient d'un achat.
                    'reason' => MovementReason::Purchase,

                    // Enregistre uniquement la quantité reçue maintenant.
                    'quantity' => $input,

                    // Précise le numéro de la commande concernée.
                    'notes' => 'Réception de la commande ' . $lockedOrder->order_number,
                ]);
            }

            // Vérifie si toutes les lignes de la commande sont entièrement réceptionnées.
            $allReceived = DB::table('order_product')
                ->where('order_id', $lockedOrder->id)
                ->whereColumn('received_quantity', '<', 'quantity')
                ->doesntExist();

            // Si toutes les lignes sont reçues, clôture la commande.
            if ($allReceived) {

                // Modifie le statut et enregistre la date de réception complète.
                $lockedOrder->update([
                    'status' => OrderStatus::Received,
                    'received_at' => now(),
                ]);
            }

            // Signale que la réception a été correctement enregistrée.
            return ['success' => true];
        });

         // Vérifie si aucune quantité positive n'a été réceptionnée.
            if (isset($result['empty_receipt'])) {
                // Retourne au formulaire avec un message d'erreur et les valeurs saisies.
                return back()
                    // Affiche le message demandant une quantité positive.
                    ->withErrors(['received' => 'Saisissez au moins une quantité supérieure à zéro.'])
                    // Conserve les valeurs précédemment saisies dans le formulaire.
                    ->withInput();
            }

        // Vérifie si le formulaire contient un produit absent de la commande.
        if (isset($result['invalid_products'])) {

            // Refuse la réception et retourne au formulaire.
            return back()
                // Affiche un message expliquant le problème.
                ->withErrors(['received' => 'La réception contient un produit qui ne figure pas dans cette commande.'])
                // Conserve les valeurs précédemment saisies.
                ->withInput();
        }

        // Vérifie si la commande n'est plus dans le statut attendu.
        if (isset($result['status_error'])) {

            // Retourne à la page précédente avec un message explicatif.
            return redirect()->route('orders.index')
                ->withErrors([
                    'status' => 'Cette commande ne peut plus être réceptionnée.',
                ]);
        }

        // Vérifie si certaines quantités dépassent le reste à recevoir.
        if (isset($result['errors'])) {

            // Retourne au formulaire sans perdre les quantités saisies.
            return back()
                ->withErrors($result['errors'])
                ->withInput();
        }

        // Recharge la commande pour connaître son statut après réception.
        $order->refresh();

        // Redirige vers l'historique si la commande est entièrement reçue.
        return redirect()->route(
            $order->status === OrderStatus::Received
                ? 'orders.history'
                : 'orders.index'
        )->with('success', 'Réception enregistrée avec succès.');
    }


    public function show(Order $order)
    {
        $order->load(['supplier', 'user', 'products']);

        return view('orders.show', compact('order'));
    }
    public function pdf(Order $order)
    {
        $order->load(['supplier', 'user', 'products']);

        return Pdf::loadView('orders.pdf', compact('order'))
            ->download('commande-' . $order->order_number . '.pdf');
    }

}