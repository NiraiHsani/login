<?php

namespace App\Http\Controllers;

use App\Models\MasterBahan;
use App\Models\Satuan;
use Illuminate\Http\Request;

class MasterBahanController extends Controller
{
    // 1. Tampilkan Tabel List
    public function index(Request $request)
    {
        $query = MasterBahan::with('satuan');

        // Filter status
        if ($request->filled('status')) {
            if ($request->status === 'non-aktif') {
                $query->where('is_active', 0);
            } elseif ($request->status === 'aktif') {
                $query->where('is_active', 1);
            }
            // jika 'all' → tidak filter
        } else {
            // Default: hanya tampilkan aktif
            $query->where('is_active', 1);
        }

        // Filter pencarian bahan
        if ($request->filled('search')) {
            $query->where('nama_bahan', 'like', '%' . $request->search . '%');
        }

        //filter jenis bahan
        if ($request->filled('jenis')) {
            $query->where('jenis', $request->jenis);
        }

        $bahan = $query->orderBy('nama_bahan', 'asc')->paginate(15);

        return view('master_bahan.index', compact('bahan'));
    }

    // 2. Form Tambah
    public function create()
    {
        $satuans = Satuan::all(); // Ambil data satuan untuk dropdown
        return view('master_bahan.form', compact('satuans'), ['isEdit' => false]);
    }

    // 3. Simpan Data Baru
    public function store(Request $request)
    {
        // Validasi ketat agar data sesuai database
        $validated = $request->validate([
            'nama_bahan' => 'required|string|max:100|unique:master_bahan,nama_bahan',
            'kategori' => 'required|in:sekali_pakai,berulang',
            'jenis' => 'required|in:makanan,operasional',
            'lokasi_simpan' => 'required|in:basah,kering',
            'satuan_id' => 'required|exists:satuan,satuan_id',
            'stok_min_persen' => 'required|integer|min:0',
            'is_active' => 'required|boolean',
        ]);

        $bahan = MasterBahan::create($validated);

        // ✅ DETECT AJAX REQUEST
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => '✅ Bahan berhasil ditambahkan!',
                'id' => $bahan->master_bahan_id,
                'data' => $bahan
            ]);
        }

        // Request biasa (bukan AJAX)
        return redirect()->route('master-bahan.index')
            ->with('success', '✅ Bahan baku berhasil ditambahkan!');
    }
    // 4. Form Edit
    public function edit(MasterBahan $masterBahan)
    {
        $satuans = Satuan::all();
        // Menggunakan variabel $masterBahan bawaan Laravel (route model binding)
        return view('master_bahan.form', compact('masterBahan', 'satuans'), ['isEdit' => true]);
    }

    // 5. Update Data
    public function update(Request $request, MasterBahan $masterBahan)
    {
        // Validasi (unique diabaikan untuk ID yang sedang diedit)
        $validated = $request->validate([
            'nama_bahan' => 'required|string|max:100|unique:master_bahan,nama_bahan,' . $masterBahan->master_bahan_id . ',master_bahan_id',
            'kategori' => 'required|in:sekali_pakai,berulang',
            'jenis' => 'required|in:makanan,operasional',
            'lokasi_simpan' => 'required|in:basah,kering',
            'satuan_id' => 'required|exists:satuan,satuan_id',
            'stok_min_persen' => 'required|integer|min:0',
            'is_active' => 'required|boolean',
        ]);

        $masterBahan->update($validated);

        return redirect()->route('master-bahan.index')
            ->with('success', '✅ Data bahan berhasil diperbarui!');
    }

    // 6. Hapus Data

    public function destroy(MasterBahan $masterBahan)
    {
        // Cek apakah bahan sudah digunakan di transaksi
        $usedInPenerimaan = \DB::table('penerimaan_detail')
            ->where('master_bahan_id', $masterBahan->master_bahan_id)
            ->exists();

        $usedInRencana = \DB::table('rencana_detail')
            ->where('master_bahan_id', $masterBahan->master_bahan_id)
            ->exists();

        $usedInPenggunaan = \DB::table('penggunaan_detail')
            ->where('master_bahan_id', $masterBahan->master_bahan_id)
            ->exists();

        if ($usedInPenerimaan || $usedInRencana || $usedInPenggunaan) {
            // ❌ Tidak bisa hapus fisik → Soft delete saja
            $masterBahan->update(['is_active' => 0]);

            return redirect()->route('master-bahan.index')
                ->with('warning', '⚠️ Bahan "' . $masterBahan->nama_bahan . '" sudah digunakan dalam transaksi. <br>✅ Status diubah menjadi <strong>Tidak Aktif</strong> (tidak muncul di form baru, tapi history tetap ada).');
        }

        // ✅ Bisa hapus fisik jika belum pernah dipakai
        $masterBahan->delete();

        return redirect()->route('master-bahan.index')
            ->with('success', '🗑️ Bahan berhasil dihapus!');
    }

    // untuk menonaktifkan/aktifkan bahan 
    public function restore($id)
    {
        $bahan = MasterBahan::findOrFail($id);
        $bahan->update(['is_active' => 1]);

        return redirect()->route('master-bahan.index')
            ->with('success', '✅ Bahan "' . $bahan->nama_bahan . '" diaktifkan kembali!');
    }

    public function toggleStatus(Request $request, MasterBahan $masterBahan)
    {
        $validated = $request->validate(['is_active' => 'required|boolean']);
        $masterBahan->update(['is_active' => $validated['is_active']]);

        return response()->json(['success' => true]);
    }
}