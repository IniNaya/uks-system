<?php

use App\Http\Controllers\SiswaController;
use App\Http\Controllers\KunjunganController;
use App\Http\Controllers\AturanController;
use App\Http\Controllers\DiagnosaController;
use Illuminate\Support\Facades\Route;

Route::resource('siswa', SiswaController::class);
Route::resource('kunjungan', KunjunganController::class);
Route::get('/kunjungan/export/excel', [KunjunganController::class, 'export'])->name('kunjungan.export');
Route::resource('aturan', AturanController::class);

Route::get('/diagnosa/{kunjungan_id}', [DiagnosaController::class, 'index'])->name('diagnosa.form');
Route::post('/diagnosa/proses/{kunjungan_id}', [DiagnosaController::class, 'proses'])->name('diagnosa.proses');
Route::get('/diagnosa/hasil/{kunjungan_id}', [DiagnosaController::class, 'hasil'])->name('diagnosa.hasil');

Route::get('/', function() { 
    return redirect('/siswa'); 
});
