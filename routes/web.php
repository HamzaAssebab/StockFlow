<?php

use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('suppliers', SupplierController::class)->except('show');
Route::get('orders', [OrderController::class, 'index'])->name('orders.index');