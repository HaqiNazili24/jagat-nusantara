<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CustomerController;

Route::get('/', [CustomerController::class, 'home']);

Route::get('/login', [LoginController::class, 'index']);
Route::post('/login-proses', [LoginController::class, 'login']);
Route::get('/dashboard', [LoginController::class, 'dashboard']);
Route::get('/logout', [LoginController::class, 'logout']);

Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/create', [ProductController::class, 'create']);
Route::post('/products/store', [ProductController::class, 'store']);
Route::get('/products/edit/{id}', [ProductController::class, 'edit']);
Route::post('/products/update/{id}', [ProductController::class, 'update']);
Route::get('/products/delete/{id}', [ProductController::class, 'delete']);

Route::get('/inventory', [InventoryController::class, 'index']);
Route::get('/inventory/create', [InventoryController::class, 'create']);
Route::post('/inventory/store', [InventoryController::class, 'store']);

Route::get('/orders', [OrderController::class, 'index']);

Route::get('/register', [CustomerController::class, 'register']);
Route::post('/register-proses', [CustomerController::class, 'registerProses']);

Route::get('/customer-login', [CustomerController::class, 'login']);
Route::post('/customer-login-proses', [CustomerController::class, 'loginProses']);

Route::get('/shop', [CustomerController::class, 'shop']);
Route::get('/customer-logout', [CustomerController::class, 'logout']);

Route::get('/add-to-cart/{id}', [CustomerController::class, 'addToCart']);
Route::get('/cart', [CustomerController::class, 'cart']);
Route::get('/remove-cart/{id}', [CustomerController::class, 'removeCart']);

Route::get('/checkout', [CustomerController::class, 'checkout']);
Route::post('/checkout-proses', [CustomerController::class, 'checkoutProses']);
Route::get('/orders/selesai/{id}',
    [OrderController::class, 'selesai']);