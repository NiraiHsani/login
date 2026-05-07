<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RencanaController;
use App\Http\Controllers\PenerimaanController;
use App\Http\Controllers\MasterBahanController;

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

// Route khusus: Store penerimaan (custom POST)
Route::post('/penerimaan/store', [PenerimaanController::class, 'store'])
    ->name('penerimaan.store');

// BARU resource route (akan ignore route yang sudah didefinisikan di atas)
Route::resource('penerimaan', PenerimaanController::class)
    ->except(['create', 'store']); // ← PENTING: Exclude create & store agar tidak bentrok