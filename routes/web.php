<?php

use Illuminate\Support\Facades\Route;
use App\Models\Product;
use App\Models\Category;
use App\Http\Controllers\UserAuthController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\UserOrderController;

// ─── Public Pages ──────────────────────────────────────────────────────────────

Route::get('/', function () {
    $products   = Product::with('category')->take(4)->get();
    $categories = Category::all();
    return view('pages.home', compact('products', 'categories'));
})->name('home');

Route::get('/tentang-kami', function () {
    $cabangs = \App\Models\Cabang::where('status', 'available')->get();
    return view('pages.about', compact('cabangs'));
})->name('about');

Route::get('/produk', function () {
    $products   = Product::with('category')->get();
    $categories = Category::all();
    return view('pages.products', compact('products', 'categories'));
})->name('products');

Route::get('/galeri',    fn () => view('pages.gallery'))->name('gallery');
Route::get('/reseller',  fn () => view('pages.reseller'))->name('reseller');
Route::get('/menu-jamu', fn () => view('pages.menu-jamu'))->name('menu.jamu');
Route::redirect('/kontak', '/tentang-kami#contact')->name('contact');

// ─── User Auth (Login - handles all roles) ─────────────────────────────────────

Route::get('/login',    [UserAuthController::class, 'showLogin'])->name('user.login');
Route::post('/login',   [UserAuthController::class, 'login']);

// ─── User Auth (Guest only - Register) ─────────────────────────────────────────

Route::middleware('guest')->group(function () {
    Route::get('/daftar',   [UserAuthController::class, 'showRegister'])->name('user.register');
    Route::post('/daftar',  [UserAuthController::class, 'register']);
});

// ─── User Auth (Authenticated users) ──────────────────────────────────────────

Route::middleware('auth')->group(function () {
    Route::post('/logout', [UserAuthController::class, 'logout'])->name('user.logout');

    // Checkout (must be logged in)
    Route::get('/checkout/{product}',  [CheckoutController::class, 'showCheckoutPage'])->name('checkout.show');

    // My Orders
    Route::get('/pesanan-saya',         [UserOrderController::class, 'index'])->name('user.orders');
    Route::get('/pesanan-saya/{order}', [UserOrderController::class, 'show'])->name('user.orders.show');
    Route::get('/pesanan-saya/{order}/receipt', [UserOrderController::class, 'receipt'])->name('user.orders.receipt');

    // Notifications (JSON API for navbar bell)
    Route::get('/api/user/notifications',           [UserOrderController::class, 'getNotifications'])->name('user.notifications');
    Route::post('/api/user/notifications/read-all', [UserOrderController::class, 'markAllRead'])->name('user.notifications.readAll');
    Route::post('/api/user/notifications/{id}/read',[UserOrderController::class, 'markRead'])->name('user.notifications.read');

    // Cart System
    Route::post('/cart/add', [App\Http\Controllers\CartController::class, 'addToCart'])->name('cart.add');
    Route::post('/cart/update', [App\Http\Controllers\CartController::class, 'updateCart'])->name('cart.update');
    Route::post('/cart/remove/{productId}', [App\Http\Controllers\CartController::class, 'removeFromCart'])->name('cart.remove');
    Route::post('/cart/checkout', [App\Http\Controllers\CartController::class, 'checkout'])->name('cart.checkout');
});

// ─── Checkout API (no auth middleware - handled in controller) ─────────────────

Route::post('/api/checkout',              [CheckoutController::class, 'checkout']);
Route::post('/api/checkout/{id}/complete',[CheckoutController::class, 'completePayment']);
Route::post('/api/midtrans/callback',     [CheckoutController::class, 'midtransCallback']);

// ─── Chatbot Gemini API ───────────────────────────────────────────────────────
Route::post('/api/chatbot/chat', [App\Http\Controllers\ChatbotController::class, 'chat']);

// ─── Admin Report Export ───────────────────────────────────────────────────────
Route::get('/admin/export/excel', [App\Http\Controllers\AdminReportController::class, 'exportExcel'])->name('admin.export.excel');
Route::get('/admin/export/pdf',   [App\Http\Controllers\AdminReportController::class, 'exportPdf'])->name('admin.export.pdf');
