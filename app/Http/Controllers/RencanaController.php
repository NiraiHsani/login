<?php

namespace App\Http\Controllers;

use App\Models\Rencana;
use App\Models\RencanaDetail;
use App\Models\MasterBahan;
use App\Models\Supplier;
use App\Models\Satuan;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Helpers\NotifikasiHelper;

class RencanaController extends Controller
{
    // RencanaController.php - method index()

    public function index(Request $request)
    {
        // Clear cache sebelum query
        $query = Rencana::with(['details.bahan', 'details.supplier', 'details.satuan']);

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search
        if ($request->filled('search')) {
            $query->where('no_nota', 'like', '%' . $request->search . '%')
                ->orWhere('tanggal_mulai', 'like', '%' . $request->search . '%');
        }

        //  Ambil data fresh dari database
        $data = $query->latest('rencana_id')->paginate(10);

        // Hitung total per rencana
        foreach ($data as $r) {
            $r->total = $r->details->sum('subtotal');
        }

        return view('rencana.index', compact('data'));
    }

    public function create()
    {
        $bahan = MasterBahan::where('is_active', 1)->with('satuan')->get();
        $supplier = Supplier::all();
        $satuan = Satuan::all();

        return view('rencana.create', compact('bahan', 'supplier', 'satuan'));
    }


