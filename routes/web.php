<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\UserOrderController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminSearchController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ProfileController;
use App\Http\Middleware\AdminMiddleware;

// ================= LIVE SEARCH =================
Route::get('/search', [ProductController::class, 'liveSearch'])->name('products.search');

// ================= PUBLIC ROUTES =================

// Home
Route::get('/', [ProductController::class, 'home'])->name('home');

// All products
Route::get('/products', [ProductController::class, 'index'])->name('products.index');

// Products by category
Route::get('/products/category/{slug}', [ProductController::class, 'category'])->name('products.category');

// Single product
Route::get('/products/{slug}', [ProductController::class, 'show'])->name('products.show');

// About
Route::view('/about', 'about')->name('about');

// Contact
Route::get('/contact', fn() => view('contact'))->name('contact');
Route::post('/contact/send', [ContactController::class, 'store'])->name('contact.send');

// ================= AUTH ROUTES =================

// Register
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

// Login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ================= USER PROFILE ROUTES =================
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/info', [ProfileController::class, 'show'])->name('profile.info');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/profile/address', [ProfileController::class, 'address'])->name('profile.address');
    Route::post('/profile/address/update', [ProfileController::class, 'updateAddress'])->name('profile.update.address');
    Route::get('/profile/password', [ProfileController::class, 'password'])->name('profile.password');
    Route::post('/profile/password/update', [ProfileController::class, 'updatePassword'])->name('profile.updatePassword');
    Route::get('/profile/delete', [ProfileController::class, 'delete'])->name('profile.delete');
    Route::delete('/profile/destroy', [ProfileController::class, 'destroy'])->name('profile.destroy');
    // web.php
Route::patch('/profile/avatar', [App\Http\Controllers\ProfileController::class, 'updateAvatar'])
->name('profile.update.avatar')
->middleware('auth');

});

// ================= ADMIN LOGIN =================
Route::prefix('admin')->group(function () {
    Route::get('/login', [AuthController::class, 'showAdminLogin'])->name('admin.login');
    Route::post('/login', [AuthController::class, 'adminLogin'])->name('admin.login.submit');
});

// ================= OTP =================
Route::get('/verify-otp', [AuthController::class, 'showVerifyOtpPage'])->name('verify.otp.page');
Route::post('/verify-otp', [AuthController::class, 'verifyOtp'])->name('verify.otp');
Route::post('/resend-otp', [AuthController::class, 'resendOtp'])->name('otp.resend');

// ================= PASSWORD RESET =================
Route::get('/password/forgot', [AuthController::class, 'showForgotForm'])->name('password.request');
Route::post('/password/email', [AuthController::class, 'sendResetLink'])->name('password.email');
Route::get('/password/reset/{token}', [AuthController::class, 'showResetForm'])->name('password.reset');
Route::post('/password/reset', [AuthController::class, 'resetPassword'])->name('password.update');

// ================= CART ROUTES =================
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

// ================= USER ORDERS + CHECKOUT =================
Route::middleware('auth')->group(function () {

    Route::get('/orders', [UserOrderController::class, 'userOrders'])->name('orders.index');
    Route::get('/orders/{id}', [UserOrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{id}/cancel', [UserOrderController::class, 'cancelOrder'])->name('orders.cancel');

    // PDF download route
    Route::get('/orders/{id}/pdf', [UserOrderController::class, 'downloadReceipt'])->name('orders.pdf');

    Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');
    Route::post('/checkout/place', [CheckoutController::class, 'placeOrder'])->name('checkout.place');
    Route::get('/order/thankyou/{id}', [CheckoutController::class, 'thankyou'])->name('order.thankyou');
    Route::post('/checkout/buy-now/{id}', [CheckoutController::class, 'buyNow'])->name('checkout.buyNow');
});

// ================= ADMIN ROUTES =================
Route::prefix('admin')
    ->middleware(['auth', AdminMiddleware::class])
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

        Route::prefix('products')->name('products.')->group(function () {
            Route::get('/', [ProductController::class, 'adminIndex'])->name('index');
            Route::get('/create', [ProductController::class, 'create'])->name('create');
            Route::post('/', [ProductController::class, 'store'])->name('store');
            Route::get('/{product}', [ProductController::class, 'adminShow'])->name('show');
            Route::get('/{product}/edit', [ProductController::class, 'edit'])->name('edit');
            Route::put('/{product}', [ProductController::class, 'update'])->name('update');
            Route::delete('/{product}', [ProductController::class, 'destroy'])->name('destroy');
        });

        Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{id}', [AdminOrderController::class, 'show'])->name('orders.show');
        Route::post('/orders/{id}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');

        Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
        Route::get('/customers/{id}', [CustomerController::class, 'show'])->name('customers.show');
        Route::get('/customers/{id}/edit', [CustomerController::class, 'edit'])->name('customers.edit');
        Route::put('/customers/{id}', [CustomerController::class, 'update'])->name('customers.update');

        // default destroy
        Route::delete('/customers/{id}', [CustomerController::class, 'destroy'])->name('customers.destroy');

        // delete route that matches your Blade button
        Route::delete('/customers/{id}/delete', [CustomerController::class, 'destroy'])->name('customers.delete');

        // Activate / Deactivate
        Route::post('/customers/{id}/deactivate', [CustomerController::class, 'deactivate'])->name('customers.deactivate');
        Route::post('/customers/{id}/activate', [CustomerController::class, 'activate'])->name('customers.activate');

        Route::get('/messages', [ContactController::class, 'index'])->name('messages.index');
        Route::get('/messages/{id}', [ContactController::class, 'show'])->name('messages.show');
        Route::delete('/messages/{id}', [ContactController::class, 'destroy'])->name('messages.destroy');
    });

// ================= ADMIN SEARCH =================
Route::get('/admin/search', [AdminSearchController::class, 'search'])->name('admin.search');

// ================= PAYPAL =================
Route::post('/paypal/create/{orderId}', [PaymentController::class, 'createPayment'])->name('paypal.create');
Route::get('/paypal/success', [PaymentController::class, 'paypalSuccess'])->name('paypal.success');
Route::get('/paypal/cancel', [PaymentController::class, 'paypalCancel'])->name('paypal.cancel');
