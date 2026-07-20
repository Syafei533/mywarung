<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JabatanController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SlipGajiController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return view('welcome');
});

Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('categories', CategoryController::class);
    Route::resource('products', ProductController::class);
    Route::get('/products/{product}/stock', [ProductController::class, 'stock'])->name('products.stock');
    Route::post('/products/{product}/stock', [ProductController::class, 'stockUpdate'])->name('products.stock.update');

    Route::get('/pos', [PosController::class, 'index'])->name('pos.index');
    Route::post('/pos', [PosController::class, 'store'])->name('pos.store');

    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/{transaction}', [TransactionController::class, 'show'])->name('transactions.show');

    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');

    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

    // ========= PAYROLL ROUTES (admin only) =========
    Route::get('/payroll', function () { return view('payroll.index'); })->name('payroll.index');
    Route::get('/payroll/karyawan', [KaryawanController::class, 'index'])->name('payroll.karyawan');
    Route::get('/payroll/karyawan/create', [KaryawanController::class, 'create'])->name('payroll.karyawan-create');
    Route::post('/karyawan', [KaryawanController::class, 'store'])->name('karyawan.store');
    Route::get('/karyawan/{karyawan}/edit', [KaryawanController::class, 'edit'])->name('karyawan.edit');
    Route::put('/karyawan/{karyawan}', [KaryawanController::class, 'update'])->name('karyawan.update');
    Route::delete('/karyawan/{karyawan}', [KaryawanController::class, 'destroy'])->name('karyawan.destroy');
    Route::get('/payroll/proses', function () { return view('payroll.proses'); })->name('payroll.proses');
    Route::get('/payroll/rekap', function () { return view('payroll.rekap'); })->name('payroll.rekap');

    Route::resource('jabatan', JabatanController::class)->except(['show']);

    Route::get('/slip/{karyawan}/{periode}/pdf', [SlipGajiController::class, 'cetakPdf'])->name('slip.pdf');

    Route::prefix('payroll-api')->group(function () {
        Route::get('/dashboard', [PayrollController::class, 'dashboard']);
        Route::get('/karyawan', [PayrollController::class, 'index']);
        Route::post('/karyawan/proses-batch', [PayrollController::class, 'prosesBatch']);
        Route::post('/karyawan/{karyawan}/proses', [PayrollController::class, 'proses']);
        Route::get('/rekap', [PayrollController::class, 'rekap']);
    });
});
