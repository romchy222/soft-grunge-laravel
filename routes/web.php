<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CartOrderController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\ComposeController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InfoController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog');
Route::get('/catalog/{id}', [ProductController::class, 'show'])->whereNumber('id')->name('product.show');

Route::get('/compose', [ComposeController::class, 'index'])->name('compose');
Route::post('/compose/save', [ComposeController::class, 'save'])->name('compose.save');

Route::get('/cart', [CartOrderController::class, 'cart'])->name('cart');
Route::get('/favorites', [CartOrderController::class, 'favorites'])->name('favorites');
Route::get('/orders', [CartOrderController::class, 'orders'])->name('orders');
Route::get('/api/products', [CartOrderController::class, 'productsJson'])->name('api.products');
Route::post('/api/orders/create', [CartOrderController::class, 'createOrder'])->name('orders.create');

Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
Route::post('/profile/otp/request', [ProfileController::class, 'requestOtp'])->name('profile.otp.request');
Route::post('/profile/otp/verify', [ProfileController::class, 'verifyOtp'])->name('profile.otp.verify');
Route::post('/profile/save', [ProfileController::class, 'saveProfile'])->name('profile.save');
Route::post('/profile/logout', [ProfileController::class, 'logout'])->name('profile.logout');

Route::get('/info', [InfoController::class, 'index'])->name('info');
Route::get('/info/faq', [InfoController::class, 'faq'])->name('info.faq');

// Admin & Content Manager routes (strict RBAC per AGENTS.md)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminController::class, 'loginForm'])->name('login');
    Route::post('/login', [AdminController::class, 'login'])->name('login.submit');
    Route::get('/2fa', [AdminController::class, 'show2faForm'])->name('2fa');
    Route::post('/2fa', [AdminController::class, 'verify2fa'])->name('2fa.verify');

    Route::middleware(['auth', 'role:admin,content_manager'])->group(function () {
        Route::get('/products', [AdminController::class, 'products'])->name('products');
        Route::post('/products/{product}', [AdminController::class, 'updateProduct'])->name('products.update');
    });

    Route::middleware(['auth', 'role:admin'])->group(function () {
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::post('/sync-catalog', [AdminController::class, 'syncCatalog'])->name('sync');
    });
});
