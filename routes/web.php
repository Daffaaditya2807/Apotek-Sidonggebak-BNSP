<?php

use App\Models\Obat;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Controllers\AuthController;
use App\Http\Controllers\Controllers\CartController;
use App\Http\Controllers\Controllers\ObatController;
use App\Http\Controllers\Controllers\LaporanController;
use App\Http\Controllers\Controllers\ProductController;
use App\Http\Controllers\Controllers\ApotekerController;
use App\Http\Controllers\Controllers\SupplierController;
use App\Http\Controllers\Controllers\DashboardController;
use App\Http\Controllers\Controllers\PelangganController;
use App\Http\Controllers\Controllers\PembelianController;
use App\Http\Controllers\Controllers\PenjualanController;
use App\Http\Controllers\Controllers\LandingPageController;

Route::get('/', [LandingPageController::class, 'index'])->name('home');
Route::get('/products', [ProductController::class, 'index'])->name('products.all');
Route::get('/product/{id}', [ProductController::class, 'show'])->name('product.show');

// User Authentication Routes
Route::post('/user/login', [AuthController::class, 'userLogin'])->name('user.login');
Route::post('/user/register', [AuthController::class, 'userRegister'])->name('user.register');

// Pelanggan Transaksi
Route::post('/cart/add', [CartController::class, 'addToCart'])->name('cart.add');
Route::get('/cart', [CartController::class, 'viewCart'])->name('cart.view');
Route::post('/cart/checkout', [CartController::class, 'store'])->name('cart.store');
Route::delete('/cart/remove/{id}', [CartController::class, 'removeItem'])->name('cart.remove');
Route::patch('/cart/update/{id}', [CartController::class, 'updateQuantity'])->name('cart.update');
Route::get('/my-orders', [CartController::class, 'customerOrders'])->name('customer.orders');





// Admin Authentication Routes
Route::post('/admin/login', [AuthController::class, 'adminLogin'])->name('admin.login');

// Logout Route
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout.get');
Route::post('/customer/logout', [AuthController::class, 'customerLogout'])->name('customer.logout');
Route::get('/customer/logout', [AuthController::class, 'customerLogout'])->name('customer.logout.get');

// Admin Obat Management Routes
Route::prefix('admin')->name('admin.')->middleware(['admin'])->group(function () {
    Route::resource('obat', ObatController::class);
});

// Test route without middleware
Route::get('/test-obat', [ObatController::class, 'index'])->name('test.obat');

