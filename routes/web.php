<?php

use App\Http\Controllers\OrderController;
use App\Http\Controllers\PurchasingDashboardController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoryController; //contrôleur des catégories
use App\Http\Controllers\ProductController; // Importe le contrôleur chargé de gérer les produits.
use App\Http\Controllers\StockMovementController; // Importe le contrôleur chargé de gérer les mouvements de stock.
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name("home");

Route::resource("/users", UserController::class);

Route::resource('suppliers', SupplierController::class)->except('show');
Route::get('orders/history', [OrderController::class, 'history'])->name('orders.history');
Route::resource('orders', OrderController::class)->only(['index', 'create', 'store', 'show', 'edit', 'update', 'destroy']);
Route::get('orders/{order}/pdf', [OrderController::class, 'pdf'])->name('orders.pdf');
Route::patch('orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status');
Route::get('orders/{order}/receive', [OrderController::class, 'receiveForm'])->name('orders.receive');
Route::post('orders/{order}/receive', [OrderController::class, 'receive'])->name('orders.receive.store');
Route::get('purchasing/dashboard', [PurchasingDashboardController::class, 'index'])->name('purchasing.dashboard');

Route::resource('categories', CategoryController::class)->except('show'); // Définit les routes pour les catégories, en excluant la route "show" qui n'est pas nécessaire pour cette ressource.
Route::resource('products', ProductController::class)->except('show'); // Définit les routes pour les produits, en excluant la route "show" qui n'est pas nécessaire pour cette ressource.
// Définit uniquement les routes de consultation, de création et d'enregistrement des mouvements de stock.
Route::resource('stock-movements', StockMovementController::class)->only(['index', 'create', 'store']);
