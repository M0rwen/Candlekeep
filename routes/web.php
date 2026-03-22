<?php

use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class , 'index'])->name('home');

// Public product routes
Route::get('products', [ProductController::class , 'index'])->name('products.index');
Route::get('products/search', [ProductController::class , 'search'])->name('products.search');
Route::get('products/{product}', [ProductController::class , 'show'])->name('products.show');

Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class , 'showLoginForm'])->name('login');
    Route::post('login', [AuthController::class , 'login']);
    Route::get('register', [AuthController::class , 'showRegisterForm'])->name('register');
    Route::post('register', [AuthController::class , 'register']);
});

Route::post('logout', [AuthController::class , 'logout'])->name('logout')->middleware('auth');

// Email verification: notice (must be auth to see/resend), verify (signed URL, no auth), resend (auth)
Route::get('email/verify', [EmailVerificationController::class , 'notice'])->middleware('auth')->name('verification.notice');
Route::get('email/verify/{id}/{hash}', [EmailVerificationController::class , 'verify'])->middleware('signed')->name('verification.verify');
Route::post('email/verification-notification', [EmailVerificationController::class , 'resend'])->middleware('auth')->name('verification.send');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('profile', [ProfileController::class , 'edit'])->name('profile.edit');
    Route::put('profile', [ProfileController::class , 'update'])->name('profile.update');

    // Cart
    Route::get('cart', [CartController::class , 'index'])->name('cart.index');
    Route::post('cart/add', [CartController::class , 'add'])->name('cart.add');
    Route::put('cart', [CartController::class , 'update'])->name('cart.update');
    Route::post('cart/remove', [CartController::class , 'remove'])->name('cart.remove');
    Route::post('cart/clear', [CartController::class , 'clear'])->name('cart.clear');

    // Checkout
    Route::post('checkout/prepare', [CheckoutController::class , 'prepare'])->name('checkout.prepare');
    Route::get('checkout', [CheckoutController::class , 'index'])->name('checkout.index');
    Route::post('checkout', [CheckoutController::class , 'process'])->name('checkout.process');

    // Reviews
    Route::post('products/{product}/reviews', [ReviewController::class , 'store'])->name('reviews.store');
    Route::put('reviews/{review}', [ReviewController::class , 'update'])->name('reviews.update');
    Route::get('reviews', [ReviewController::class , 'index'])->name('reviews.index');

    // Orders
    Route::post('orders', [OrderController::class , 'store'])->name('orders.store');
    Route::get('orders', [OrderController::class , 'index'])->name('orders.index');
    Route::get('orders/{order}', [OrderController::class , 'show'])->name('orders.show');
    Route::get('orders/{order}/receipt', [OrderController::class , 'downloadReceipt'])->name('orders.receipt');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'verified', 'admin'])->group(function () {
    Route::post('products/import', [AdminProductController::class , 'import'])->name('products.import');
    Route::get('products-trash', [AdminProductController::class , 'trash'])->name('products.trash');
    Route::post('products/{id}/restore', [AdminProductController::class , 'restore'])->name('products.restore');
    Route::delete('products/{id}/force-delete', [AdminProductController::class , 'forceDelete'])->name('products.force-delete');
    Route::resource('products', AdminProductController::class);

    Route::resource('categories', App\Http\Controllers\Admin\CategoryController::class)->except(['show']);

    Route::resource('users', UserController::class)->except(['show']);

    // Reviews management
    Route::get('reviews', [AdminReviewController::class , 'index'])->name('reviews.index');
    Route::delete('reviews/{review}', [AdminReviewController::class , 'destroy'])->name('reviews.destroy');

    // Order management
    Route::get('orders', [OrderController::class , 'adminIndex'])->name('orders.index');
    Route::put('orders/{order}/status', [OrderController::class , 'updateStatus'])->name('orders.update-status');
    Route::delete('orders/{order}', [OrderController::class , 'destroy'])->name('orders.destroy');

    // Reports (MP7)
    Route::get('reports', [App\Http\Controllers\Admin\ReportController::class , 'index'])->name('reports.index');
    Route::get('reports/sales', [App\Http\Controllers\Admin\ReportController::class , 'salesData'])->name('reports.sales-data');
    Route::get('reports/products', [App\Http\Controllers\Admin\ReportController::class , 'productData'])->name('reports.product-data');
});
