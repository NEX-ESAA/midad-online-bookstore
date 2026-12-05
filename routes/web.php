<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Store;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Melbedran\Multira\Facades\Multira;

// Every page gets a locale prefix: Arabic at "/", English at "/en/...".
Multira::routes(function () {
    Route::get('/', [Store\HomeController::class, 'index'])->name('home');
    Route::get('/books', [Store\CatalogController::class, 'index'])->name('books.index');
    Route::get('/categories/{category}', [Store\CatalogController::class, 'category'])->name('categories.show');
    Route::get('/books/{book}', [Store\BookController::class, 'show'])->name('books.show');

    Route::get('/cart', [Store\CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/{book}', [Store\CartController::class, 'store'])->name('cart.store');
    Route::patch('/cart/{book}', [Store\CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{book}', [Store\CartController::class, 'destroy'])->name('cart.destroy');

    Route::middleware('auth')->group(function () {
        Route::get('/dashboard', Store\AccountController::class)->name('dashboard');

        Route::get('/wishlist', [Store\WishlistController::class, 'index'])->name('wishlist.index');
        Route::post('/wishlist/{book}', [Store\WishlistController::class, 'toggle'])->name('wishlist.toggle');

        Route::post('/books/{book}/reviews', [Store\ReviewController::class, 'store'])->name('reviews.store');

        Route::get('/checkout', [Store\CheckoutController::class, 'create'])->name('checkout.create');
        Route::post('/checkout', [Store\CheckoutController::class, 'store'])->name('checkout.store');

        Route::get('/orders', [Store\OrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [Store\OrderController::class, 'show'])->name('orders.show');
        Route::post('/orders/{order}/cancel', [Store\OrderController::class, 'cancel'])->name('orders.cancel');
        Route::get('/orders/{order}/pay', [Store\PaymentController::class, 'create'])->name('payments.create');
        Route::post('/orders/{order}/pay', [Store\PaymentController::class, 'store'])->name('payments.store');

        Route::resource('addresses', Store\AddressController::class)->except('show');

        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    });

    Route::prefix('admin')->name('admin.')->middleware(['auth', 'can:admin.access'])->group(function () {
        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');
        Route::resource('books', Admin\BookController::class)->except('show');
        Route::resource('categories', Admin\CategoryController::class)->except('show');
        Route::get('/inventory', [Admin\InventoryController::class, 'index'])->name('inventory.index');
        Route::patch('/inventory/{book}', [Admin\InventoryController::class, 'update'])->name('inventory.update');
        Route::get('/orders', [Admin\OrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [Admin\OrderController::class, 'show'])->name('orders.show');
        Route::patch('/orders/{order}/status', [Admin\OrderController::class, 'updateStatus'])->name('orders.status');
        Route::get('/customers', [Admin\CustomerController::class, 'index'])->name('customers.index');
        Route::patch('/customers/{user}/toggle', [Admin\CustomerController::class, 'toggle'])->name('customers.toggle');
        Route::get('/reviews', [Admin\ReviewController::class, 'index'])->name('reviews.index');
        Route::patch('/reviews/{review}/approve', [Admin\ReviewController::class, 'approve'])->name('reviews.approve');
        Route::delete('/reviews/{review}', [Admin\ReviewController::class, 'destroy'])->name('reviews.destroy');
    });

    require __DIR__.'/auth.php';
});