    public function store(Request $request)
    {
        //  VALIDASI INPUT: Pastikan data yang masuk sesuai aturan
        $request->validate(
            [
                'tanggal_mulai' => 'required|date',
                'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai', // ✅ VALIDASI
                'jumlah_porsi' => 'required|numeric|min:1',
                'detail.*.bahan' => 'required|exists:master_bahan,master_bahan_id',
                'detail.*.supplier' => 'required|exists:supplier,supplier_id',
                'detail.*.qty' => 'required|numeric|min:0.01',
                'detail.*.harga' => 'required|numeric|min:0',
                'detail.*.satuan_id' => 'required|exists:satuan,satuan_id',
            ],
            [
                'tanggal_selesai.after_or_equal' => '❌ Tanggal selesai tidak boleh lebih awal dari tanggal mulai!',
            ]
        );

        // DATABASE TRANSACTION: Pastikan semua data tersimpan atau tidak sama sekali (atomik)
        DB::beginTransaction();

        try {
            // GENERATE NO. NOTA OTOMATIS
            // Format: RNC-20260413-001 (RNC + tanggal + urutan harian)
            $count = Rencana::whereDate('created_at', today())->count() + 1;
            $noNota = 'RNC-' . now()->format('Ymd') . '-' . str_pad($count, 3, '0', STR_PAD_LEFT);

            // SIMPAN HEADER RENCANA
            $rencana = Rencana::create([
                'tanggal_mulai' => $request->tanggal_mulai,
                'tanggal_selesai' => $request->tanggal_selesai,
                'jumlah_porsi' => $request->jumlah_porsi,
                'no_nota' => $noNota,      // ← Simpan No. Nota unik
                'status' => 'draft',        // Default status: draft (menunggu approval)
                'user_id' => session('user_id'),
            ]);

            // ✅ NOTIFIKASI: Kirim ke Pimpinan untuk approval
            NotifikasiHelper::kirimKeRole(
                'pimpinan',
                '📋 Rencana Baru Masuk',
                'Halo Pimpinan, ada rencana baru dari Akuntansi yang perlu direview. Silakan cek menu Approval Rencana.',
                'warning'
            );

            foreach ($request->detail ?? [] as $d) {
                // Skip jika tidak lengkap
                if (empty($d['bahan']) || empty($d['qty']) || empty($d['harga'])) {
                    continue;
                }

                //  Format harga: "80.000" → 80000
                $hargaBersih = is_string($d['harga']) ? str_replace('.', '', $d['harga']) : $d['harga'];

                RencanaDetail::create([
                    'rencana_id' => $rencana->rencana_id,
                    'master_bahan_id' => $d['bahan'],
                    'supplier_id' => $d['supplier'],
                    'jumlah_rencana' => $d['qty'],
                    'harga' => $hargaBersih,
                    'satuan_id' => $d['satuan_id'],
                ]);

            }

            // COMMIT: Semua sukses, simpan permanen ke DB
            DB::commit();

            //  FEEDBACK: Beri pesan sukses + tampilkan No. Nota
            return redirect()->route('rencana.index')
                ->with('success', '✅ Rencana berhasil disimpan. No. Nota: ' . $noNota);

        } catch (\Exception $e) {
            //  ROLLBACK: Jika ada error, batalkan semua perubahan (aman!)
            DB::rollback();

            //  LOG ERROR: Catat ke file storage/logs/laravel.log untuk debugging
            \Log::error('Rencana Store Error: ' . $e->getMessage());

            //  KEMBALI KE FORM: Tampilkan error + pertahankan input user (withInput)
            return back()->withInput()->with('error', 'Gagal menyimpan: ' . $e->getMessage());
        }
    }
    // method edit
    public function edit($id)
    {
        $rencana = Rencana::with('details')->findOrFail($id);

        $bahan = MasterBahan::where('is_active', 1)->orderBy('nama_bahan')->get();
        $supplier = Supplier::all();
        $satuan = Satuan::all();

        return view('rencana.edit', compact('rencana', 'bahan', 'supplier', 'satuan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'jumlah_porsi' => 'required|numeric',
            'detail.*.bahan' => 'required|exists:master_bahan,master_bahan_id',
            'detail.*.supplier' => 'required|exists:supplier,supplier_id',
            'detail.*.qty' => 'required|numeric|min:0.01',
            'detail.*.harga' => 'required|numeric|min:0',
            'detail.*.satuan_id' => 'required|exists:satuan,satuan_id',
        ], [
            'detail.*.bahan.required' => 'Baris bahan wajib dipilih dari daftar',
            'detail.*.bahan.exists' => 'Bahan yang dipilih tidak valid',
        ]);

        DB::beginTransaction();
        try {
            // ✅ FIX: Ambil object model dulu agar bisa akses ->status
            $rencana = Rencana::findOrFail($id);

            // Update header
            $rencana->update([
                'tanggal_mulai' => $request->tanggal_mulai,
                'tanggal_selesai' => $request->tanggal_selesai,
                'jumlah_porsi' => $request->jumlah_porsi,
            ]);

            // ✅ NOTIFIKASI: Rencana direvisi - kirim ke Pimpinan lagi
            NotifikasiHelper::kirimKeRole(
                'pimpinan',
                '🔄 Rencana Direvisi',
                'Rencana nomor ' . $rencana->no_nota . ' telah direvisi oleh Akuntansi. Mohon review ulang untuk persetujuan.',
                'warning'
            );

            // Hapus detail lama
            RencanaDetail::where('rencana_id', $id)->delete();

            // Insert ulang detail
            foreach ($request->detail as $index => $d) {
                if (empty($d['bahan']) || empty($d['qty']) || empty($d['harga'])) {
                    \Log::warning("Baris ke-{$index} di-skip karena data tidak lengkap");
                    continue;
                }

                RencanaDetail::create([
                    'rencana_id' => $id,
                    'master_bahan_id' => $d['bahan'],
                    'supplier_id' => $d['supplier'],
                    'jumlah_rencana' => $d['qty'],
                    'harga' => $d['harga'],
                    'satuan_id' => $d['satuan_id'],
                ]);
            }

            // ✅ AUTO KIRIM ULANG JIKA STATUS REVISI
            if ($rencana->status === 'revisi') {
                $rencana->update([
                    'status' => 'menunggu',
                    'catatan_approval' => null,
                ]);
                $successMsg = "✅ Revisi selesai! Rencana dikirim ulang ke Pimpinan.";
            } else {
                $successMsg = "✅ Rencana berhasil diupdate.";
            }

            DB::commit();
            return redirect()->route('rencana.index')->with('success', $successMsg);

        } catch (\Exception $e) {
            DB::rollback();
            \Log::error('Update Rencana Error: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Gagal update: ' . $e->getMessage());
        }
    }