// Admin routes - protected with admin middleware
Route::middleware(['admin'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Obat routes - index dan show untuk semua admin
    Route::get('/obat', [ObatController::class, 'index'])->name('obat.index');
    Route::get('/obat/{id}', [ObatController::class, 'show'])->name('obat.show');
    Route::get('/obat-kadaluarsa', [ObatController::class, 'listExpired'])->name('list.obat.expired');
    Route::delete('/obat-kadaluarsa/{id}/force-delete', [ObatController::class, 'forceDeleteExpired'])->name('obat.forceDeleteExpired');

    // Spesifikasi - bisa diakses semua admin (apoteker & superadmin)
    Route::post('/obat/{id}/spesifikasi', [ObatController::class, 'storeSpesifikasi'])->name('obat.spesifikasi.store');

    // CRUD Obat - hanya superadmin (middleware ditangani di controller)
    Route::get('/obat/create', [ObatController::class, 'create'])->name('obat.create');
    Route::post('/obat', [ObatController::class, 'store'])->name('obat.store');
    Route::put('/obat/{id}', [ObatController::class, 'update'])->name('obat.update');
    Route::delete('/obat/{id}', [ObatController::class, 'destroy'])->name('obat.destroy');

    // Penjualan routes - semua admin bisa akses
    Route::get('/penjualan', [PenjualanController::class, 'index'])->name('penjualan.index');
    Route::get('/penjualan/create', [PenjualanController::class, 'create'])->name('penjualan.create');
    Route::post('/penjualan', [PenjualanController::class, 'store'])->name('penjualan.store');
    Route::get('/penjualan/{id}', [PenjualanController::class, 'show'])->name('penjualan.show');
    Route::patch('/penjualan/{id}/status', [PenjualanController::class, 'updateStatus'])->name('penjualan.updateStatus');
    Route::get('/api/penjualan/stats', [PenjualanController::class, 'getStats'])->name('penjualan.stats');

    // Route::get('/transaksi', function () {
    //     return view('admin.components.transaksi.transaksi');
    // })->name('transaksi');

    // Super Admin only routes
    Route::middleware(['superadmin'])->group(function () {

        // Apoteker Management
        Route::get('/admin/apoteker', [ApotekerController::class, 'index'])->name('admin.apoteker.index');
        Route::get('/admin/apoteker/create', [ApotekerController::class, 'create'])->name('admin.apoteker.create');
        Route::post('/admin/apoteker', [ApotekerController::class, 'store'])->name('admin.apoteker.store');
        Route::get('/admin/apoteker/{id}', [ApotekerController::class, 'show'])->name('admin.apoteker.show');
        Route::get('/admin/apoteker/{id}/edit', [ApotekerController::class, 'edit'])->name('admin.apoteker.edit');
        Route::put('/admin/apoteker/{id}', [ApotekerController::class, 'update'])->name('admin.apoteker.update');
        Route::delete('/admin/apoteker/{id}', [ApotekerController::class, 'destroy'])->name('admin.apoteker.destroy');

        // Supplier Management
        Route::get('/admin/supplier', [SupplierController::class, 'index'])->name('admin.supplier');
        Route::get('/admin/supplier/create', [SupplierController::class, 'create'])->name('admin.supplier.create');
        Route::post('/admin/supplier', [SupplierController::class, 'store'])->name('admin.supplier.store');
        Route::get('/admin/supplier/{id}', [SupplierController::class, 'show'])->name('admin.supplier.show');
        Route::get('/admin/supplier/{id}/edit', [SupplierController::class, 'edit'])->name('admin.supplier.edit');
        Route::put('/admin/supplier/{id}', [SupplierController::class, 'update'])->name('admin.supplier.update');
        Route::delete('/admin/supplier/{id}', [SupplierController::class, 'destroy'])->name('admin.supplier.destroy');

        // Pembelian Management - only superadmin can create/edit
        Route::get('/pembelian', [PembelianController::class, 'index'])->name('pembelian.index');
        Route::get('/pembelian/create', [PembelianController::class, 'create'])->name('pembelian.create');
        Route::post('/pembelian', [PembelianController::class, 'store'])->name('pembelian.store');
        Route::get('/pembelian/{id}', [PembelianController::class, 'show'])->name('pembelian.show');
        Route::get('/api/pembelian/stats', [PembelianController::class, 'getStats'])->name('pembelian.stats');

        // Pelanggan Management
        Route::get('/admin/pelanggan', [PelangganController::class, 'index'])->name('admin.pelanggan');
        Route::get('/admin/pelanggan/create', [PelangganController::class, 'create'])->name('admin.pelanggan.create');
        Route::post('/admin/pelanggan', [PelangganController::class, 'store'])->name('admin.pelanggan.store');
        Route::get('/admin/pelanggan/{id}', [PelangganController::class, 'show'])->name('admin.pelanggan.show');
        Route::get('/admin/pelanggan/{id}/edit', [PelangganController::class, 'edit'])->name('admin.pelanggan.edit');
        Route::put('/admin/pelanggan/{id}', [PelangganController::class, 'update'])->name('admin.pelanggan.update');
        Route::delete('/admin/pelanggan/{id}', [PelangganController::class, 'destroy'])->name('admin.pelanggan.destroy');

        // Laporan Management
        Route::get('/admin/laporan', [LaporanController::class, 'index'])->name('admin.laporan');
        Route::get('/admin/laporan/show', [LaporanController::class, 'show'])->name('admin.laporan.show');
        Route::get('/admin/laporan/export', [LaporanController::class, 'export'])->name('admin.laporan.export');
    });
});



Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');



Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/register', function () {
    return view('auth.layouts.register-user');
})->name('register');
