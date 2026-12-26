<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Laravel\Fortify\Http\Controllers\AuthenticatedSessionController;

// Public Controllers
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\GoogleController;
use App\Http\Controllers\CategoryController;

// User Controllers
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserOrderController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\ReviewController;

// Admin Controllers
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\CouponController;
use App\Http\Controllers\SliderController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\CountryController;
use App\Http\Controllers\Admin\CityController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SocialMediaController;
use App\Http\Controllers\Admin\ActivityController;
use App\Http\Controllers\Admin\BannedIpController;
use App\Http\Controllers\Admin\ContactController as AdminContactController;

/*
|--------------------------------------------------------------------------
| 1. HERKESE AÇIK ROTALAR (Public Routes)
|--------------------------------------------------------------------------
*/

// Anasayfa & Statik Sayfalar
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/shop', [HomeController::class, 'shop'])->name('shop');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/contact-submit', [ContactController::class, 'store'])
    ->middleware('throttle:3,1') 
    ->name('contact.store');
// Ürün Rotaları
Route::get('/product/{slug}', [HomeController::class, 'show'])->name('product.detail');
Route::get('/product/quick-view/{id}', [ProductController::class, 'quickView'])->name('product.quickView');
// Dil Değiştirme
Route::get('/language/{locale}', [App\Http\Controllers\LanguageController::class, 'switch'])->name('language.switch');
// Sepet Rotaları (Cart)
Route::controller(CartController::class)->group(function () {
    Route::get('/cart', 'cart')->name('cart');
    Route::post('/add-to-cart/{id}', 'addToCart')->name('add.to.cart');
    Route::match(['get', 'post'], '/add-to-cart/{id}', 'addToCart'); // Eski linkleri desteklemek için
    Route::patch('/update-cart', 'update')->name('update.cart');
    Route::delete('/remove-from-cart', 'remove')->name('remove.from.cart');
    Route::get('/cart/increase/{id}', 'increase')->name('cart.increase');
    Route::get('/cart/decrease/{id}', 'decrease')->name('cart.decrease');
    Route::post('/cart/apply-coupon', 'applyCoupon')->name('cart.coupon.apply');
    Route::get('/cart/remove-coupon', 'removeCoupon')->name('cart.coupon.remove');
});

// AJAX: Şehirleri getir (Checkout için Public)
Route::get('cities/by-country/{countryId}', [CityController::class, 'getByCountry'])->name('cities.by-country');

// Sosyal Medya Giriş (Google)
Route::controller(GoogleController::class)->group(function () {
    Route::get('auth/google', 'redirectToGoogle')->name('auth.google');
    Route::get('auth/google/callback', 'handleGoogleCallback');
});

// Auth Rotaları (Login, Register vs.)
require __DIR__.'/auth.php';

/*
|--------------------------------------------------------------------------
| 2. ÜYE ROTALARI (Authenticated Users) ['auth']
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'active'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');

    // Profil İşlemleri
    Route::controller(ProfileController::class)->group(function () {
        Route::get('/profile', 'edit')->name('profile.edit');
        Route::patch('/profile', 'update')->name('profile.update');
        Route::delete('/profile', 'destroy')->name('profile.destroy');
    });

    // Favoriler (Wishlist)
    Route::controller(WishlistController::class)->group(function () {
        Route::get('/wishlist', 'index')->name('wishlist.index');
        Route::post('/wishlist/toggle', 'toggle')->name('wishlist.toggle');
    });

    // Ödeme (Checkout)
    Route::controller(CheckoutController::class)->group(function () {
        Route::get('/checkout', 'show')->name('checkout.show');
        Route::post('/checkout', 'store')->name('checkout.store');
    });

    // Siparişlerim
    Route::controller(UserOrderController::class)->group(function () {
        Route::get('/my-orders', 'index')->name('user.orders.index');
        Route::get('/my-orders/{id}', 'show')->name('user.orders.show');
    });

    // Yorum Yapma
    Route::controller(ReviewController::class)->group(function () {
        Route::post('/product/{id}/review', 'store')->name('review.store');
        Route::put('/review/{id}', 'update')->name('review.update');
        Route::delete('/review/{id}', 'destroy')->name('review.destroy');
    });
});

/*
|--------------------------------------------------------------------------
| 3. ADMIN ROTALARI (Sadece Admin) ['auth', 'admin']
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    
    // Resource Controllerlar (Kategori, Ürün, Marka vb.)
    Route::resource('categories', CategoryController::class);
    Route::get('categories/toggle/{id}', [CategoryController::class, 'toggleStatus'])->name('categories.toggle');

    Route::resource('brands', BrandController::class);
    Route::resource('products', ProductController::class);
    Route::resource('coupons', CouponController::class);
    Route::resource('sliders', SliderController::class);
    Route::resource('countries', CountryController::class);
    Route::resource('cities', CityController::class);
    Route::resource('contacts', AdminContactController::class)->only(['index', 'destroy']);

    // Ürün Ekstra İşlemler
    Route::get('product-image-delete/{id}', [ProductController::class, 'deleteImage'])->name('product.image.delete');
    Route::post('products/{id}/toggle-status', [ProductController::class, 'toggleStatus'])->name('products.toggleStatus');

    // Sipariş Yönetimi
    Route::controller(AdminOrderController::class)->group(function () {
        Route::get('orders', 'index')->name('admin.orders.index');
        Route::get('orders/{id}', 'show')->name('admin.orders.show');
        Route::put('orders/{id}', 'update')->name('admin.orders.update');
    });

    // Kullanıcı Yönetimi
    Route::controller(AdminUserController::class)->group(function () {
        Route::get('users', 'index')->name('admin.users.index');
        Route::post('users/{id}/ban', 'toggleBan')->name('admin.users.ban');
        Route::delete('users/{id}', 'destroy')->name('admin.users.destroy');
    });

    // Ayarlar & Sosyal Medya
    Route::get('settings', [SettingController::class, 'index'])->name('admin.settings');
    Route::post('settings/update', [SettingController::class, 'update'])->name('admin.settings.update');
    
    Route::get('socials', [SocialMediaController::class, 'index'])->name('admin.socials.index');
    Route::post('socials/update', [SocialMediaController::class, 'updateAll'])->name('admin.socials.update');

    // Loglar & Güvenlik
    Route::get('logs', [ActivityController::class, 'index'])->name('admin.logs.index');
    
    Route::controller(BannedIpController::class)->group(function () {
        Route::get('banned-ips', 'index')->name('admin.banned.index');
        Route::post('banned-ips', 'store')->name('admin.banned.store');
        Route::delete('banned-ips/{id}', 'destroy')->name('admin.banned.destroy');
    });
});