    /**
     * Halaman Approval Pimpinan (List rencana menunggu/revisi)
     */
    public function approvalIndex(Request $request)
    {
        $query = Rencana::with(['details.bahan', 'details.supplier', 'details.satuan'])
            ->whereIn('status', ['menunggu', 'revisi', 'disetujui']);

        // Search
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('no_nota', 'like', '%' . $request->search . '%')
                    ->orWhere('tanggal_mulai', 'like', '%' . $request->search . '%');
            });
        }

        // Filter status (optional)
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $rencana = $query->latest('created_at')->paginate(10);

        return view('rencana.approval-index', compact('rencana'));
    }



    /**
     * Halaman Review Detail Rencana
     */
    public function showApproval($id)
    {
        $rencana = Rencana::with(['details.bahan', 'details.supplier', 'details.satuan'])->findOrFail($id);

        // if (!in_array($rencana->status, ['menunggu', 'revisi'])) {
        //     return redirect()->route('rencana.approval-index')
        //         ->with('warning', 'Rencana ini sudah diproses.');
        // }

        return view('rencana.approval-detail', compact('rencana'));
    }

    /**
     * Proses Setujui / Kembalikan Revisi
     */
    public function processApproval(Request $request, $id)
    {
        $validated = $request->validate([
            'action' => 'required|in:setujui,revisi',
            'catatan' => 'nullable|string|max:100',
        ]);

        // Validasi manual: catatan wajib jika revisi
        if ($validated['action'] === 'revisi' && empty(trim($validated['catatan']))) {
            return back()->withInput()->with('error', '⚠️ Catatan WAJIB diisi jika mengembalikan revisi!');
        }

        $rencana = Rencana::findOrFail($id);

        DB::beginTransaction();
        try {
            $rencana->update([
                'status' => $validated['action'] === 'setujui' ? 'disetujui' : 'revisi',
                'catatan_approval' => $validated['catatan'] ?? null,
                'approved_by' => 1,
                'approved_at' => now(),
            ]);

            if ($rencana->status === 'disetujui') {
                // ✅ NOTIFIKASI: Rencana disetujui - kirim ke Akuntansi & Logistik
                NotifikasiHelper::kirimKeRole(
                    'akuntansi',
                    '✅ Rencana Disetujui',
                    'Rencana nomor ' . $rencana->no_nota . ' telah DISETUJUI oleh Pimpinan. Silakan lanjutkan ke proses penerimaan.',
                    'success'
                );

                NotifikasiHelper::kirimKeRole(
                    'logistik',
                    '📦 Rencana Disetujui - Siap Diterima',
                    'Rencana nomor ' . $rencana->no_nota . ' telah disetujui. Silakan cek menu "Pilih Rencana" untuk melakukan penerimaan barang.',
                    'info'
                );
            } else {
                // ✅ NOTIFIKASI: Perlu revisi - kirim ke Akuntansi
                NotifikasiHelper::kirimKeRole(
                    'akuntansi',
                    '⚠️ Rencana Perlu Revisi',
                    'Rencana nomor ' . $rencana->no_nota . ' perlu direvisi. Catatan: ' . $validated['catatan'],
                    'error'
                );
            }

            DB::commit();

            $pesan = $validated['action'] === 'setujui'
                ? "✅ Rencana #{$rencana->no_nota} DISETUJUI & siap ke Penerimaan!"
                : "🔄 Rencana #{$rencana->no_nota} DIKEMBALIKAN untuk REVISI";

            return redirect()->route('rencana.approval-index')->with('success', $pesan);

        } catch (\Exception $e) {
            DB::rollback();
            \Log::error('Approval Error: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Gagal memproses: ' . $e->getMessage());
        }
    }

    /**
     * Akuntan kirim rencana ke pimpinan untuk approval
     */
    public function submitForApproval($id)
    {
        $rencana = Rencana::findOrFail($id);

        // Hanya bisa kirim jika status draft
        if ($rencana->status !== 'draft') {
            return back()->with('error', 'Rencana ini sudah diproses!');
        }

        $rencana->update([
            'status' => 'menunggu',
            'updated_at' => now(),
        ]);

        return redirect()->route('rencana.index')
            ->with('success', "✅ Rencana #{$rencana->no_nota} dikirim ke pimpinan untuk approval");
    }

    // method hapus
    public function destroy($id)
    {
        DB::beginTransaction();

        try {
            // hapus detail dulu
            RencanaDetail::where('rencana_id', $id)->delete();

            // hapus header
            Rencana::where('rencana_id', $id)->delete();

            DB::commit();

            return redirect()->route('rencana.index')->with('success', 'Berhasil dihapus');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', $e->getMessage());
        }
    }
}