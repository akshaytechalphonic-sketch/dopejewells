<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Backend\AuthController;
use App\Http\Controllers\Backend\VendorRegistrationController;
use App\Http\Controllers\Backend\VendorOnboardingController;
use App\Http\Controllers\Backend\VendorDashboardController;
use App\Http\Controllers\Backend\VendorOrderController;
use App\Http\Controllers\Backend\VendorProfileController;
use App\Http\Controllers\Backend\VendorShipmentController;
use App\Http\Controllers\Backend\ProductController;
use App\Http\Controllers\Backend\CategoryController;
use App\Http\Controllers\Backend\VendorReturnController;

// Seller Auth (Guest)
Route::middleware('guest:seller')->group(function () {
    Route::get('/login', [AuthController::class, 'showSellerLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/register', [VendorRegistrationController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [VendorRegistrationController::class, 'register'])->name('register.submit');
});

// Seller Auth (Protected)
Route::middleware(['auth:seller'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout'); // Using shared logout

    // Onboarding
    Route::get('/onboarding', [VendorOnboardingController::class, 'show'])->name('onboarding');
    Route::post('/onboarding/update', [VendorOnboardingController::class, 'update'])->name('onboarding.update');
    Route::post('/onboarding/upload', [VendorOnboardingController::class, 'uploadDocument'])->name('onboarding.upload');

    // Dashboard & Profile (Protected by Onboarding Middleware)
    Route::middleware(['vendor.onboarding'])->group(function () {
        Route::get('/dashboard', [VendorDashboardController::class, 'index'])->name('dashboard');

        Route::get('/orders', [VendorOrderController::class, 'index'])->name('orders.index');
        Route::post('/orders/bulk-action', [VendorOrderController::class, 'bulkAction'])->name('orders.bulk-action');
        Route::get('/orders/{id}/items', [VendorOrderController::class, 'getItems'])->name('orders.items');
        Route::get('/orders/{id}', [VendorOrderController::class, 'show'])->name('orders.show');
        Route::get('/orders/{id}/fulfillment', [VendorOrderController::class, 'fulfillment'])->name('orders.fulfillment');
        Route::get('/orders/{id}/print-label/{type}', [VendorOrderController::class, 'printLabel'])->name('orders.print-label');
        Route::post('/orders/{id}/update-status', [VendorOrderController::class, 'updateStatus'])->name('orders.update-status');
        Route::post('/orders/item/{id}/update-status', [VendorOrderController::class, 'updateItemStatus'])->name('orders.update-item-status');
        Route::post('/orders/{id}/cancel', [VendorOrderController::class, 'cancel'])->name('orders.cancel');
        Route::post('/orders/item/{id}/cancel', [VendorOrderController::class, 'cancelItem'])->name('orders.cancel-item');

        Route::get('/shipments', [VendorShipmentController::class, 'index'])->name('shipments.index');
        Route::get('/shipments/{id}', [VendorShipmentController::class, 'show'])->name('shipments.show');
        Route::post('/shipments/bulk-delivered', [VendorShipmentController::class, 'bulkMarkDelivered'])->name('shipments.bulk-delivered');
        Route::post('/shipments/{id}/delivered', [VendorShipmentController::class, 'markDelivered'])->name('shipments.mark-delivered');

        Route::get('/returns', [VendorReturnController::class, 'index'])->name('returns.index');
        Route::get('/returns/{id}', [VendorReturnController::class, 'show'])->name('returns.show');
        Route::post('/returns/{id}/approve', [VendorReturnController::class, 'approve'])->name('returns.approve');
        Route::post('/returns/{id}/reject', [VendorReturnController::class, 'reject'])->name('returns.reject');
        Route::post('/returns/{id}/receive', [VendorReturnController::class, 'receive'])->name('returns.receive');
        Route::post('/returns/{id}/qc', [VendorReturnController::class, 'processQC'])->name('returns.qc');

        Route::get('/profile', [VendorProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [VendorProfileController::class, 'update'])->name('profile.update');

        // Financial & Wallet
        Route::get('/wallet', [\App\Http\Controllers\Backend\FinancialController::class, 'vendorWallet'])->name('wallet');
        Route::post('/wallet/payout', [\App\Http\Controllers\Backend\FinancialController::class, 'requestPayout'])->name('wallet.payout');

        // Seller Product Management
        Route::post('products/bulk-price-update', [ProductController::class, 'bulkPriceUpdate'])->name('products.bulk-price-update');
        Route::resource('products', ProductController::class);
        Route::resource('promotions', \App\Http\Controllers\Backend\VendorPromotionController::class);
        Route::get('/categories/attributes', [CategoryController::class, 'getAttributes'])->name('categories.attributes');
    });
});
