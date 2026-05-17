<?php

use App\Http\Controllers\ItemController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\RegisteredUserController;
use App\Http\Controllers\AuthenticatedSessionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store']);
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
});

Route::middleware('simpleAuth:user')->group(function () {
    Route::get('/user', [ItemController::class, 'userPage'])->name('userPage');
    Route::get('/katalog', [CartController::class, 'katalog'])->name('katalog');
    Route::post('/cart/add', [CartController::class, 'addToCart'])->name('cart.add');
    Route::get('/cart', [CartController::class, 'viewCart'])->name('cart.view');
    Route::post('/cart/update', [CartController::class, 'updateCart'])->name('cart.update');
    Route::delete('/cart/remove/{id}', [CartController::class, 'removeFromCart'])->name('cart.remove');
    Route::post('/checkout', [CartController::class, 'checkout'])->name('checkout');
    Route::get('/invoice/{invoice}', [CartController::class, 'showInvoice'])->name('invoice.show');
});

Route::middleware('simpleAuth:admin')->prefix('admin')->group(function () {
    Route::get('/', [ItemController::class, 'adminPage'])->name('admin.page');
    Route::get('/create', [ItemController::class, 'showCreate'])->name('showCreate');
    Route::post('/create', [ItemController::class, 'create'])->name('create');
    Route::get('/update/{id}', [ItemController::class, 'showUpdate'])->name('showUpdate');
    Route::post('/update/{id}', [ItemController::class, 'update'])->name('update');
    Route::delete('/delete/{id}', [ItemController::class, 'delete'])->name('delete');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');