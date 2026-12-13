<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminLoginController;
use App\Http\Controllers\CustomerAuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrderStatusController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('home');
Route::post('/checkout', [PaymentController::class, 'checkout'])->name('checkout');
Route::post('/promo/validate', [PaymentController::class, 'validatePromo'])->name('promo.validate');
Route::post('/midtrans/notification', [PaymentController::class, 'notification'])->name('midtrans.notification');

// Lacak status pesanan (pelanggan & tamu cukup punya Order ID)
Route::get('/cek-pesanan', [OrderStatusController::class, 'track'])->name('orders.track');
Route::get('/pesanan/{orderId}', [OrderStatusController::class, 'show'])
    ->where('orderId', '[A-Za-z0-9\-]+')->name('orders.show');
// JSON status terkini — dipolling halaman pelanggan supaya update admin langsung terlihat
Route::get('/pesanan/{orderId}/status', [OrderStatusController::class, 'status'])
    ->where('orderId', '[A-Za-z0-9\-]+')->name('orders.status');
// Halaman konfirmasi "Pesanan Berhasil" sesudah checkout (tunai maupun online)
Route::get('/pesanan/{orderId}/berhasil', [OrderStatusController::class, 'success'])
    ->where('orderId', '[A-Za-z0-9\-]+')->name('orders.success');
// Ulasan dari pembeli setelah pesanan selesai (boleh sertakan foto)
Route::post('/pesanan/{orderId}/ulasan', [ReviewController::class, 'storeForOrder'])
    ->where('orderId', '[A-Za-z0-9\-]+')->middleware('throttle:10,1')->name('orders.review');

// Ulasan & rating produk (tamu boleh, isi nama; pelanggan login otomatis pakai nama akun)
Route::post('/produk/{product}/ulasan', [ReviewController::class, 'store'])
    ->middleware('throttle:10,1')->name('reviews.store');

// Registrasi & login pelanggan
Route::middleware('guest')->group(function () {
    Route::get('/daftar', [CustomerAuthController::class, 'showRegister'])->name('customer.register');
    Route::post('/daftar', [CustomerAuthController::class, 'register'])->middleware('throttle:10,1')->name('customer.register.store');
    Route::get('/masuk', [CustomerAuthController::class, 'showLogin'])->name('customer.login');
    Route::post('/masuk', [CustomerAuthController::class, 'login'])->middleware('throttle:20,1')->name('customer.login.store');
});

Route::post('/keluar', [CustomerAuthController::class, 'logout'])->name('customer.logout');

// Profil pelanggan (harus login)
Route::middleware('auth')->group(function () {
    Route::get('/profil', [ProfileController::class, 'index'])->name('profile.index');
    Route::get('/profil/pesanan/status', [ProfileController::class, 'statuses'])->name('profile.statuses');
    Route::post('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profil/wishlist/{product}', [ProfileController::class, 'toggleWishlist'])->name('profile.wishlist.toggle');
});

// Login admin (hanya untuk yang belum login)
Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [AdminLoginController::class, 'create'])->name('admin.login');
    Route::post('/admin/login', [AdminLoginController::class, 'store'])->middleware('throttle:20,1')->name('admin.login.store');
});

