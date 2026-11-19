<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Customer\CustomerController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TrackingController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - KirimCepat
|--------------------------------------------------------------------------
*/

// Halaman Beranda Publik (Halaman 4 PDF)
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/api/cek-ongkir', [HomeController::class, 'checkRate'])->name('api.cek-ongkir');

// Pelacakan Paket Publik (Halaman 8 PDF)
Route::get('/lacak', [TrackingController::class, 'index'])->name('tracking.index');

// Autentikasi Pelanggan & Admin (Halaman 1, 2, 3 PDF)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showCustomerLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'customerLogin']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])->name('admin.login');
    Route::post('/admin/login', [AuthController::class, 'adminLogin']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Area Pelanggan (Protected: role user / customer) (Halaman 5, 6, 7 PDF)
Route::prefix('customer')->middleware(['auth', 'customer'])->group(function () {
    Route::get('/dashboard', [CustomerController::class, 'dashboard'])->name('customer.dashboard');
    Route::get('/shipments', [CustomerController::class, 'shipments'])->name('customer.shipments.index');
    Route::get('/shipments/create', [CustomerController::class, 'create'])->name('customer.shipments.create');
    Route::post('/shipments', [CustomerController::class, 'store'])->name('customer.shipments.store');
});

// Area Admin (Protected: role admin) (Halaman 9, 10, 11, 12 PDF)
Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    // Halaman 9 PDF: Dashboard Operasional
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    // Halaman 10 PDF: Manajemen Seluruh Pengiriman
    Route::get('/shipments', [AdminController::class, 'shipments'])->name('admin.shipments.index');
    Route::post('/shipments/{shipment}/status', [AdminController::class, 'updateStatus'])->name('admin.shipments.update-status');
    Route::post('/shipments/{shipment}/assign-courier', [AdminController::class, 'assignCourier'])->name('admin.shipments.assign-courier');

    // Halaman 11 PDF: Laporan Pengiriman & Ekspor CSV
    Route::get('/reports', [AdminController::class, 'reports'])->name('admin.reports.index');
    Route::get('/reports/export', [AdminController::class, 'exportReport'])->name('admin.reports.export');

    // Halaman 12 PDF: Manajemen Kurir & Penugasan
    Route::get('/couriers', [AdminController::class, 'couriers'])->name('admin.couriers.index');
    Route::post('/couriers', [AdminController::class, 'storeCourier'])->name('admin.couriers.store');
    Route::patch('/couriers/{courier}/status', [AdminController::class, 'updateCourierStatus'])->name('admin.couriers.update-status');
    Route::post('/couriers/assign', [AdminController::class, 'assignPackageToCourier'])->name('admin.couriers.assign');
});
