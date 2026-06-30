<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RencanaController;
use App\Http\Controllers\PenerimaanController;
use App\Http\Controllers\PenggunaanController;
use App\Http\Controllers\MasterBahanController;
use App\Http\Controllers\LaporanJejakController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SupplierController;

// =======================
// AUTH ROUTES (Public)
// =======================
Route::get('/', function () {
    return redirect()->route('login');
});
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// =======================
// PROTECTED ROUTES (Butuh Login)
// =======================
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // =======================
    // MASTER DATA
    // =======================
    Route::resource('master-bahan', MasterBahanController::class);
    Route::patch('master-bahan/{id}/restore', [MasterBahanController::class, 'restore'])->name('master-bahan.restore');
    Route::patch('master-bahan/{id}/toggle-status', [MasterBahanController::class, 'toggleStatus'])->name('master-bahan.toggle-status');

    // =======================
    // SUPPLIER
    // =======================
    Route::resource('supplier', SupplierController::class);

    // =======================
    // RENCANA
    // =======================
    Route::get('/rencana/approval', [RencanaController::class, 'approvalIndex'])->name('rencana.approval-index');
    Route::get('/rencana/approval/{id}', [RencanaController::class, 'showApproval'])->name('rencana.approval-detail');
    Route::put('/rencana/approval/{id}/process', [RencanaController::class, 'processApproval'])->name('rencana.approval-process');
    Route::get('/rencana', [RencanaController::class, 'index'])->name('rencana.index');
    Route::get('/rencana/create', [RencanaController::class, 'create'])->name('rencana.create');
    Route::post('/rencana', [RencanaController::class, 'store'])->name('rencana.store');
    Route::get('/rencana/{id}/edit', [RencanaController::class, 'edit'])->name('rencana.edit');
    Route::put('/rencana/{id}', [RencanaController::class, 'update'])->name('rencana.update');
    Route::delete('/rencana/{id}', [RencanaController::class, 'destroy'])->name('rencana.destroy');
    Route::put('/rencana/{id}/submit-approval', [RencanaController::class, 'submitForApproval'])->name('rencana.submit-approval');

    // =======================
    // PENERIMAAN 
    // =======================
    Route::get('/penerimaan/pilih-rencana', [PenerimaanController::class, 'pilihRencana'])->name('penerimaan.pilih-rencana');
    Route::get('/penerimaan/create/{rencana_id}', [PenerimaanController::class, 'create'])->name('penerimaan.create');
    Route::get('/penerimaan/{id}/edit', [PenerimaanController::class, 'edit'])->name('penerimaan.edit');
    Route::put('/penerimaan/{id}', [PenerimaanController::class, 'update'])->name('penerimaan.update');
    Route::patch('/penerimaan/{id}/cek', [PenerimaanController::class, 'markAsChecked'])->name('penerimaan.cek');
    Route::patch('/penerimaan/{id}/selesai', [PenerimaanController::class, 'markAsCompleted'])->name('penerimaan.selesai');
Route::get('/penerimaan/{id}/struk', [PenerimaanController::class, 'struk'])->name('penerimaan.struk');
Route::get('/penerimaan/{id}/export-laporan', [PenerimaanController::class, 'exportLaporan'])->name('penerimaan.export-laporan');
Route::post('/penerimaan/store', [PenerimaanController::class, 'store'])->name('penerimaan.store');
Route::resource('penerimaan', PenerimaanController::class)->except(['create', 'store']);

    // =======================
    // PENGGUNAAN
    // =======================
    Route::resource('penggunaan', PenggunaanController::class);
    Route::get('/penggunaan/clone/{from_id}/{to_type}', [PenggunaanController::class, 'createClone'])
        ->where('to_type', 'racik|kitchen|pemorsian|operasional')
        ->name('penggunaan.create.clone');
    Route::get('/penggunaan/from-penerimaan/{penerimaan_id}', [PenggunaanController::class, 'create'])
        ->name('penggunaan.create.from-penerimaan');
    Route::patch('/penggunaan/{id}/mark-complete', [PenggunaanController::class, 'markComplete'])
        ->name('penggunaan.mark-complete');

    // =======================
    // KELOLA USER (hanya Pimpinan)
    // =======================
    Route::resource('users', UserController::class);

    // =======================
    // LAPORAN
    // =======================
    Route::get('/laporan-jejak', [LaporanJejakController::class, 'index'])->name('laporan-jejak.index');
    Route::get('/laporan-jejak/{id}', [LaporanJejakController::class, 'detail'])->name('laporan-jejak.detail');
    Route::get('/laporan-jejak/form-penerimaan', [LaporanJejakController::class, 'formPenerimaan'])->name('laporan-jejak.form-penerimaan');
    Route::get('/laporan-jejak/export-form-penerimaan', [LaporanJejakController::class, 'exportFormPenerimaan'])->name('laporan-jejak.export-form-penerimaan');
    Route::get('/laporan-jejak/{id}/export-pdf', [LaporanJejakController::class, 'exportPdf'])->name('laporan-jejak.export-pdf');
