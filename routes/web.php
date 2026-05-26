<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RencanaController;
use App\Http\Controllers\PenerimaanController;
use App\Http\Controllers\PenggunaanController;
use App\Http\Controllers\MasterBahanController;
use App\Http\Controllers\LaporanJejakController;

// =======================
// MASTER DATA
// =======================
Route::resource('master-bahan', MasterBahanController::class);
Route::patch('master-bahan/{id}/restore', [MasterBahanController::class, 'restore'])->name('master-bahan.restore');
Route::patch('master-bahan/{id}/toggle-status', [MasterBahanController::class, 'toggleStatus'])->name('master-bahan.toggle-status');

// =======================
// RENCANA
// =======================
Route::resource('rencana', RencanaController::class);

// =======================
// PENERIMAAN 
// =======================

//  Route khusus: Pilih rencana untuk penerimaan
Route::get('/penerimaan/pilih-rencana', [PenerimaanController::class, 'pilihRencana'])
    ->name('penerimaan.pilih-rencana');

// Route khusus: Create penerimaan dari rencana (dengan parameter)
Route::get('/penerimaan/create/{rencana_id}', [PenerimaanController::class, 'create'])
    ->name('penerimaan.create');

    // Update status penerimaan
Route::patch('/penerimaan/{id}/cek', [PenerimaanController::class, 'markAsChecked'])
    ->name('penerimaan.cek');
    
Route::patch('/penerimaan/{id}/selesai', [PenerimaanController::class, 'markAsCompleted'])
    ->name('penerimaan.selesai');

// Route khusus: Store penerimaan (custom POST)
Route::post('/penerimaan/store', [PenerimaanController::class, 'store'])
    ->name('penerimaan.store');

// BARU resource route (akan ignore route yang sudah didefinisikan di atas)
Route::resource('penerimaan', PenerimaanController::class)
    ->except(['create', 'store']); // ← PENTING: Exclude create & store agar tidak bentrok

// Tambah di routes/web.php
Route::resource('penggunaan', \App\Http\Controllers\PenggunaanController::class);

// Tambah di bawah route resource penggunaan
Route::get('/penggunaan/clone/{from_id}/{to_type}', [PenggunaanController::class, 'createClone'])
    ->where('to_type', 'racik|kitchen|pemorsian|operasional')
    ->name('penggunaan.create.clone');

// Optional: Route khusus dari penerimaan
Route::get('/penggunaan/from-penerimaan/{penerimaan_id}', [PenggunaanController::class, 'create'])
    ->name('penggunaan.create.from-penerimaan');

// Tambah di bawah route penggunaan
Route::get('/laporan-jejak', [LaporanJejakController::class, 'index'])->name('laporan-jejak.index');
Route::get('/laporan-jejak/{id}', [LaporanJejakController::class, 'detail'])->name('laporan-jejak.detail');
// Form Penerimaan Harian
Route::get('/laporan-jejak/form-penerimaan', [LaporanJejakController::class, 'formPenerimaan'])
    ->name('laporan-jejak.form-penerimaan');
    // Export Form Penerimaan Harian
Route::get('/laporan-jejak/export-form-penerimaan', [LaporanJejakController::class, 'exportFormPenerimaan'])
    ->name('laporan-jejak.export-form-penerimaan');

Route::get('/laporan-jejak/{id}/export-pdf', [LaporanJejakController::class, 'exportPdf'])
    ->name('laporan-jejak.export-pdf');