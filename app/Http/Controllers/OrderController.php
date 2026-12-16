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

class OrderController extends Controller
{
    public function index()
{
    $orders = Order::with(['supplier', 'products'])->latest()->get();

    return view('orders.index', compact('orders'));
}

public function create()
{
    $suppliers = Supplier::orderBy('name')->get();
    $products = Product::orderBy('name')->get();

    return view('orders.create', compact('suppliers', 'products'));
}

public function store(Request $request)
{
    // On ignore les lignes vides du formulaire
    $lines = collect($request->input('lines', []))
        ->filter(fn ($line) => !empty($line['product_id']))
        ->values()
        ->all();

    $request->merge(['lines' => $lines]);

    $data = $request->validate([
        'supplier_id' => ['required', Rule::exists('suppliers', 'id')->whereNull('deleted_at')],
        'order_date' => ['required', 'date'],
        'lines' => ['required', 'array', 'min:1'],
        'lines.*.product_id' => ['required', Rule::exists('products', 'id')->whereNull('deleted_at')],
        'lines.*.quantity' => ['required', 'integer', 'min:1'],
        'lines.*.unit_price' => ['required', 'numeric', 'min:0'],
    ]);

    // Un même produit ne peut pas apparaître deux fois (contrainte unique en base)
    $productIds = collect($data['lines'])->pluck('product_id');
    if ($productIds->count() !== $productIds->unique()->count()) {
        return back()->withInput()
            ->withErrors(['lines' => 'Un même produit ne peut être ajouté qu\'une seule fois.']);
    }

    DB::transaction(function () use ($data) {
        $order = Order::create([
            'supplier_id' => $data['supplier_id'],
            'user_id' => User::first()->id, // TEMPORAIRE : sera remplacé par auth()->id()
            'order_number' => 'CMD-' . now()->format('Ymd') . '-' . Str::upper(Str::random(4)),
            'status' => OrderStatus::Pending,
            'order_date' => $data['order_date'],
        ]);

        $pivot = [];
        foreach ($data['lines'] as $line) {
            $pivot[$line['product_id']] = [
                'quantity' => $line['quantity'],
                'unit_price' => $line['unit_price'],
            ];
        }

        $order->products()->attach($pivot);
    });

    return redirect()->route('orders.index')
        ->with('success', 'Commande créée avec succès.');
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
            ->with('success', 'Statut de la commande mis à jour.');
    }
}