Route::get('/laporan-jejak/{id}/export-excel', [LaporanJejakController::class, 'exportExcel'])->name('laporan-jejak.export-excel');
Route::get('/laporan-jejak/{id}/export-word', [LaporanJejakController::class, 'exportWord'])->name('laporan-jejak.export-word');

    // =======================
// 🔔 API NOTIFIKASI (PAKE SESSION, BUKAN AUTH)
// =======================
    Route::get('/api/notifikasi/check/{lastId}', function ($lastId) {
        $userId = session('user_id');
        $role = session('role');

        if (!$userId) {
            return response()->json(['notifikasi' => []]);
        }

        $notifikasi = \App\Models\Notifikasi::where(function ($query) use ($userId, $role) {
            $query->where('user_id', $userId)
                ->orWhere('role_target', $role)
                ->orWhere('role_target', 'all');
        })
            ->where('notifikasi_id', '>', $lastId)
            ->where('sudah_dibaca', 0)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return response()->json(['notifikasi' => $notifikasi]);
    });

    Route::get('/api/notifikasi/count', function () {
        $userId = session('user_id');
        $role = session('role');

        if (!$userId) {
            return response()->json(['count' => 0]);
        }

        $count = \App\Models\Notifikasi::where(function ($query) use ($userId, $role) {
            $query->where('user_id', $userId)
                ->orWhere('role_target', $role)
                ->orWhere('role_target', 'all');
        })
            ->where('sudah_dibaca', 0)
            ->count();

        return response()->json(['count' => $count]);
    });

    Route::get('/api/notifikasi/list', function () {
        $userId = session('user_id');
        $role = session('role');

        if (!$userId) {
            return response()->json(['notifikasi' => []]);
        }

        $notifikasi = \App\Models\Notifikasi::where(function ($query) use ($userId, $role) {
            $query->where('user_id', $userId)
                ->orWhere('role_target', $role)
                ->orWhere('role_target', 'all');
        })
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get();

        return response()->json(['notifikasi' => $notifikasi]);
    });

    // Mark notification as read
    Route::post('/api/notifikasi/mark-as-read/{id}', function ($id) {
        $userId = session('user_id');
        $role = session('role');

        if (!$userId) {
            return response()->json(['success' => false], 403);
        }

        $notif = \App\Models\Notifikasi::findOrFail($id);

        // Check if user has permission
        if (
            $notif->user_id == $userId ||
            $notif->role_target == $role ||
            $notif->role_target == 'all'
        ) {
            $notif->update(['sudah_dibaca' => 1]);
            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false], 403);
    });

    // Mark all as read
    Route::post('/api/notifikasi/mark-all-as-read', function () {
        $userId = session('user_id');
        $role = session('role');

        if (!$userId) {
            return response()->json(['success' => false], 403);
        }

        \App\Models\Notifikasi::where(function ($query) use ($userId, $role) {
            $query->where('user_id', $userId)
                ->orWhere('role_target', $role)
                ->orWhere('role_target', 'all');
        })
            ->update(['sudah_dibaca' => 1]);

        return response()->json(['success' => true]);
    });

    // ✅ TAMBAHKAN INI: Info user untuk localStorage
    Route::get('/api/user/info', function () {
        return response()->json([
            'user_id' => session('user_id'),
            'nama' => session('nama'),
            'role' => session('role'),
        ]);
    });

});