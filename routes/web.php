<?php

use Illuminate\Support\Facades\Route;
use App\Models\Product;
use App\Models\Wishlist;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WishlistController;

// 1. Route untuk Halaman Utama (Katalog Publik)
Route::get('/', function (\Illuminate\Http\Request $request) {
    $categories = \App\Models\Category::withCount('products')->orderBy('name')->get();

    $query = Product::with('category')->withCount('variants')->withSum('variants', 'stock')->where('is_archived', false);

    if ($request->filled('q')) {
        $query->where('name', 'like', '%' . $request->input('q') . '%');
    }

    if ($request->filled('category')) {
        $query->whereIn('category_id', $request->input('category'));
    }

    match ($request->input('sort')) {
        'price_asc'  => $query->orderBy('price', 'asc'),
        'price_desc' => $query->orderBy('price', 'desc'),
        default      => $query->latest(),
    };

    $products = $query->get();

    $wishlistedIds = auth()->check()
        ? Wishlist::where('user_id', auth()->id())->pluck('product_id')->toArray()
        : [];

    return view('welcome', compact('products', 'categories', 'wishlistedIds'));
})->name('home');

// 2. Route untuk Halaman Detail Produk
Route::get('/product/{slug}', function ($slug) {
    $product = Product::with(['variants', 'reviews.user'])->where('slug', $slug)->firstOrFail();

    $isWishlisted = auth()->check() ? $product->isWishlistedBy(auth()->id()) : false;

    // Produk terkait: kategori sama, urutkan dari yang paling laris
    $relatedProducts = Product::with('category')
        ->where('is_archived', false)
        ->where('id', '!=', $product->id)
        ->where('category_id', $product->category_id)
        ->withCount('orderItems')
        ->orderByDesc('order_items_count')
        ->take(4)
        ->get();

    // Fallback: kalau produk kategori sama kurang dari 4, lengkapi dengan produk random dari kategori lain
    if ($relatedProducts->count() < 4) {
        $excludeIds = $relatedProducts->pluck('id')->push($product->id);
        $fillCount = 4 - $relatedProducts->count();

        $fallbackProducts = Product::with('category')
            ->where('is_archived', false)
            ->whereNotIn('id', $excludeIds)
            ->inRandomOrder()
            ->take($fillCount)
            ->get();

        $relatedProducts = $relatedProducts->concat($fallbackProducts);
    }

    return view('product', compact('product', 'isWishlisted', 'relatedProducts'));
})->name('product.detail');

// 3. Route Cart
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{slug}', [CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/update/{productId}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove/{productId}', [CartController::class, 'remove'])->name('cart.remove');

// 4. Route Checkout
Route::get('/checkout', [CheckoutController::class, 'create'])->name('checkout.create');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/checkout/success/{order}', [CheckoutController::class, 'success'])->name('checkout.success');

// Guest only (belum login)
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Auth only (sudah login)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::post('/product/{slug}/review', [ReviewController::class, 'store'])->name('review.store');

    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [ProfileController::class, 'updateAccount'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::post('/profile/addresses', [ProfileController::class, 'storeAddress'])->name('profile.addresses.store');
    Route::put('/profile/addresses/{address}', [ProfileController::class, 'updateAddress'])->name('profile.addresses.update');
    Route::delete('/profile/addresses/{address}', [ProfileController::class, 'destroyAddress'])->name('profile.addresses.destroy');
    Route::patch('/profile/addresses/{address}/default', [ProfileController::class, 'setDefaultAddress'])->name('profile.addresses.default');

    Route::post('/wishlist/toggle/{slug}', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
});

// Lookbook (galeri visual dari database)
Route::get('/lookbook', function () {
    $images = \App\Models\LookbookImage::where('is_active', true)
        ->orderBy('sort_order')
        ->get();

    return view('lookbook', compact('images'));
})->name('lookbook');

// Archive (produk lama/tidak dijual lagi)
Route::get('/archive', function () {
    $products = Product::with('category')->where('is_archived', true)->latest()->get();
    return view('archive', compact('products'));
})->name('archive');

// About (cerita brand)
Route::get('/about', function () {
    return view('about');
})->name('about');