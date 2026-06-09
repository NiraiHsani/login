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
// Approval routes
Route::get('/rencana/approval', [RencanaController::class, 'approvalIndex'])->name('rencana.approval-index');
Route::get('/rencana/approval/{id}', [RencanaController::class, 'showApproval'])->name('rencana.approval-detail');
Route::put('/rencana/approval/{id}/process', [RencanaController::class, 'processApproval'])->name('rencana.approval-process');

// PAKAI INI (hanya route yang dibutuhkan)
Route::get('/rencana', [RencanaController::class, 'index'])->name('rencana.index');
Route::get('/rencana/create', [RencanaController::class, 'create'])->name('rencana.create');
Route::post('/rencana', [RencanaController::class, 'store'])->name('rencana.store');
Route::get('/rencana/{id}/edit', [RencanaController::class, 'edit'])->name('rencana.edit');
Route::put('/rencana/{id}', [RencanaController::class, 'update'])->name('rencana.update');
Route::delete('/rencana/{id}', [RencanaController::class, 'destroy'])->name('rencana.destroy');
// Route untuk akuntan kirim ke pimpinan
Route::put('/rencana/{id}/submit-approval', [RencanaController::class, 'submitForApproval'])
    ->name('rencana.submit-approval');
// ✅ BARU KEMUDIAN Resource Route
// Route::resource('rencana', RencanaController::class);
// =======================
// PENERIMAAN 
// =======================

//  Route khusus: Pilih rencana untuk penerimaan
Route::get('/penerimaan/pilih-rencana', [PenerimaanController::class, 'pilihRencana'])
    ->name('penerimaan.pilih-rencana');

// Route khusus: Create penerimaan dari rencana (dengan parameter)
Route::get('/penerimaan/create/{rencana_id}', [PenerimaanController::class, 'create'])
    ->name('penerimaan.create');

// ✅ EDIT & UPDATE PENERIMAAN
Route::get('/penerimaan/{id}/edit', [PenerimaanController::class, 'edit'])->name('penerimaan.edit');
Route::put('/penerimaan/{id}', [PenerimaanController::class, 'update'])->name('penerimaan.update');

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
//RESOURCE ROUTE DULU (agar custom routes tidak bentrok)
Route::resource('penggunaan', \App\Http\Controllers\PenggunaanController::class);

Route::get('/penggunaan/clone/{from_id}/{to_type}', [PenggunaanController::class, 'createClone'])
    ->where('to_type', 'racik|kitchen|pemorsian|operasional')
    ->name('penggunaan.create.clone');

Route::get('/penggunaan/from-penerimaan/{penerimaan_id}', [PenggunaanController::class, 'create'])
    ->name('penggunaan.create.from-penerimaan');

Route::patch('/penggunaan/{id}/mark-complete', [PenggunaanController::class, 'markComplete'])
    ->name('penggunaan.mark-complete');

// Jika mau custom route
// Route::get('/penggunaan/{id}/edit', [PenggunaanController::class, 'edit'])->name('penggunaan.edit');
// Route::put('/penggunaan/{id}', [PenggunaanController::class, 'update'])->name('penggunaan.update');
// Route::delete('/penggunaan/{id}', [PenggunaanController::class, 'destroy'])->name('penggunaan.destroy');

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