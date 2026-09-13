<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\DeckController;
use App\Http\Controllers\WheelController;
use App\Http\Controllers\TruckController;
use App\Http\Controllers\GriptapeController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CustomerAuthController;
use App\Http\Controllers\CustomerAccountController;
use App\Http\Controllers\ShowcaseController;
use App\Http\Controllers\ShippingController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\AdminDesignImageController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes (Pengguna)
|--------------------------------------------------------------------------
| Semua halaman utama bisa diakses tanpa login.
| Login hanya untuk admin dashboard.
*/
Route::get('/', [HomeController::class, 'index'])->name('home');

// Deck
Route::get('/deck-selection', [DeckController::class, 'selection'])->name('deck.selection');
Route::get('/decks', [DeckController::class, 'customize'])->name('deck.customize');
Route::post('/deck/add-to-cart', [DeckController::class, 'storeCustomization'])->name('deck.addToCart');

// Wheels
Route::get('/wheels-selection', [WheelController::class, 'selection'])->name('wheel.selection');
Route::get('/wheels', [WheelController::class, 'customize'])->name('wheel.customize');
Route::post('/wheel/add-to-cart', [WheelController::class, 'addToCart'])->name('wheel.addToCart');
Route::post('/wheel/customize/add', [WheelController::class, 'storeCustomization'])->name('wheel.storeCustomization');

// Trucks (no customization, buy only)
Route::get('/trucks-selection', [TruckController::class, 'selection'])->name('truck.selection');
Route::get('/standard', [TruckController::class, 'detail'])->defaults('type', 'standard')->name('truck.standard');
Route::get('/hollow', [TruckController::class, 'detail'])->defaults('type', 'hollow')->name('truck.hollow');
Route::get('/titanium', [TruckController::class, 'detail'])->defaults('type', 'titanium')->name('truck.titanium');
Route::post('/truck/add-to-cart', [TruckController::class, 'addToCart'])->name('truck.addToCart');

// Griptape
Route::get('/griptape-selection', [GriptapeController::class, 'selection'])->name('griptape.selection');
Route::get('/griptape', [GriptapeController::class, 'customize'])->name('griptape.customize');
Route::post('/griptape/add-to-cart', [GriptapeController::class, 'addToCart'])->name('griptape.addToCart');
Route::post('/griptape/customize/add', [GriptapeController::class, 'storeCustomization'])->name('griptape.storeCustomization');

// Cart (session-based, no login required)
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::patch('/cart/{cartItemIndex}', [CartController::class, 'updateQuantity'])->name('cart.update');
Route::delete('/cart/{cartItemIndex}', [CartController::class, 'remove'])->name('cart.remove');

// Checkout & Orders (no login required)
Route::post('/checkout', [CheckoutController::class, 'process'])->name('checkout.process');
Route::get('/order/{orderNumber}/confirmation', [OrderController::class, 'confirmation'])->name('order.confirmation');
Route::post('/order/{orderNumber}/upload-proof', [OrderController::class, 'uploadProof'])->name('order.uploadProof');
Route::get('/order/{orderNumber}/status', [OrderController::class, 'status'])->name('order.status');

// Showcase
Route::get('/showcase', [ShowcaseController::class, 'index'])->name('showcase');
Route::post('/showcase/upload', [ShowcaseController::class, 'store'])->name('showcase.store');
Route::post('/showcase/{id}/like', [ShowcaseController::class, 'toggleLike'])->name('showcase.like');

// Shipping / Ongkir (RajaOngkir)
Route::get('/shipping/provinces', [ShippingController::class, 'provinces'])->name('shipping.provinces');
Route::get('/shipping/cities', [ShippingController::class, 'cities'])->name('shipping.cities');
Route::post('/shipping/cost', [ShippingController::class, 'cost'])->name('shipping.cost');

/*
|--------------------------------------------------------------------------
| Customer Auth Routes
|--------------------------------------------------------------------------
| Separate auth system for customers (not admin).
| Login at /account/login, Register at /account/register.
*/

// Customer Auth (only for guests — redirect if already logged in)
Route::middleware('customer.guest')->group(function () {
    Route::get('/account/register', [CustomerAuthController::class, 'showRegister'])->name('customer.register');
    Route::post('/account/register', [CustomerAuthController::class, 'register']);
    Route::get('/account/login', [CustomerAuthController::class, 'showLogin'])->name('customer.login');
    Route::post('/account/login', [CustomerAuthController::class, 'login']);
});

// Customer Dashboard (only for logged-in customers)
Route::middleware('auth:customer')->group(function () {
    Route::post('/account/logout', [CustomerAuthController::class, 'logout'])->name('customer.logout');
    Route::get('/account/orders', [CustomerAccountController::class, 'orders'])->name('customer.orders');
    Route::get('/account/profile', [CustomerAccountController::class, 'profile'])->name('customer.profile');
    Route::put('/account/profile', [CustomerAccountController::class, 'updateProfile'])->name('customer.profile.update');

    // After-sales: Complaints
    Route::get('/account/complaints', [ComplaintController::class, 'index'])->name('customer.complaints');
    Route::get('/account/complaints/create', [ComplaintController::class, 'create'])->name('customer.complaints.create');
    Route::post('/account/complaints', [ComplaintController::class, 'store'])->name('customer.complaints.store');
    Route::get('/account/complaints/{id}', [ComplaintController::class, 'show'])->name('customer.complaints.show');
});

/*
|--------------------------------------------------------------------------
| Admin Auth Routes
|--------------------------------------------------------------------------
| Filament handles /admin and /admin/login natively via AdminPanelProvider.
| Do NOT define a custom 'login' route here — it conflicts with Filament.
*/

// Logout for admin
Route::post('/logout', function () {
    auth()->logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->name('logout')->middleware('auth');

// Admin: Download customer design images (auth-protected)
Route::get('/admin/design-image/download', [AdminDesignImageController::class, 'download'])
    ->name('admin.design-image.download')
    ->middleware('auth');
