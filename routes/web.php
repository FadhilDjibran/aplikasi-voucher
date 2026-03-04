<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VoucherController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\LoginController;

Route::get('/', [VoucherController::class, 'index'])->name('home');
Route::post('/verify', [VoucherController::class, 'verify'])->name('verify.voucher');

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.process');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/logout', function() {
    return redirect()->route('login');
});

Route::middleware(['auth', 'prevent-back-history'])->prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::post('/vendor', [AdminController::class, 'storeVendor'])->name('admin.storeVendor');
    Route::post('/voucher', [AdminController::class, 'storeVoucher'])->name('admin.storeVoucher');

    Route::get('/vouchers', [AdminController::class, 'manageVouchers'])->name('admin.vouchers');
    Route::post('/vouchers/import', [AdminController::class, 'importCsv'])->name('admin.importCsv');
    Route::post('/vouchers/{id}/status', [AdminController::class, 'updateStatus'])->name('admin.voucher.status');
    Route::delete('/vouchers/{id}', [AdminController::class, 'deleteVoucher'])->name('admin.voucher.delete');

    Route::get('/print-vouchers', [AdminController::class, 'printVouchers']);

    Route::get('/vendors', [AdminController::class, 'vendors'])->name('admin.vendors');
    Route::post('/vendors/store', [AdminController::class, 'storeVendor'])->name('admin.vendor.store');
    Route::put('/vendors/update/{id}', [AdminController::class, 'updateVendor'])->name('admin.vendor.update');
    Route::delete('/vendors/delete/{id}', [AdminController::class, 'deleteVendor'])->name('admin.vendor.delete');
});
