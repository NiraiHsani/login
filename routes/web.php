<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Cache;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RencanaController;
use App\Http\Controllers\PenerimaanController;
use App\Http\Controllers\PenggunaanController;
use App\Http\Controllers\MasterBahanController;
use App\Http\Controllers\LaporanJejakController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\SatuanController;
use App\Models\Rencana;
use App\Models\Penerimaan;
use App\Models\Penggunaan;
use App\Models\MasterBahan;
use App\Models\PenerimaanDetail;
use Illuminate\Support\Facades\DB;

// =======================
// AUTH ROUTES (Public)
// =======================
Route::get('/', function () {
    return redirect()->route('login');
});
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');

// =======================
// PROTECTED ROUTES (Butuh Login)
// =======================
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {
        $role = session('role');

        // Shared data (cached 5 min)
        $stokMenipis = Cache::remember("dashboard_stok_menipis_" . today()->format('Y-m-d'), 300, function () {
            return DB::table('master_bahan')
            ->join('view_stok_lengkap', 'master_bahan.master_bahan_id', '=', 'view_stok_lengkap.master_bahan_id')
            ->join('satuan', 'master_bahan.satuan_id', '=', 'satuan.satuan_id')
            ->leftJoin(DB::raw('(SELECT master_bahan_id, SUM(jumlah_baik) as total_masuk FROM penerimaan_detail GROUP BY master_bahan_id) as pm'), 'pm.master_bahan_id', '=', 'master_bahan.master_bahan_id')
            ->where('master_bahan.kategori', 'berulang')
            ->where('master_bahan.is_active', 1)
            ->where('view_stok_lengkap.stok_akhir', '>', 0)
            ->where('view_stok_lengkap.stok_akhir', '<', DB::raw('COALESCE(pm.total_masuk, 0) * 0.10'))
            ->select('master_bahan.nama_bahan', 'view_stok_lengkap.stok_akhir', 'satuan.nama_satuan', DB::raw('COALESCE(pm.total_masuk, 0) as total_masuk'))
            ->limit(5)->get();
        });

        $penggunaanPerHari = Cache::remember("dashboard_penggunaan_chart_" . today()->format('Y-m-d'), 300, function () {
            return Penggunaan::select(DB::raw('DATE(created_at) as tanggal'), DB::raw('COUNT(*) as total'))
            ->where('created_at', '>=', now()->subDays(7))
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('tanggal')
            ->get();
        });

        $chartLabels = collect(range(6, 0))->map(fn($i) => now()->subDays($i)->format('D'))->toArray();
        $chartData = collect(range(6, 0))->map(function($i) use ($penggunaanPerHari) {
            $day = $penggunaanPerHari->firstWhere('tanggal', now()->subDays($i)->format('Y-m-d'));
            return $day ? (int)$day->total : 0;
        })->toArray();

        if ($role === 'pimpinan') {
            $dashboardData = Cache::remember("dashboard_pimpinan_" . today()->format('Y-m-d'), 300, function () {
                $rencanaMenunggu = Rencana::where('status', 'menunggu')->count();
                $penggunaanHariIni = Penggunaan::whereDate('created_at', today())->count();
                $rencanaReview = Rencana::where('status', 'menunggu')->with('user')->orderBy('created_at', 'desc')->limit(5)->get();
                $penerimaanHariIni = Penerimaan::whereDate('created_at', today())->count();
                $penggunaanAktif = Penggunaan::where('status', 'proses')->count();
                $totalRencana = Rencana::count();
                return compact('rencanaMenunggu', 'penggunaanHariIni', 'rencanaReview', 'penerimaanHariIni', 'penggunaanAktif', 'totalRencana');
            });
            
            return view('dashboard', array_merge(
                compact('role', 'stokMenipis', 'chartLabels', 'chartData'),
                $dashboardData
            ));
        }

        if ($role === 'logistik') {
            $dashboardData = Cache::remember("dashboard_logistik_" . today()->format('Y-m-d'), 300, function () {
                $rencanaDireview = Rencana::where('status', 'disetujui')->whereDate('approved_at', today())->count();
                $penerimaanHariIni = Penerimaan::whereDate('created_at', today())->count();
                $penggunaanHariIni = Penggunaan::whereDate('created_at', today())->count();
                $penggunaanAktif = Penggunaan::where('status', 'proses')->count();
                $penggunaanSelesai = Penggunaan::where('status', 'selesai')->whereDate('completed_at', today())->with('user')->limit(5)->get();
                $rencanaSiap = Rencana::where('status', 'disetujui')->orderBy('approved_at', 'desc')->limit(5)->get();
                $penggunaanPerJenis = Penggunaan::select('jenis_penggunaan', DB::raw('COUNT(*) as total'))
                    ->groupBy('jenis_penggunaan')->get();
                $jenisLabels = $penggunaanPerJenis->pluck('jenis_penggunaan')->map(fn($v) => ucfirst($v))->toArray();
                $jenisData = $penggunaanPerJenis->pluck('total')->toArray();
                return compact('rencanaDireview', 'penerimaanHariIni', 'penggunaanHariIni', 'penggunaanAktif', 'penggunaanSelesai', 'rencanaSiap', 'jenisLabels', 'jenisData');
            });
            
            return view('dashboard', array_merge(
                compact('role', 'stokMenipis', 'chartLabels', 'chartData'),
                $dashboardData
            ));
        }

        if ($role === 'akuntansi') {
            $dashboardData = Cache::remember("dashboard_akuntansi_" . today()->format('Y-m-d'), 300, function () {
                $rencanaDireview = Rencana::where('status', 'disetujui')->count();
                $penggunaanSelesai = Penggunaan::where('status', 'selesai')->count();
                $totalPengeluaran = PenerimaanDetail::whereHas('penerimaan', fn($q) => $q->where('status', 'selesai'))
                    ->select(DB::raw('COALESCE(SUM(jumlah_baik * harga_satuan), 0) as total'))->first()->total;
                $rencanaPerStatus = Rencana::select('status', DB::raw('COUNT(*) as total'))
                    ->groupBy('status')->get();
                $statusLabels = $rencanaPerStatus->pluck('status')->map(fn($v) => ucfirst($v))->toArray();
                $statusData = $rencanaPerStatus->pluck('total')->toArray();
                $rencanaTerbaru = Rencana::with('user')->orderBy('created_at', 'desc')->limit(5)->get();
                $penggunaanTerbaru = Penggunaan::where('status', 'selesai')->with('user')->orderBy('completed_at', 'desc')->limit(5)->get();
                return compact('rencanaDireview', 'penggunaanSelesai', 'totalPengeluaran', 'statusLabels', 'statusData', 'rencanaTerbaru', 'penggunaanTerbaru');
            });
            
            return view('dashboard', array_merge(
                compact('role', 'stokMenipis', 'chartLabels', 'chartData'),
                $dashboardData
            ));
        }

        return view('dashboard', compact('role'));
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
    // SATUAN (via modal popup)
    // =======================
    Route::get('/satuan', [SatuanController::class, 'index'])->name('satuan.index');
    Route::post('/satuan', [SatuanController::class, 'store'])->name('satuan.store');
    Route::post('/satuan/{satuan}/update', [SatuanController::class, 'update'])->name('satuan.update');
    Route::delete('/satuan/{satuan}', [SatuanController::class, 'destroy'])->name('satuan.destroy');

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
Route::resource('penerimaan', PenerimaanController::class)->except(['create', 'store', 'edit', 'update']);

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