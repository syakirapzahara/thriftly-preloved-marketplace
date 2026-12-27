<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CurationController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Buyer\AddressController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OfferController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\Seller\ProductController as SellerProductController;
use Illuminate\Support\Facades\Route;

// Language Switcher (SESI-10 pattern)
Route::get('/language/{locale}', function (string $locale) {
    if (! in_array($locale, ['id', 'en'], true)) {
        abort(400);
    }

    session(['locale' => $locale]);

    return redirect()->back();
})->name('lang.switch');

// Public Landing Page, Catalog & Public Member Profiles
Route::get('/', [CatalogController::class, 'landing'])->name('home');
Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/products/{product}', [CatalogController::class, 'show'])->name('products.show');
Route::get('/u/{user:name}', [ProfileController::class, 'show'])->name('users.show');

// Guest Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1')->name('register.post');
});

// Logout & Profile
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

// Admin Routes (Middleware: auth + role:admin)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');

    // CRUD 1: Categories
    Route::resource('categories', CategoryController::class)->except(['show']);

    // Product Curation
    Route::get('/curation', [CurationController::class, 'index'])->name('curation.index');
    Route::post('/curation/{product}/approve', [CurationController::class, 'approve'])->name('curation.approve');
    Route::post('/curation/{product}/reject', [CurationController::class, 'reject'])->name('curation.reject');

    // Transaction Monitoring (Read-Only — P2P platform does not hold funds)
    Route::get('/orders', [OrderController::class, 'adminIndex'])->name('orders.index');

    // Review Moderation
    Route::get('/reviews', [ReviewController::class, 'adminIndex'])->name('reviews.index');
    Route::delete('/reviews/{review}', [ReviewController::class, 'adminDestroy'])->name('reviews.destroy');
});

// Member Dual-Role Routes (Can both Sell & Buy like Carousell — Middleware: auth + role:member)
Route::middleware(['auth', 'role:member'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'member'])->name('member.dashboard');

    // In-App Chat (Ask Seller / Coordinate Deal)
    Route::get('/messages', [ChatController::class, 'index'])->name('chat.index');
    Route::get('/messages/{product}/{user}', [ChatController::class, 'show'])->name('chat.show');
    Route::post('/messages/{product}/{user}', [ChatController::class, 'store'])->middleware('throttle:30,1')->name('chat.store');

    // Selling Area
    Route::prefix('sell')->name('seller.')->group(function () {
        // CRUD 2: Products
        Route::resource('products', SellerProductController::class)->except(['show']);

        // Incoming Offers (Nego Masuk)
        Route::get('/offers', [OfferController::class, 'sellerIndex'])->name('offers.index');
        Route::post('/offers/{offer}/accept', [OfferController::class, 'accept'])->name('offers.accept');
        Route::post('/offers/{offer}/reject', [OfferController::class, 'reject'])->name('offers.reject');
        Route::post('/offers/{offer}/revoke', [OfferController::class, 'revoke'])->name('offers.revoke');

        // Incoming Orders (Direct Deal Confirmation & Cancel)
        Route::get('/orders', [OrderController::class, 'sellerIndex'])->name('orders.index');
        Route::get('/orders/{order}', [OrderController::class, 'sellerShow'])->name('orders.show');
        Route::post('/orders/{order}/confirm', [OrderController::class, 'sellerConfirm'])->name('orders.confirm');
        Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
    });

    // Buying Area
    Route::prefix('buy')->name('buyer.')->group(function () {
        // CRUD 3: Shipping Addresses
        Route::resource('addresses', AddressController::class)->except(['show']);

        // CRUD 4: Offers (Nego Saya)
        Route::get('/offers', [OfferController::class, 'buyerIndex'])->name('offers.index');
        Route::post('/products/{product}/offers', [OfferController::class, 'store'])->middleware('throttle:20,1')->name('offers.store');
        Route::get('/offers/{offer}/edit', [OfferController::class, 'edit'])->name('offers.edit');
        Route::put('/offers/{offer}', [OfferController::class, 'update'])->name('offers.update');
        Route::delete('/offers/{offer}', [OfferController::class, 'destroy'])->name('offers.destroy');

        // Transaction: Direct Deal Checkout & Orders
        Route::get('/checkout/{product}', [OrderController::class, 'checkout'])->name('checkout.show');
        Route::post('/checkout/{product}', [OrderController::class, 'store'])->name('checkout.store');
        Route::get('/orders', [OrderController::class, 'buyerIndex'])->name('orders.index');
        Route::get('/orders/{order}', [OrderController::class, 'buyerShow'])->name('orders.show');
        Route::post('/orders/{order}/confirm', [OrderController::class, 'confirmReceived'])->name('orders.confirm-received');
        Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');

        // CRUD 5: Reviews
        Route::get('/reviews', [ReviewController::class, 'buyerIndex'])->name('reviews.index');
        Route::get('/orders/{order}/review', [ReviewController::class, 'create'])->name('reviews.create');
        Route::post('/orders/{order}/review', [ReviewController::class, 'store'])->name('reviews.store');
        Route::get('/reviews/{review}/edit', [ReviewController::class, 'edit'])->name('reviews.edit');
        Route::put('/reviews/{review}', [ReviewController::class, 'update'])->name('reviews.update');
        Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
    });
});
