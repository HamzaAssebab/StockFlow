<?php

use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('suppliers', SupplierController::class)->except('show');
Route::resource('orders', OrderController::class)->only(['index', 'create', 'store']);
Route::patch('orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status');