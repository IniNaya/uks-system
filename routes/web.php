<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\KunjunganController;
use App\Http\Controllers\AturanController;
use App\Http\Controllers\DiagnosaController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\StokController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

require __DIR__.'/auth.php';

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Siswa routes - Create routes harus diletakkan sebelum route dengan parameter
    Route::middleware('permission:manage students')->group(function () {
        Route::get('/siswa/create', [SiswaController::class, 'create'])->name('siswa.create');
        Route::post('/siswa', [SiswaController::class, 'store'])->name('siswa.store');
    });
    
    Route::middleware('permission:view students')->group(function () {
        Route::get('/siswa', [SiswaController::class, 'index'])->name('siswa.index');
        Route::get('/siswa/autocomplete', [SiswaController::class, 'autocomplete'])->name('siswa.autocomplete');
        Route::get('/siswa/{siswa}', [SiswaController::class, 'show'])->name('siswa.show');
    });
    
    Route::middleware('permission:manage students')->group(function () {
        Route::get('/siswa/{siswa}/edit', [SiswaController::class, 'edit'])->name('siswa.edit');
        Route::patch('/siswa/{siswa}', [SiswaController::class, 'update'])->name('siswa.update');
        Route::delete('/siswa/{siswa}', [SiswaController::class, 'destroy'])->name('siswa.destroy');
    });

    // Kunjungan routes - Create routes harus diletakkan sebelum route dengan parameter
    Route::middleware('permission:manage visits')->group(function () {
        Route::get('/kunjungan/create', [KunjunganController::class, 'create'])->name('kunjungan.create');
        Route::post('/kunjungan', [KunjunganController::class, 'store'])->name('kunjungan.store');
    });
    
    Route::middleware('permission:view visits')->group(function () {
        Route::get('/kunjungan', [KunjunganController::class, 'index'])->name('kunjungan.index');
        Route::get('/kunjungan/export/excel', [KunjunganController::class, 'export'])->name('kunjungan.export');
        Route::get('/kunjungan/{kunjungan}', [KunjunganController::class, 'show'])->name('kunjungan.show');
    });
    
    Route::middleware('permission:manage visits')->group(function () {
        Route::get('/kunjungan/{kunjungan}/edit', [KunjunganController::class, 'edit'])->name('kunjungan.edit');
        Route::patch('/kunjungan/{kunjungan}', [KunjunganController::class, 'update'])->name('kunjungan.update');
        Route::delete('/kunjungan/{kunjungan}', [KunjunganController::class, 'destroy'])->name('kunjungan.destroy');
    });

    // Aturan routes - Create routes harus diletakkan sebelum route dengan parameter
    Route::middleware('permission:manage rules')->group(function () {
        Route::get('/aturan/create', [AturanController::class, 'create'])->name('aturan.create');
        Route::post('/aturan', [AturanController::class, 'store'])->name('aturan.store');
    });
    
    Route::middleware('permission:view rules')->group(function () {
        Route::get('/aturan', [AturanController::class, 'index'])->name('aturan.index');
        Route::get('/aturan/{aturan}', [AturanController::class, 'show'])->name('aturan.show');
    });
    
    Route::middleware('permission:manage rules')->group(function () {
        Route::get('/aturan/{aturan}/edit', [AturanController::class, 'edit'])->name('aturan.edit');
        Route::patch('/aturan/{aturan}', [AturanController::class, 'update'])->name('aturan.update');
        Route::delete('/aturan/{aturan}', [AturanController::class, 'destroy'])->name('aturan.destroy');
        Route::post('/aturan/{aturan}/obat', [AturanController::class, 'attachObat'])->name('aturan.attach-obat');
        Route::delete('/aturan/{aturan}/obat/{obat}', [AturanController::class, 'detachObat'])->name('aturan.detach-obat');
    });

    // Diagnosa routes (requires view visits permission)
    Route::middleware('permission:view visits')->group(function () {
        Route::get('/diagnosa/{kunjungan_id}', [DiagnosaController::class, 'index'])->name('diagnosa.form');
        Route::post('/diagnosa/proses/{kunjungan_id}', [DiagnosaController::class, 'proses'])->name('diagnosa.proses');
        Route::get('/diagnosa/hasil/{kunjungan_id}', [DiagnosaController::class, 'hasil'])->name('diagnosa.hasil');
    });

    // Obat routes - Create routes harus diletakkan sebelum route dengan parameter
    Route::middleware('permission:manage medicines')->group(function () {
        Route::get('/obat/create', [ObatController::class, 'create'])->name('obat.create');
        Route::post('/obat', [ObatController::class, 'store'])->name('obat.store');
    });
    
    Route::middleware('permission:view medicines')->group(function () {
        Route::get('/obat', [ObatController::class, 'index'])->name('obat.index');
        Route::get('/obat/{obat}', [ObatController::class, 'show'])->name('obat.show');
    });
    
    Route::middleware('permission:manage medicines')->group(function () {
        Route::get('/obat/{obat}/edit', [ObatController::class, 'edit'])->name('obat.edit');
        Route::patch('/obat/{obat}', [ObatController::class, 'update'])->name('obat.update');
        Route::delete('/obat/{obat}', [ObatController::class, 'destroy'])->name('obat.destroy');
    });

    // Stok routes - Create routes harus diletakkan sebelum route dengan parameter
    Route::middleware('permission:manage medicines')->group(function () {
        Route::get('/stok/create', [StokController::class, 'create'])->name('stok.create');
        Route::post('/stok', [StokController::class, 'store'])->name('stok.store');
    });
    
    Route::middleware('permission:view medicines')->group(function () {
        Route::get('/stok', [StokController::class, 'index'])->name('stok.index');
        Route::get('/stok/{stok}', [StokController::class, 'show'])->name('stok.show');
    });
    
    Route::middleware('permission:manage medicines')->group(function () {
        Route::get('/stok/{stok}/edit', [StokController::class, 'edit'])->name('stok.edit');
        Route::patch('/stok/{stok}', [StokController::class, 'update'])->name('stok.update');
        Route::delete('/stok/{stok}', [StokController::class, 'destroy'])->name('stok.destroy');
    });

    // Role & Permission Management (admin only)
    Route::middleware('role:admin')->group(function () {
        Route::resource('roles', RoleController::class);
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::patch('/users/{user}', [UserController::class, 'update'])->name('users.update');
    });
});
