<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\KycController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RekberController;
use App\Http\Controllers\VendorController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/home')->name('camhub.home');
Route::get('/home', [ProductController::class, 'index'])->name('home');

// ==================== AUTENTIKASI (LOGIN, REGISTER, LOGOUT) ====================
Route::get('/login', [AuthController::class, 'show'])->name('camhub.login');

Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/register', [AuthController::class, 'register'])->name('register');

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ==================== KATALOG PRODUK ====================
Route::get('/products', [CatalogController::class, 'index'])->name('products.index');
Route::get('/products/detail', [CatalogController::class, 'show']);
Route::get('/products/{id}', [CatalogController::class, 'show'])->name('products.show');

// ==================== SEWA / BOOKING & REKBER (TAMU & MEMBER) ====================
Route::get('/bookings/create', [BookingController::class, 'create'])->name('bookings.create');
Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
Route::get('/bookings/success/{code}', [BookingController::class, 'success'])->name('bookings.success');

Route::get('/rekber/{code}', [RekberController::class, 'show'])->name('rekber.show');
Route::get('/bookings/{code}/invoice', [RekberController::class, 'invoice'])->name('bookings.invoice');
Route::post('/bookings/{code}/pay', [RekberController::class, 'pay'])->name('bookings.pay');

// ==================== AREA LOGIN KHUSUS (PELANGGAN, MITRA, ADMIN) ====================
Route::middleware('auth')->group(function () {
    // Jika akses /dashboard umum, arahkan otomatis sesuai role
    Route::get('/dashboard', function () {
        $role = Auth::user()->role ?? 'customer';
        if ($role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        if (in_array($role, ['vendor', 'mitra'], true)) {
            return redirect()->route('vendor.dashboard');
        }
        return redirect()->route('home');
    })->name('dashboard');

    Route::get('/customer', [BookingController::class, 'dashboard'])->name('camhub.dashboard-pelanggan');

    // KONTROL REKBER (MITRA & ADMIN)
    Route::post('/bookings/{code}/handover', [RekberController::class, 'handover'])->name('bookings.handover');
    Route::post('/bookings/{code}/complete', [RekberController::class, 'complete'])->name('bookings.complete');

    // DASHBOARD MITRA (C2C Sewa/Jual & C2B Titip Jual)
    Route::get('/vendor', [VendorController::class, 'index'])->name('vendor.dashboard');
    Route::get('/vendor/dashboard', [VendorController::class, 'index']);
    Route::post('/vendor/products', [VendorController::class, 'storeProduct'])->name('vendor.products.store');
    Route::delete('/vendor/products/{id}', [VendorController::class, 'destroyProduct'])->name('vendor.products.destroy');
    Route::post('/vendor/bookings/{id}/confirm', [VendorController::class, 'confirmBooking'])->name('vendor.bookings.confirm');
    Route::post('/vendor/bookings/{id}/return', [VendorController::class, 'confirmReturn'])->name('vendor.bookings.return');
    Route::post('/vendor/kyc', [VendorController::class, 'uploadKyc'])->name('vendor.kyc.store');
    Route::post('/vendor/withdraw', [VendorController::class, 'withdraw'])->name('vendor.withdraw');

    // DASHBOARD ADMIN (Kelola Pengguna, Verifikasi KYC, Kontrol Rekber)
    Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard']);
    Route::post('/admin/kyc/{id}', [AdminController::class, 'updateKycStatus'])->name('admin.kyc.update');
    Route::post('/admin/bookings/{code}', [AdminController::class, 'updateBookingStatus'])->name('admin.bookings.update');

    // KYC UMUM
    Route::get('/kyc', [KycController::class, 'show'])->name('camhub.kyc');
    Route::post('/kyc', [KycController::class, 'store'])->name('kyc.store');
});