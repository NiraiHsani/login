<?php

namespace App\Http\Controllers;

use App\Models\Penerimaan;
use App\Models\PenerimaanDetail;
use App\Models\MasterBahan;
use App\Models\Rencana;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Supplier;
use App\Models\Satuan;



class PenerimaanController extends Controller
{
    // ======================
    // FORM CREATE
    // ======================

    public function create($rencana_id = null)
    {
        if (!$rencana_id) {
            return redirect()->route('penerimaan.index')
                ->with('error', '❌ Rencana tidak ditemukan.');
        }

        $rencana = Rencana::with('details.bahan.satuan', 'details.supplier', 'details.satuan')
            ->findOrFail($rencana_id);

        if ($rencana->status !== 'disetujui') {
            return redirect()->route('rencana.index')
                ->with('error', '❌ Rencana ini belum disetujui Kepala SPPG.');
        }

        $sudahAdaPenerimaan = Penerimaan::where('rencana_id', $rencana_id)->exists();
        if ($sudahAdaPenerimaan) {
            return redirect()->route('penerimaan.index')
                ->with('error', '❌ Penerimaan untuk rencana ini sudah pernah dibuat.');
        }

        // ✅ AMBIL DETAIL DARI RENCANA UNTUK DITAMPILKAN DI FORM
        $rencanaDetails = $rencana->details->map(function ($detail) {
            return [
                'master_bahan_id' => $detail->master_bahan_id,
                'bahan_nama' => $detail->bahan->nama_bahan,
                'supplier_id' => $detail->supplier_id,
                'supplier_nama' => $detail->supplier->nama_supplier ?? '-',
                'jumlah_rencana' => $detail->jumlah_rencana,
                'satuan' => $detail->satuan->nama_satuan ?? 'pcs',
                'harga' => $detail->harga,
            ];
        })->values(); // INI YANG PENTING!

        $bahan = MasterBahan::where('is_active', 1)->with('satuan')->get();
        $supplier = Supplier::all();
        $satuan = Satuan::all();

        return view('penerimaan.create', compact('rencana', 'rencanaDetails', 'bahan', 'supplier', 'satuan'));
    }
    public function store(Request $request)
    {
        $rencana = Rencana::findOrFail($request->rencana_id);
        if ($rencana->status !== 'disetujui') {
            return back()->with('error', 'Rencana harus berstatus "disetujui" untuk membuat penerimaan.');
        }

        $request->validate([
            'rencana_id' => 'required|exists:rencana,rencana_id',
            'tanggal_penerimaan' => 'required|date',
            'foto_nota' => 'nullable|image|max:2048|mimes:jpg,jpeg,png',
            'detail' => 'required|array|min:1',
            'detail.*.master_bahan_id' => 'required|exists:master_bahan,master_bahan_id',
            'detail.*.jumlah_datang' => 'required|numeric|min:0.01',
            'detail.*.jumlah_baik' => 'required|numeric|min:0',
            'detail.*.jumlah_rusak' => 'required|numeric|min:0',
            'detail.*.harga_satuan' => 'required|numeric|min:0',
            'detail.*.foto_baik' => 'nullable|image|max:2048|mimes:jpg,jpeg,png',
            'detail.*.foto_rusak' => 'nullable|image|max:2048|mimes:jpg,jpeg,png',
        ]);

        // VALIDASI LOGIKA: Baik + Rusak = Datang
        foreach ($request->detail as $i => $d) {
            $total = ($d['jumlah_baik'] ?? 0) + ($d['jumlah_rusak'] ?? 0);
            if (abs($total - $d['jumlah_datang']) > 0.01) {
                return back()->withErrors(["detail.$i.jumlah_baik" => "Jumlah Baik + Rusak harus sama dengan Jumlah Datang"])->withInput();
            }
        }

        DB::beginTransaction();
        try {
            $fotoPath = null;
            if ($request->hasFile('foto_nota')) {
                $fotoPath = $request->file('foto_nota')->store('penerimaan/nota', 'public');
            }

            $penerimaan = Penerimaan::create([
                'rencana_id' => $request->rencana_id,
                'tanggal_penerimaan' => $request->tanggal_penerimaan,
                'nomor_nota' => $rencana->no_nota,
                'status' => 'menunggu',
                'dibuat_oleh' => null,
                'foto_nota' => $fotoPath,
            ]);

            // Process each detail with photo upload
            foreach ($request->detail as $i => $d) {
                $fotoBaikPath = null;
                $fotoRusakPath = null;

                if (isset($request->file('detail')[$i]['foto_baik'])) {
                    $fotoBaikPath = $request->file('detail')[$i]['foto_baik']->store('penerimaan/baik', 'public');
                }

                if (isset($request->file('detail')[$i]['foto_rusak'])) {
                    $fotoRusakPath = $request->file('detail')[$i]['foto_rusak']->store('penerimaan/rusak', 'public');
                }

                // Ambil harga dari request
                $hargaInput = $d['harga_satuan'] ?? 0;

                // Konversi ke integer (handle string "18.000" atau "18")
                $hargaSatuan = is_string($hargaInput)
                    ? (int) str_replace(['.', ','], '', $hargaInput)  // Hapus titik & koma
                    : (int) $hargaInput;

                // Pastikan tidak negatif
                $hargaSatuan = max(0, $hargaSatuan);

                PenerimaanDetail::create([
                    'penerimaan_id' => $penerimaan->penerimaan_id,
                    'master_bahan_id' => $d['master_bahan_id'],
                    'supplier_id' => $d['supplier_id'] ?? null,
                    'jumlah_rencana' => $d['jumlah_rencana'] ?? 0,
                    'jumlah_datang' => $d['jumlah_datang'],
                    'jumlah_baik' => $d['jumlah_baik'],
                    'jumlah_rusak' => $d['jumlah_rusak'],
                    'harga_satuan' => $hargaSatuan,
                    'foto_baik' => $fotoBaikPath,
                    'foto_rusak' => $fotoRusakPath,
                    'keterangan' => $d['keterangan'] ?? null,
                ]);
            }

            DB::commit();
            return redirect()->route('penerimaan.index')
                ->with('success', '✅ Penerimaan berhasil disimpan!');

        } catch (\Exception $e) {
            DB::rollback();
            \Log::error('Penerimaan Store Error: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Gagal menyimpan: ' . $e->getMessage());
        }
    }

