<?php

namespace App\Http\Controllers;
use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;


class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('supplier')->latest()->get();

        return view('orders.index', compact('orders'));
    }
    
    public function create()
    {
        $suppliers = Supplier::orderBy('name')->get();

        return view('orders.create', compact('suppliers'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'supplier_id' => ['required', Rule::exists('suppliers', 'id')->whereNull('deleted_at')],
            'order_date' => ['required', 'date'],
        ]);

        Order::create([
            'supplier_id' => $data['supplier_id'],
            'user_id' => User::first()->id, // TEMPORAIRE : sera remplacé par auth()->id()
            'order_number' => 'CMD-' . now()->format('Ymd') . '-' . Str::upper(Str::random(4)),
            'status' => OrderStatus::Pending,
            'order_date' => $data['order_date'],
        ]);

        return redirect()->route('orders.index')
            ->with('success', 'Commande créée avec succès.');
    }
}