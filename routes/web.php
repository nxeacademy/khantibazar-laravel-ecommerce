<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{HomeController, ShopController, CartController, CheckoutController, TrackController, AuthController, AccountController, WishlistController};
use App\Http\Controllers\Admin\{AuthController as AdminAuth, DashboardController as AdminDash};

Route::get('/', [HomeController::class,'index'])->name('home');
Route::get('/shop', [ShopController::class,'index'])->name('shop');
Route::get('/category/{category}', [ShopController::class,'index'])->name('category');
Route::get('/product/{product}', [ShopController::class,'show'])->name('product');
Route::get('/offers', [HomeController::class,'offers'])->name('offers');
Route::get('/cart', [CartController::class,'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class,'add'])->name('cart.add');
Route::post('/cart/update', [CartController::class,'update'])->name('cart.update');
Route::post('/cart/remove/{key}', [CartController::class,'remove'])->name('cart.remove');
Route::get('/checkout', [CheckoutController::class,'index'])->name('checkout');
Route::post('/checkout', [CheckoutController::class,'place'])->name('checkout.place');
Route::post('/checkout/coupon', [CheckoutController::class,'applyCoupon'])->name('checkout.coupon');
Route::post('/checkout/coupon/remove', [CheckoutController::class,'removeCoupon'])->name('checkout.coupon.remove');
Route::post('/wishlist/{product}', [WishlistController::class,'toggle'])->name('wishlist.toggle')->middleware('auth');
Route::get('/order-success/{orderNumber}', [CheckoutController::class,'success'])->name('checkout.success');
Route::get('/track', [TrackController::class,'form'])->name('track');
Route::get('/track/order/{orderNumber}', [TrackController::class,'show'])->name('track.order');
Route::post('/track', [TrackController::class,'show'])->name('track.search');
Route::get('/sitemap.xml', [HomeController::class,'sitemap'])->name('sitemap');
Route::get('/robots.txt', fn() => response("User-agent: *\nAllow: /\nDisallow: /admin\nSitemap: ".url('/sitemap.xml')."\n", 200, ['Content-Type'=>'text/plain']))->name('robots');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class,'showLogin'])->name('login');
    Route::post('/login', [AuthController::class,'login']);
    Route::get('/register', [AuthController::class,'showRegister'])->name('register');
    Route::post('/register', [AuthController::class,'register']);
});
Route::post('/logout', [AuthController::class,'logout'])->name('logout')->middleware('auth');
Route::middleware('auth')->prefix('account')->name('account.')->group(function () {
    Route::get('/', [AccountController::class,'index'])->name('index');
    Route::get('/orders', [AccountController::class,'orders'])->name('orders');
    Route::get('/wishlist', [AccountController::class,'wishlist'])->name('wishlist');
    Route::post('/orders/{order}/reorder', [AccountController::class,'reorder'])->name('reorder');
    Route::post('/profile', [AccountController::class,'updateProfile'])->name('profile');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuth::class,'showLogin'])->name('login');
    Route::post('/login', [AdminAuth::class,'login']);
    Route::middleware('admin')->group(function () {
        Route::post('/logout', [AdminAuth::class,'logout'])->name('logout');
        Route::get('/', [AdminDash::class,'index'])->name('dashboard');
        Route::get('/products', [AdminDash::class,'products'])->name('products');
        Route::post('/products', [AdminDash::class,'storeProduct'])->name('products.store');
        Route::delete('/products/{product}', [AdminDash::class,'deleteProduct'])->name('products.delete');
        Route::get('/categories', [AdminDash::class,'categories'])->name('categories');
        Route::post('/categories', [AdminDash::class,'storeCategory'])->name('categories.store');
        Route::get('/orders', [AdminDash::class,'orders'])->name('orders');
        Route::post('/orders/{order}', [AdminDash::class,'updateOrder'])->name('orders.update');
        Route::get('/customers', [AdminDash::class,'customers'])->name('customers');
    });
});
