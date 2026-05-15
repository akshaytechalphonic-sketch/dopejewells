<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Backend\AuthController;
use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\Backend\ProductController;

use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\ProductController as FrontProductController;
use App\Http\Controllers\Frontend\CartController;
use App\Http\Controllers\Frontend\WishlistController;
use App\Http\Controllers\Frontend\CustomerAuthController;
use App\Http\Controllers\Frontend\CustomerDashboardController;
use App\Http\Controllers\Frontend\CustomerAddressController;
use App\Http\Controllers\Frontend\StaticPageController;
use App\Http\Controllers\Frontend\BlogController;
use App\Http\Controllers\Frontend\InquiryController;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Artisan;


Route::get('/clear-cache', function () {
    Cache::flush(); // sab cache clear
    Artisan::call('cache:clear'); // Laravel cache clear

    return 'Cache cleared successfully';
});
// Public Front-end / Landing
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/products', [FrontProductController::class, 'index'])->name('frontend.products.index');
Route::get('/products/{product:slug}', [FrontProductController::class, 'show'])->name('frontend.products.show');
Route::get('/category/{category:slug}', [FrontProductController::class, 'index'])->name('frontend.category.show');
Route::get('/cart', [CartController::class, 'index'])->name('frontend.cart.index');
Route::post('/cart/add', [CartController::class, 'addToCart'])->name('frontend.cart.add');
Route::post('/cart/update', [CartController::class, 'updateQuantity'])->name('frontend.cart.update');
Route::post('/cart/remove', [CartController::class, 'removeItem'])->name('frontend.cart.remove');
Route::post('/cart/coupon', [CartController::class, 'applyCoupon'])->name('frontend.cart.coupon');
Route::delete('/cart/coupon', [CartController::class, 'removeCoupon'])->name('frontend.cart.remove-coupon');

Route::get('/checkout', [App\Http\Controllers\Frontend\CheckoutController::class, 'index'])->name('frontend.checkout.index');
Route::post('/checkout', [App\Http\Controllers\Frontend\CheckoutController::class, 'store'])->name('frontend.checkout.store');
Route::post('/checkout/payment/verify', [App\Http\Controllers\Frontend\CheckoutController::class, 'verifyPayment'])->name('frontend.checkout.payment.verify');
Route::get('/checkout/success/{orderNumber}', [App\Http\Controllers\Frontend\CheckoutController::class, 'success'])->name('frontend.checkout.success');

Route::get('/wishlist', [WishlistController::class, 'index'])->name('frontend.wishlist.index');
Route::post('/wishlist/toggle', [WishlistController::class, 'toggle'])->name('frontend.wishlist.toggle');
Route::delete('/wishlist/{item}', [WishlistController::class, 'remove'])->name('frontend.wishlist.remove');

Route::post('/reviews', [\App\Http\Controllers\Frontend\ReviewController::class, 'store'])->name('frontend.reviews.store');

// Customer Auth
Route::get('/login', [CustomerAuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [CustomerAuthController::class, 'login'])->name('login.submit');
Route::get('/register', [CustomerAuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [CustomerAuthController::class, 'register'])->name('register.submit');
Route::post('/logout', [CustomerAuthController::class, 'logout'])->name('logout');

// Customer Account Section
Route::group(['prefix' => 'account', 'as' => 'customer.', 'middleware' => 'auth:buyer'], function () {
    Route::get('/dashboard', [CustomerDashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [CustomerDashboardController::class, 'profile'])->name('profile');
    Route::post('/profile', [CustomerDashboardController::class, 'updateProfile'])->name('profile.update');

    // Address Management
    Route::get('/addresses', [CustomerAddressController::class, 'index'])->name('addresses.index');
    Route::get('/addresses/create', [CustomerAddressController::class, 'create'])->name('addresses.create');
    Route::post('/addresses', [CustomerAddressController::class, 'store'])->name('addresses.store');
    Route::get('/addresses/{address}/edit', [CustomerAddressController::class, 'edit'])->name('addresses.edit');
    Route::put('/addresses/{address}', [CustomerAddressController::class, 'update'])->name('addresses.update');
    Route::delete('/addresses/{address}', [CustomerAddressController::class, 'destroy'])->name('addresses.destroy');
    Route::post('/addresses/{address}/default', [CustomerAddressController::class, 'setDefault'])->name('addresses.set-default');

    // Orders 
    Route::get('/orders/{orderNumber}', [CustomerDashboardController::class, 'orderDetails'])->name('orders.show');
    Route::post('/orders/{orderNumber}/cancel', [CustomerDashboardController::class, 'cancelOrder'])->name('orders.cancel');
    Route::post('/orders/sub-order/{subOrderId}/cancel', [CustomerDashboardController::class, 'cancelSubOrder'])->name('orders.suborder.cancel');
    Route::post('/orders/item/{orderItemId}/cancel', [CustomerDashboardController::class, 'cancelOrderItem'])->name('orders.item.cancel');
    Route::post('/orders/item/{orderItemId}/return', [CustomerDashboardController::class, 'initiateReturn'])->name('orders.item.return');
});

Route::get('/test-event', [CustomerDashboardController::class, 'testEvent']);
// CMS Dynamic Pages
Route::get('/pages/{slug}', [App\Http\Controllers\Frontend\PageController::class, 'show'])->name('frontend.pages.show');

// Static Pages
Route::get('/about', [StaticPageController::class, 'about'])->name('frontend.about');
Route::get('/contact', [StaticPageController::class, 'contact'])->name('frontend.contact');
Route::get('/privacy-policy', [StaticPageController::class, 'privacy'])->name('frontend.privacy');
Route::get('/terms-and-conditions', [StaticPageController::class, 'terms'])->name('frontend.terms');

// Blog Routes
Route::get('/blog', [BlogController::class, 'index'])->name('frontend.blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('frontend.blog.show');

// Inquiry Routes
Route::post('/inquiry/store', [InquiryController::class, 'store'])->name('frontend.inquiry.store');
Route::get('/customize-your-own', [InquiryController::class, 'customize'])->name('frontend.customize');
