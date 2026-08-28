<?php

use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', [ShopController::class, 'index'])->name('products.index');
Route::get('/product/{id}', [ShopController::class, 'show'])->name('products.show');

// Cart Routes
Route::get('/cart', [ShopController::class, 'cart'])->name('cart.index');
Route::post('/cart/add/{id}', [ShopController::class, 'addToCart'])->name('cart.add');
Route::post('/cart/update/{id}', [ShopController::class, 'updateCart'])->name('cart.update');

// Checkout & Transaction Routes
Route::get('/checkout', [ShopController::class, 'checkout'])->name('checkout.index');
Route::post('/checkout/process', [ShopController::class, 'processCheckout'])->name('checkout.process');
Route::get('/transactions', [ShopController::class, 'transactions'])->name('transactions.index');
Route::get('/transactions/{id}', [ShopController::class, 'transactionDetail'])->name('transactions.show');