// SEMUA rute /admin/* lain: hanya role admin
Route::middleware('admin')->prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('admin.dashboard');
    // Export CSV dashboard (ringkasan + "Perlu Tindakan")
    Route::get('/export/dashboard', [AdminController::class, 'exportDashboard'])->name('admin.export.dashboard');

    // Produk
    Route::get('/products', [AdminController::class, 'products'])->name('admin.products');
    Route::get('/products/create', [AdminController::class, 'productCreate'])->name('admin.products.create');
    Route::post('/products', [AdminController::class, 'productStore'])->name('admin.products.store');
    Route::get('/products/{product}/edit', [AdminController::class, 'productEdit'])->name('admin.products.edit');
    Route::put('/products/{product}', [AdminController::class, 'productUpdate'])->name('admin.products.update');
    Route::delete('/products/{product}', [AdminController::class, 'productDestroy'])->name('admin.products.destroy');

    // Kategori
    Route::get('/categories', [AdminController::class, 'categories'])->name('admin.categories');
    Route::post('/categories', [AdminController::class, 'categoryStore'])->name('admin.categories.store');
    Route::put('/categories/{category}', [AdminController::class, 'categoryUpdate'])->name('admin.categories.update');
    Route::delete('/categories/{category}', [AdminController::class, 'categoryDestroy'])->name('admin.categories.destroy');

    // Stok
    Route::get('/stock', [AdminController::class, 'stock'])->name('admin.stock');
    Route::post('/stock/adjust', [AdminController::class, 'stockAdjust'])->name('admin.stock.adjust');

    // Pesanan
    Route::get('/orders', [AdminController::class, 'orders'])->name('admin.orders');
    Route::get('/orders/{order}', [AdminController::class, 'orderShow'])->name('admin.orders.show');
    Route::put('/orders/{order}/status', [AdminController::class, 'orderUpdateStatus'])->name('admin.orders.status');
    Route::post('/orders/{order}/confirm-cash', [AdminController::class, 'orderConfirmCash'])->name('admin.orders.confirm-cash');

    // Pembayaran
    Route::get('/payments', [AdminController::class, 'payments'])->name('admin.payments');

    // Pengiriman
    Route::get('/shipping', [AdminController::class, 'shipping'])->name('admin.shipping');
    Route::put('/shipping/{order}', [AdminController::class, 'shippingUpdate'])->name('admin.shipping.update');

    // Pelanggan
    Route::get('/customers', [AdminController::class, 'customers'])->name('admin.customers');
    Route::get('/customers/{user}', [AdminController::class, 'customerShow'])->name('admin.customers.show');

    // Laporan Penjualan
    Route::get('/reports/sales', [AdminController::class, 'salesReport'])->name('admin.reports.sales');
    Route::get('/reports/sales/export', [AdminController::class, 'exportSales'])->name('admin.export.sales');

    // Laporan Keuangan
    Route::get('/reports/finance', [AdminController::class, 'financialReport'])->name('admin.reports.finance');
    Route::get('/reports/finance/export', [AdminController::class, 'exportFinance'])->name('admin.export.finance');
    Route::post('/expenses', [AdminController::class, 'expenseStore'])->name('admin.expenses.store');
    Route::delete('/expenses/{expense}', [AdminController::class, 'expenseDestroy'])->name('admin.expenses.destroy');

    // Pengguna
    Route::get('/users', [AdminController::class, 'users'])->name('admin.users');
    Route::get('/users/export', [AdminController::class, 'exportUsers'])->name('admin.export.users');
    Route::get('/users/create', [AdminController::class, 'userCreate'])->name('admin.users.create');
    Route::post('/users', [AdminController::class, 'userStore'])->name('admin.users.store');
    Route::get('/users/{user}/edit', [AdminController::class, 'userEdit'])->name('admin.users.edit');
    Route::put('/users/{user}', [AdminController::class, 'userUpdate'])->name('admin.users.update');
    Route::delete('/users/{user}', [AdminController::class, 'userDestroy'])->name('admin.users.destroy');

    // Promo
    Route::get('/promos', [AdminController::class, 'promos'])->name('admin.promos');
    Route::post('/promos', [AdminController::class, 'promoStore'])->name('admin.promos.store');
    Route::put('/promos/{promo}', [AdminController::class, 'promoUpdate'])->name('admin.promos.update');
    Route::delete('/promos/{promo}', [AdminController::class, 'promoDestroy'])->name('admin.promos.destroy');

    // Pengaturan Website
    Route::get('/settings', [AdminController::class, 'settings'])->name('admin.settings');
    Route::post('/settings', [AdminController::class, 'settingsUpdate'])->name('admin.settings.update');

    Route::post('/logout', [AdminLoginController::class, 'destroy'])->name('admin.logout');
});
