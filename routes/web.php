<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\AdminController;

// Halaman utama (Visitor)
Route::get('/', [ProductController::class, 'index'])->name('home');

// Produk & Kategori (Customer & Visitor)
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');
Route::get('/categories/{id}', [CategoryController::class, 'show'])->name('categories.show');

// Middleware auth (hanya Customer yang login)
Route::middleware(['auth'])->group(function () {

    // Profil User
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Cart
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

    // Order & Payment
    Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');
    Route::post('/order/place', [OrderController::class, 'placeOrder'])->name('order.place');
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::post('/orders/{id}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');

    // Feedback
    Route::post('/feedback/{productId}', [FeedbackController::class, 'store'])->name('feedback.store');
});

// Admin Panel (role-based, hanya admin)
Route::middleware(['auth', 'is_admin'])->group(function () {

    // Dashboard Admin
    Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    // Kelola Produk
    Route::resource('/admin/products', ProductController::class);

    // Kelola Kategori
    Route::resource('/admin/categories', CategoryController::class);

    // Kelola Order
    Route::get('/admin/orders', [AdminController::class, 'orders'])->name('admin.orders');
    Route::post('/admin/orders/{id}/ship', [AdminController::class, 'shipOrder'])->name('admin.orders.ship');

    // Kelola Customer
    Route::get('/admin/customers', [AdminController::class, 'customers'])->name('admin.customers');

    // Guest Book (opsional sesuai use case)
    Route::get('/admin/guestbook', [AdminController::class, 'guestbook'])->name('admin.guestbook');
    Route::delete('/admin/guestbook/{id}', [AdminController::class, 'deleteGuestbook'])->name('admin.guestbook.delete');
});

// Auth route (login, register, dsb)
require __DIR__.'/auth.php';
