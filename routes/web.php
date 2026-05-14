<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RencanaController;
use App\Http\Controllers\PenerimaanController;
use App\Http\Controllers\PenggunaanController;
use App\Http\Controllers\MasterBahanController;
use App\Http\Controllers\StokController;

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

// Optional: Route khusus dari penerimaan
Route::get('/penggunaan/from-penerimaan/{penerimaan_id}', [PenggunaanController::class, 'create'])
    ->name('penggunaan.create.from-penerimaan');

// Route untuk clone penggunaan ke stage pilihan user
Route::get('/penggunaan/clone/{from_id}/{to_type}', [PenggunaanController::class, 'createClone'])
    ->where('to_type', 'racik|kitchen|pemorsian|operasional')
    ->name('penggunaan.create.clone');

// routes/web.php
Route::get('/stok', [StokController::class, 'index'])->name('stok.index');
Route::get('/stok/{id}', [StokController::class, 'detail'])->name('stok.detail');