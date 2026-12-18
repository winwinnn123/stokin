<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\StockTransactionController;
use App\Http\Controllers\StoreSettingsController;
use App\Http\Controllers\SuperAdminController;
use Illuminate\Support\Facades\Route;

// Redirect root ke beranda publik atau dashboard sesuai peran
Route::get('/', function () {
    if (auth()->check()) {
        if (auth()->user()->isSuperAdmin()) {
            return redirect()->route('superadmin.dashboard');
        }
        return redirect()->route('dashboard');
    }
    return app(PageController::class)->home();
})->name('home');

// Halaman publik
Route::get('/kebijakan-privasi', [PageController::class, 'privacy'])->name('pages.privacy');
Route::get('/syarat-ketentuan', [PageController::class, 'terms'])->name('pages.terms');

// Autentikasi Pengguna
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    // Portal khusus Super Admin StokIn (form terpisah dari pengelola UMKM)
    Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])->name('admin.login');
    Route::post('/admin/login', [AuthController::class, 'adminLogin'])->name('admin.login.submit')->middleware('throttle:10,1');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Rute Khusus Super Admin StokIn (Dilindungi auth + no.cache + role:superadmin)
Route::middleware(['auth', 'no.cache', 'role:superadmin'])->prefix('superadmin')->name('superadmin.')->group(function () {
    Route::get('/dashboard', [SuperAdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/stores/{id}', [SuperAdminController::class, 'showStore'])->name('stores.show');
    Route::post('/stores/{id}/toggle-status', [SuperAdminController::class, 'toggleStoreStatus'])->name('stores.toggle-status');
    Route::get('/stores/{id}/impersonate', [SuperAdminController::class, 'impersonateStore'])->name('stores.impersonate');
});

// Rute SaaS Tenant (Memerlukan Login, anti-back-history cache, dan Akses Toko Aktif)
Route::middleware(['auth', 'no.cache', 'tenant'])->group(function () {
    // Rute Operasional (Pemilik Toko & Pegawai Toko)
    Route::middleware('role:owner,staff')->group(function () {
        // 1. Dashboard Toko
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // 2. Notifikasi Stok
        Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');

        // 3. Produk (Lihat daftar & detail)
        Route::get('/products', [ProductController::class, 'index'])->name('products.index');
        Route::get('/products/{id}/detail', [ProductController::class, 'show'])->name('products.show');

        // 4. Transaksi Stok Masuk & Keluar
        Route::get('/transactions/in', [StockTransactionController::class, 'createStockIn'])->name('transactions.stock_in');
        Route::post('/transactions/in', [StockTransactionController::class, 'storeStockIn']);
        Route::get('/transactions/out', [StockTransactionController::class, 'createStockOut'])->name('transactions.stock_out');
        Route::post('/transactions/out', [StockTransactionController::class, 'storeStockOut']);
        Route::get('/transactions/history', [StockTransactionController::class, 'history'])->name('transactions.history');
        Route::get('/transactions/{id}', [StockTransactionController::class, 'show'])->name('transactions.show');
    });

    // Fitur Khusus Pemilik Toko (Owner)
    Route::middleware('role:owner')->group(function () {
        // CRUD Produk Create, Edit, Delete
        Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
        Route::post('/products', [ProductController::class, 'store'])->name('products.store');
        Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
        Route::put('/products/{id}', [ProductController::class, 'update'])->name('products.update');
        Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');

        // CRUD Kategori
        Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
        Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
        Route::put('/categories/{id}', [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('/categories/{id}', [CategoryController::class, 'destroy'])->name('categories.destroy');

        // Laporan Persediaan
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/export', [ReportController::class, 'exportCsv'])->name('reports.export');

        // Manajemen Pegawai
        Route::get('/staff', [StaffController::class, 'index'])->name('staff.index');
        Route::post('/staff', [StaffController::class, 'store'])->name('staff.store');
        Route::post('/staff/{id}/toggle-status', [StaffController::class, 'toggleStatus'])->name('staff.toggle-status');
        Route::delete('/staff/{id}', [StaffController::class, 'destroy'])->name('staff.destroy');

        // Pengaturan Toko
        Route::get('/settings/store', [StoreSettingsController::class, 'edit'])->name('settings.store');
        Route::put('/settings/store', [StoreSettingsController::class, 'update'])->name('settings.store.update');
    });
});