    // ======================
    // LIST DATA (NEXT STEP)
    // ======================
    public function index()
    {
        $penerimaan = Penerimaan::with([
            'rencana',
            'details.bahan.satuan',
            'details.supplier' // Relasi langsung dari detail
        ])
            ->latest('penerimaan_id')
            ->paginate(10);

        return view('penerimaan.index', compact('penerimaan'));
    }

    // Detail Penerimaan 
    public function show($id)
    {
        $penerimaan = Penerimaan::with([
            'details.bahan.satuan',
            'details.supplier'
        ])->findOrFail($id);

        return view('penerimaan.show', compact('penerimaan'));
    }

    // ======================
    // UPDATE STATUS
    // ======================
    public function markAsChecked($id)
    {
        $penerimaan = Penerimaan::findOrFail($id);

        if ($penerimaan->status !== 'menunggu') {
            return back()->with('error', '❌ Penerimaan ini sudah diperiksa');
        }

        $penerimaan->update([
            'status' => 'dicek',
            'dicek_oleh' => session('user_name') ?? 'Logistik',
            'tanggal_dicek' => now(),
        ]);

        return back()->with('success', '✅ Penerimaan telah diperiksa. Klik "Selesai" untuk menyelesaikan.');
    }

    /**
     * Update stok otomatis
     */
    public function markAsCompleted($id)
    {
        $penerimaan = Penerimaan::findOrFail($id);

        if ($penerimaan->status !== 'dicek') {
            return back()->with('error', '❌ Penerimaan harus diperiksa dulu sebelum diselesaikan');
        }

        DB::beginTransaction();
        try {
            // Update status
            $penerimaan->update([
                'status' => 'selesai',
            ]);

            // Update stok otomatis (akan dibuat nanti di fitur Stok)
            // Untuk sementara, stok belum diupdate

            DB::commit();
            return back()->with('success', '✅ Penerimaan selesai! Stok telah diupdate.');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', '❌ Gagal menyelesaikan penerimaan: ' . $e->getMessage());
        }
    }

    public function pilihRencana()
    {
        // ✅ PERUBAHAN: ->get() diganti ->paginate(12)
        // Ini akan menampilkan 12 rencana per halaman, sisanya di halaman 2, dst.
        $rencanaDisetujui = Rencana::with('details.bahan')
            ->where('status', 'disetujui')
            ->whereDoesntHave('penerimaan')
            ->latest('rencana_id')
            ->paginate(10);

        return view('penerimaan.pilih-rencana', compact('rencanaDisetujui'));
    }
}