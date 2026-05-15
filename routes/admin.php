<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Backend\AuthController;
use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\Backend\CategoryController;
use App\Http\Controllers\Backend\BrandController;
use App\Http\Controllers\Backend\AttributeController;
use App\Http\Controllers\Backend\ProductController;
use App\Http\Controllers\Backend\AdminVendorApprovalController;
use App\Http\Controllers\Backend\DeveloperController;
use App\Http\Controllers\Backend\TagController;
use App\Http\Controllers\Backend\PromotionController;
use App\Http\Controllers\Backend\AdminReportController;
use App\Http\Controllers\Backend\AdminOrderController;
use App\Http\Controllers\Backend\MediaController;
use App\Http\Controllers\Backend\BannerController;
use App\Http\Controllers\Backend\BlogCategoryController;
use App\Http\Controllers\Backend\BlogPostController;
use App\Http\Controllers\Backend\PageController;
use App\Http\Controllers\Backend\FaqController;
use App\Http\Controllers\Backend\SettingsController;
use App\Http\Controllers\Backend\ReturnReasonController;
use App\Http\Controllers\Backend\AdminInquiryController;

// Admin Auth (Guest)
Route::middleware('guest:admin')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

// Admin Auth (Protected)
Route::middleware('auth:admin')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Admin Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');


    // AJAX Utilities
    Route::get('/categories/attributes', [CategoryController::class, 'getAttributes'])->name('categories.attributes');

    // Catalog Management
    Route::post('products/bulk-price-update', [ProductController::class, 'bulkPriceUpdate'])->name('products.bulk-price-update');
    Route::resource('products', ProductController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('brands', BrandController::class);
    Route::resource('tags', TagController::class);
    Route::resource('attributes', AttributeController::class);
    Route::resource('promotions', PromotionController::class);
    Route::resource('banners', BannerController::class);
    Route::resource('blog-categories', BlogCategoryController::class);
    Route::resource('blog-posts', BlogPostController::class);
    Route::resource('pages', PageController::class);
    Route::post('pages/{page}/sections/sync', [PageController::class, 'syncSections'])->name('pages.sections.sync');
    Route::resource('faqs', FaqController::class);
    Route::resource('orders', AdminOrderController::class);
    Route::post('orders/{order}/update-status', [AdminOrderController::class, 'updateStatus'])->name('orders.update-status');
    Route::post('orders/item/{id}/update-status', [AdminOrderController::class, 'updateItemStatus'])->name('orders.item.update-status');
    Route::resource('reviews', \App\Http\Controllers\Backend\ReviewController::class);
    Route::post('reviews/{review}/status', [\App\Http\Controllers\Backend\ReviewController::class, 'updateStatus'])->name('reviews.status');

    // Shipments
    Route::get('/shipments', [\App\Http\Controllers\Backend\AdminShipmentController::class, 'index'])->name('shipments.index');
    Route::get('/shipments/{id}', [\App\Http\Controllers\Backend\AdminShipmentController::class, 'show'])->name('shipments.show');
    Route::post('/shipments/bulk-delivered', [\App\Http\Controllers\Backend\AdminShipmentController::class, 'bulkMarkDelivered'])->name('shipments.bulk-delivered');
    Route::post('/shipments/{id}/delivered', [\App\Http\Controllers\Backend\AdminShipmentController::class, 'markDelivered'])->name('shipments.mark-delivered');

    // Returns
    Route::get('/returns', [\App\Http\Controllers\Backend\AdminReturnController::class, 'index'])->name('returns.index');
    Route::get('/returns/{id}', [\App\Http\Controllers\Backend\AdminReturnController::class, 'show'])->name('returns.show');
    Route::post('/returns/{id}/approve', [\App\Http\Controllers\Backend\AdminReturnController::class, 'approve'])->name('returns.approve');
    Route::post('/returns/{id}/reject', [\App\Http\Controllers\Backend\AdminReturnController::class, 'reject'])->name('returns.reject');
    Route::post('/returns/{id}/receive', [\App\Http\Controllers\Backend\AdminReturnController::class, 'receive'])->name('returns.receive');
    Route::post('/returns/{id}/qc', [\App\Http\Controllers\Backend\AdminReturnController::class, 'processQC'])->name('returns.qc');

    // Inquiry Management
    Route::group(['prefix' => 'inquiries', 'as' => 'inquiries.'], function () {
        Route::get('/', [AdminInquiryController::class, 'index'])->name('index');
        Route::get('/{id}', [AdminInquiryController::class, 'show'])->name('show');
        Route::post('/{id}/status', [AdminInquiryController::class, 'updateStatus'])->name('status.update');
        Route::delete('/{id}', [AdminInquiryController::class, 'destroy'])->name('destroy');
    });

    // Masters Management
    Route::resource('hsn-sacs', \App\Http\Controllers\Backend\HsnSacController::class);
    Route::resource('uoms', \App\Http\Controllers\Backend\UomController::class);
    Route::resource('tax-groups', \App\Http\Controllers\Backend\TaxGroupController::class);
    Route::resource('countries', \App\Http\Controllers\Backend\CountryController::class);
    Route::resource('states', \App\Http\Controllers\Backend\StateController::class);
    Route::resource('return-reasons', ReturnReasonController::class);

    // Media Library
    Route::group(['prefix' => 'media', 'as' => 'media.'], function () {
        Route::get('/', [MediaController::class, 'index'])->name('index');
        Route::post('/upload', [MediaController::class, 'upload'])->name('upload');
        Route::delete('/{media}', [MediaController::class, 'destroy'])->name('destroy');
        Route::get('/list', [MediaController::class, 'list'])->name('list'); // For AJAX picker
    });

    // Financial & Accounting
    Route::group(['prefix' => 'financial', 'as' => 'financial.'], function () {
        Route::get('/', [\App\Http\Controllers\Backend\FinancialController::class, 'adminAccounting'])->name('index');
        Route::post('/payout/{id}/process', [\App\Http\Controllers\Backend\FinancialController::class, 'processPayout'])->name('payout.process');
    });

    // Reports Management
    Route::group(['prefix' => 'reports', 'as' => 'reports.'], function () {
        Route::get('/customers', [AdminReportController::class, 'customers'])->name('customers');
    });

    // Settings Management
    Route::group(['prefix' => 'settings', 'as' => 'settings.'], function () {
        Route::get('/', [SettingsController::class, 'index'])->name('index');
        Route::post('/update', [SettingsController::class, 'update'])->name('update');
        Route::post('/payment/{id}', [SettingsController::class, 'updatePaymentGateway'])->name('payment.update');
        Route::post('/social/{id}', [SettingsController::class, 'updateSocialLogin'])->name('social.update');
        Route::get('/cache/clear', [SettingsController::class, 'clearCache'])->name('cache.clear');
        Route::post('/maintenance/toggle', [SettingsController::class, 'toggleMaintenance'])->name('maintenance.toggle');
    });

    // Developer Tools
    Route::group(['prefix' => 'developer', 'as' => 'developer.'], function () {
        Route::get('/settings', [DeveloperController::class, 'index'])->name('index');
        Route::post('/clear-cache', [DeveloperController::class, 'clearCache'])->name('clearCache');
        Route::post('/storage-link', [DeveloperController::class, 'storageLink'])->name('storageLink');
        Route::post('/truncate-tables', [DeveloperController::class, 'truncateTables'])->name('truncateTables');
    });
});
