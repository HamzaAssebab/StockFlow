<?php

namespace App\Http\Controllers;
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

    public function receive(Request $request, Order $order)
    {
        if ($order->status !== OrderStatus::Ordered) {
            return back()->withErrors(['status' => 'Seule une commande commandée peut être réceptionnée.']);
        }

        $order->load('products');

        $data = $request->validate([
            'received' => ['nullable', 'array'],
            'received.*' => ['nullable', 'integer', 'min:0'],
        ]);

        // Vérifier que personne ne reçoit plus que le reste à recevoir
        $errors = [];
        foreach ($order->products as $product) {
            $remaining = $product->pivot->quantity - $product->pivot->received_quantity;
            $input = (int) ($data['received'][$product->id] ?? 0);

            if ($input > $remaining) {
                $errors["received.{$product->id}"] = "Quantité supérieure au reste à recevoir ({$remaining}) pour {$product->name}.";
            }
        }

        if ($errors) {
            return back()->withErrors($errors)->withInput();
        }

        DB::transaction(function () use ($order, $data) {
            $allReceived = true;

            foreach ($order->products as $product) {
                $input = (int) ($data['received'][$product->id] ?? 0);
                $total = $product->pivot->received_quantity + $input;

                $order->products()->updateExistingPivot($product->id, [
                    'received_quantity' => $total,
                ]);

                if ($total < $product->pivot->quantity) {
                    $allReceived = false;
                }
            }

            // Commande complète seulement si toutes les lignes sont entièrement reçues
            if ($allReceived) {
                $order->update([
                    'status' => OrderStatus::Received,
                    'received_at' => now(),
                ]);
            }

            
        });

        return redirect()->route($order->fresh()->status === OrderStatus::Received
            ? 'orders.history'
            : 'orders.index')
            ->with('success', 'Réception enregistrée.');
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