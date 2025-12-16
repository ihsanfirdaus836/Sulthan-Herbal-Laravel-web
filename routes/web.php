<?php
namespace App\Http\Controllers\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\SignupController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductCreateController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\AddressController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\ForgotPasswordController;


// ===================== PUBLIC ROUTES =====================

// Static Pages
Route::get('/about', function () {
    return view('about');
})->name('about');

// Auth Routes
Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.store');

Route::get('/signup', [SignupController::class, 'show'])->name('signup');
Route::post('/signup', [SignupController::class, 'register'])->name('signup.store');

Route::post('/logout', [LogoutController::class, 'logout'])->name('logout')->middleware('auth');

// Product Routes (Public)
Route::get('/', [ProductController::class, 'index'])->name('home');
Route::get('/product/{id}', [ProductController::class, 'show'])->name('product.show');

// ===================== AUTHENTICATED USER ROUTES =====================

Route::middleware('auth')->group(function () {
    
    // ========== CART ROUTES ==========
    Route::prefix('cart')->name('cart.')->group(function () {
        Route::get('/', [CartController::class, 'index'])->name('index');
        Route::post('/store', [CartController::class, 'store'])->name('store');
        Route::post('/{cartItem}/update', [CartController::class, 'update'])->name('update');
        Route::delete('/{cartItem}', [CartController::class, 'destroy'])->name('destroy');
        Route::delete('/bulk-delete', [CartController::class, 'bulkDelete'])->name('bulkDelete');
        Route::post('/buy-now/{product}', [CartController::class, 'buyNow'])->name('buyNow');
    });

    // ========== CHECKOUT ROUTES ==========
    Route::prefix('checkout')->name('checkout.')->group(function () {
        Route::get('/', [CheckoutController::class, 'index'])->name('index');
        Route::post('/', [CheckoutController::class, 'store'])->name('store');
    });

    // Order Success Page
    Route::get('/order/success/{orderId}', [CheckoutController::class, 'success'])->name('order.success');

    // ========== ORDER ROUTES (USER) ==========
    Route::prefix('pesanan')->name('orders.')->group(function () {
        Route::get('/', [OrderController::class, 'index'])->name('index');
        Route::get('/{id}', [OrderController::class, 'show'])->name('show');
        Route::post('/{id}/pay', [OrderController::class, 'pay'])->name('pay');
        Route::post('/{id}/cancel', [OrderController::class, 'cancel'])->name('cancel');
        Route::post('/{id}/confirm', [OrderController::class, 'confirmReceived'])->name('confirm');
    });

    // ========== ADDRESS ROUTES ==========
    Route::prefix('address')->name('address.')->group(function () {
        Route::get('/', [AddressController::class, 'index'])->name('index');
        Route::post('/store', [AddressController::class, 'store'])->name('store');           // ✅
        Route::patch('/{address}', [AddressController::class, 'update'])->name('update');
        Route::delete('/{address}', [AddressController::class, 'destroy'])->name('destroy');
        Route::post('/{address}/set-default', [AddressController::class, 'setDefault'])->name('setDefault');  // ✅
    });


    // ========== ✅ PROFILE ROUTES (TAMBAHKAN INI) ==========
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'show'])->name('show');
        Route::get('/edit', [ProfileController::class, 'edit'])->name('edit');
        Route::post('/update', [ProfileController::class, 'update'])->name('update');
    });
    
});
// ===== FORGOT PASSWORD ROUTES =====
    // Tampilkan form forgot password
        Route::get('forgot-password', [ForgotPasswordController::class, 'showForgotForm'])
            ->name('password.request');
        
        // Submit email untuk request reset link
        Route::post('forgot-password', [ForgotPasswordController::class, 'sendResetLink'])
            ->name('password.email');
        
        // Tampilkan form reset password (dari link di email)
        Route::get('reset-password/{token}', [ForgotPasswordController::class, 'showResetForm'])
            ->name('password.reset');
        
        // Submit password baru
        Route::post('reset-password', [ForgotPasswordController::class, 'resetPassword'])
            ->name('password.update');
// ===================== ADMIN ROUTES =====================

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    
    // ========== PRODUCT MANAGEMENT ==========
    Route::prefix('produk')->name('products.')->group(function () {
        Route::get('/', [ProductController::class, 'sellerList'])->name('index');
        Route::get('/create', [ProductCreateController::class, 'create'])->name('create');
        Route::post('/store', [ProductCreateController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [ProductController::class, 'edit'])->name('edit');
        Route::post('/{id}/update', [ProductController::class, 'update'])->name('update');
        Route::patch('/{id}/toggle', [ProductController::class, 'toggle'])->name('toggle');
        Route::delete('/{id}', [ProductController::class, 'destroy'])->name('destroy');
    });

    // ========== ORDER MANAGEMENT ==========
    Route::prefix('pesanan')->name('orders.')->group(function () {
        Route::get('/', [AdminOrderController::class, 'index'])->name('index');
        Route::get('/{id}', [AdminOrderController::class, 'show'])->name('show');
        Route::post('/{id}/ship', [AdminOrderController::class, 'ship'])->name('ship');
        Route::post('/{id}/status', [AdminOrderController::class, 'updateStatus'])->name('updateStatus');
    });

    

});
