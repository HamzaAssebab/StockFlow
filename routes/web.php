<?php

use App\Http\Controllers\OrderController;
use App\Http\Controllers\PurchasingDashboardController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UserController;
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