<?php

namespace App\Http\Controllers;

use App\Models\Rencana;
use App\Models\RencanaDetail;
use App\Models\MasterBahan;
use App\Models\Supplier;
use App\Models\Satuan;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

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
        $data = $query->latest('rencana_id')->get();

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
                'dibuat_oleh' => null,      // Sementara null, nanti +auth
            ]);

            foreach ($request->detail ?? [] as $d) {
                // Skip jika tidak lengkap
                if (empty($d['bahan_nama']) || empty($d['qty']) || empty($d['harga'])) {
                    continue;
                }

                //  KONVERSI NAMA BAHAN → ID
                // Cari master_bahan_id berdasarkan nama yang diketik user
                $bahan = MasterBahan::where('nama_bahan', $d['bahan_nama'])->first();

                if (!$bahan) {
                    // Opsional: bisa throw error atau skip
                    continue;
                }

                //  Format harga: "80.000" → 80000
                $hargaBersih = is_string($d['harga']) ? str_replace('.', '', $d['harga']) : $d['harga'];

                RencanaDetail::create([
                    'rencana_id' => $rencana->rencana_id,
                    'master_bahan_id' => $bahan->master_bahan_id,  // ✅ Pakai ID dari lookup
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

            // ✅ VALIDASI KETAT: Bahan wajib ada & valid
            'detail.*.bahan' => 'required|exists:master_bahan,master_bahan_id',
            'detail.*.supplier' => 'required|exists:supplier,supplier_id',
            'detail.*.qty' => 'required|numeric|min:0.01',
            'detail.*.harga' => 'required|numeric|min:0',
            'detail.*.satuan_id' => 'required|exists:satuan,satuan_id',
        ], [
            'detail.*.bahan.required' => 'Baris bahan ke-:position wajib dipilih dari daftar',
            'detail.*.bahan.exists' => 'Bahan yang dipilih tidak valid',
        ]);

        DB::beginTransaction();
        try {
            // update header
            Rencana::where('rencana_id', $id)->update([
                'tanggal_mulai' => $request->tanggal_mulai,
                'tanggal_selesai' => $request->tanggal_selesai,
                'jumlah_porsi' => $request->jumlah_porsi,
            ]);

            // hapus detail lama
            RencanaDetail::where('rencana_id', $id)->delete();

            // insert ulang detail
            foreach ($request->detail as $index => $d) {
                if (empty($d['bahan']) || empty($d['qty']) || empty($d['harga'])) {
                    \Log::warning("Baris ke-{$index} di-skip karena data tidak lengkap", [
                        'bahan' => $d['bahan'] ?? null,
                        'qty' => $d['qty'] ?? null,
                    ]);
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

            DB::commit();
            return redirect()->route('rencana.index')->with('success', '✅ Berhasil diupdate');

        } catch (\Exception $e) {
            DB::rollback();
            \Log::error('Update Rencana Error: ' . $e->getMessage());

            // ✅ PERTAHANKAN SEMUA INPUT + ERROR MESSAGE JELAS
            return back()->withInput()->with(
                'error',
                'Gagal update: ' . $e->getMessage() .
                '. Pastikan semua bahan dipilih dari daftar (bukan ketik manual).'
            );
        }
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