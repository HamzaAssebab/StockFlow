<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Models\Order;

class PurchasingDashboardController extends Controller
{
    public function index()
    {
        $total = Order::count();

        $stats = [
            ['label' => 'Total commandes', 'value' => $total],
            ['label' => 'En attente', 'value' => Order::where('status', OrderStatus::Pending->value)->count()],
            ['label' => 'En cours', 'value' => Order::where('status', OrderStatus::Ordered->value)->count()],
            ['label' => 'Réceptionnées', 'value' => Order::where('status', OrderStatus::Received->value)->count()],
        ];

        // Pourcentage de chaque carte par rapport au total, pour la barre de progression
        foreach ($stats as $i => $stat) {
            $stats[$i]['percent'] = $total > 0 ? round($stat['value'] / $total * 100) : 0;
        }

        $recentOrders = Order::with('supplier')->latest()->take(5)->get();

        return view('purchasing.dashboard', compact('stats', 'recentOrders'));
    }
}