<?php

use App\Http\Controllers\OrderController;
use App\Http\Controllers\PurchasingDashboardController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public / Landing Routes
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
})->name('home');

/*
|--------------------------------------------------------------------------
| Purchasing Dashboard
|--------------------------------------------------------------------------
*/
Route::get('purchasing/dashboard', [PurchasingDashboardController::class, 'index'])
    ->name('purchasing.dashboard');

/*
|--------------------------------------------------------------------------
| User Management
|--------------------------------------------------------------------------
*/
// Trash & archive routes (must precede resource routes)
Route::get('users/trashed', [UserController::class, 'trashed'])->name('users.trashed');
Route::patch('users/{user}/restore', [UserController::class, 'restore'])
    ->withTrashed()
    ->name('users.restore');
Route::delete('users/{user}/force', [UserController::class, 'forceDelete'])
    ->withTrashed()
    ->name('users.force-delete');

// Core CRUD
Route::resource('/users', UserController::class);

// Account & permission actions
Route::patch('users/{user}/role', [UserController::class, 'updateRole'])->name('users.update-role');
Route::patch('users/{user}/status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');

/*
|--------------------------------------------------------------------------
| Supplier Management
|--------------------------------------------------------------------------
*/
// Trash & archive routes (must precede resource routes)
Route::get('suppliers/trashed', [SupplierController::class, 'trashed'])->name('suppliers.trashed');
Route::patch('suppliers/{supplier}/restore', [SupplierController::class, 'restore'])
    ->withTrashed()
    ->name('suppliers.restore');
Route::delete('suppliers/{supplier}/force', [SupplierController::class, 'forceDelete'])
    ->withTrashed()
    ->name('suppliers.force-delete');

// Core CRUD
Route::resource('suppliers', SupplierController::class)->except('show');

/*
|--------------------------------------------------------------------------
| Order Management
|--------------------------------------------------------------------------
*/
// Reporting & history (must precede resource routes)
Route::get('orders/history', [OrderController::class, 'history'])->name('orders.history');

// Core CRUD
Route::resource('orders', OrderController::class)
    ->only(['index', 'create', 'store', 'show', 'edit', 'update', 'destroy']);

// Exports & status transitions
Route::get('orders/{order}/pdf', [OrderController::class, 'pdf'])->name('orders.pdf');
Route::patch('orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status');

// Receiving workflow
Route::get('orders/{order}/receive', [OrderController::class, 'receiveForm'])->name('orders.receive');
Route::post('orders/{order}/receive', [OrderController::class, 'receive'])->name('orders.receive.store');