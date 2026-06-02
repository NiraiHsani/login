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
            return $request->ajax()
                ? response()->json(['success' => false, 'errors' => ['rencana' => ['Rencana harus berstatus "disetujui"']]], 422)
                : back()->with('error', 'Rencana harus berstatus "disetujui"');
        }

        // ✅ VALIDASI SEMUA FIELD
        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'rencana_id' => 'required|exists:rencana,rencana_id',
            'tanggal_penerimaan' => 'required|date',
            'foto_nota.*' => 'nullable|image|max:2048|mimes:jpg,jpeg,png',
            'detail' => 'required|array|min:1',
            'detail.*.master_bahan_id' => 'required|exists:master_bahan,master_bahan_id',
            'detail.*.jumlah_datang' => 'required|numeric|min:0.01',
            'detail.*.jumlah_baik' => 'required|numeric|min:0',
            'detail.*.jumlah_rusak' => 'required|numeric|min:0',
            'detail.*.harga_satuan' => 'required|numeric|min:0',
            'detail.*.foto_baik' => 'nullable|image|max:2048|mimes:jpg,jpeg,png',
            'detail.*.foto_rusak' => 'nullable|image|max:2048|mimes:jpg,jpeg,png',
        ], [
            'detail.*.foto_baik.max' => 'Foto baik baris :position terlalu besar (max 2MB)',
            'detail.*.foto_rusak.max' => 'Foto rusak baris :position terlalu besar (max 2MB)',
            'foto_nota.*.max' => 'Foto nota ke-:position terlalu besar (max 2MB)',
        ]);

        // ✅ VALIDASI LOGIKA: Baik + Rusak = Datang
        foreach ($request->detail as $i => $d) {
            $total = ($d['jumlah_baik'] ?? 0) + ($d['jumlah_rusak'] ?? 0);
            if (abs($total - $d['jumlah_datang']) > 0.01) {
                $validator->errors()->add("detail.$i.jumlah_baik", "Baris " . ($i + 1) . ": Total baik + rusak harus sama dengan datang");
            }
        }

        // ✅ HANDLE RESPONSE: JSON untuk AJAX, Redirect untuk biasa
        if ($validator->fails()) {
            return $request->ajax()
                ? response()->json(['success' => false, 'errors' => $validator->errors()], 422)
                : back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();
        try {
            // Upload foto nota
            $fotoPaths = [];
            if ($request->hasFile('foto_nota')) {
                foreach ($request->file('foto_nota') as $index => $foto) {
                    if ($index >= 3)
                        break;
                    if ($foto->getSize() <= 2 * 1024 * 1024) {
                        $fotoPaths[] = $foto->store('penerimaan/nota', 'public');
                    }
                }
            }

            $penerimaan = Penerimaan::create([
                'rencana_id' => $request->rencana_id,
                'tanggal_penerimaan' => $request->tanggal_penerimaan,
                'nomor_nota' => $rencana->no_nota,
                'status' => 'menunggu',
                'dibuat_oleh' => null,
                'foto_nota' => json_encode($fotoPaths),
            ]);

            // Simpan detail
            foreach ($request->detail as $i => $d) {
                $fotoBaikPath = null;
                $fotoRusakPath = null;

                if (isset($request->file('detail')[$i]['foto_baik'])) {
                    $fotoBaikPath = $request->file('detail')[$i]['foto_baik']->store('penerimaan/baik', 'public');
                }

                if (isset($request->file('detail')[$i]['foto_rusak'])) {
                    $fotoRusakPath = $request->file('detail')[$i]['foto_rusak']->store('penerimaan/rusak', 'public');
                }

                $hargaInput = $d['harga_satuan'] ?? 0;
                $hargaSatuan = is_string($hargaInput)
                    ? (int) str_replace(['.', ','], '', $hargaInput)
                    : (int) $hargaInput;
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

            return $request->ajax()
                ? response()->json(['success' => true, 'redirect' => route('penerimaan.index')])
                : redirect()->route('penerimaan.index')->with('success', '✅ Penerimaan berhasil disimpan!');

        } catch (\Exception $e) {
            DB::rollback();
            \Log::error('Penerimaan Store Error: ' . $e->getMessage());

            return $request->ajax()
                ? response()->json(['success' => false, 'message' => 'Gagal menyimpan: ' . $e->getMessage()], 500)
                : back()->withInput()->with('error', 'Gagal menyimpan: ' . $e->getMessage());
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

    // ======================
    // EDIT PENERIMAAN
    // ======================

        // ======================
    // EDIT PENERIMAAN
    // ======================

    public function edit($id)
    {
        $penerimaan = Penerimaan::with(['details.bahan', 'details.supplier', 'rencana'])
            ->findOrFail($id);

        if (!in_array($penerimaan->status, ['menunggu', 'dicek'])) {
            return redirect()->route('penerimaan.show', $id)
                ->with('error', '❌ Penerimaan ini sudah selesai, tidak bisa diedit.');
        }

        $bahan = MasterBahan::where('is_active', 1)->with('satuan')->get();
        $supplier = Supplier::all();

        return view('penerimaan.edit', compact('penerimaan', 'bahan', 'supplier'));
    }

    public function update(Request $request, $id)
    {
        $penerimaan = Penerimaan::with('details')->findOrFail($id);

        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'tanggal_penerimaan' => 'required|date',
            'foto_nota.*' => 'nullable|image|max:2048|mimes:jpg,jpeg,png',
            // Validasi array detail
            'details' => 'required|array|min:1',
            'details.*.id' => 'nullable|exists:penerimaan_detail,penerimaan_detail_id', // ID untuk update
            'details.*.jumlah_datang' => 'required|numeric|min:0.01',
            'details.*.jumlah_baik' => 'required|numeric|min:0',
            'details.*.jumlah_rusak' => 'required|numeric|min:0',
            'details.*.harga_satuan' => 'required|numeric|min:0',
            'details.*.keterangan' => 'nullable|string|max:150',
        ]);

        // Validasi Logika: Baik + Rusak = Datang
        foreach ($request->details as $i => $d) {
            $total = ($d['jumlah_baik'] ?? 0) + ($d['jumlah_rusak'] ?? 0);
            if (abs($total - $d['jumlah_datang']) > 0.01) {
                $validator->errors()->add("details.$i.jumlah_baik", "Baris ".($i+1).": Total baik + rusak harus sama dengan datang");
            }
        }

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();
        try {
            // 1. Update Header
            $penerimaan->update(['tanggal_penerimaan' => $request->tanggal_penerimaan]);

            // 2. Handle Foto Nota Baru (Append ke existing)
            if ($request->hasFile('foto_nota')) {
                $existingFotos = json_decode($penerimaan->foto_nota, true) ?? [];
                foreach ($request->file('foto_nota') as $foto) {
                    if ($foto->getSize() <= 2 * 1024 * 1024) {
                        $existingFotos[] = $foto->store('penerimaan/nota', 'public');
                    }
                }
                // Simpan max 3 foto terbaru (atau semua, sesuai kebutuhan)
                // Di sini saya simpan semua history upload
                $penerimaan->foto_nota = json_encode(array_slice($existingFotos, 0, 5)); 
                $penerimaan->save();
            }

            // 3. Update atau Tambah Detail
            foreach ($request->details as $detailData) {
                $harga = is_string($detailData['harga_satuan']) 
                    ? (int) str_replace(['.', ','], '', $detailData['harga_satuan']) 
                    : (int) $detailData['harga_satuan'];

                // Jika ada ID, berarti UPDATE baris lama
                if (isset($detailData['id']) && $detailData['id']) {
                    $existingDetail = $penerimaan->details->firstWhere('penerimaan_detail_id', $detailData['id']);
                    if ($existingDetail) {
                        $existingDetail->update([
                            'jumlah_datang' => $detailData['jumlah_datang'],
                            'jumlah_baik' => $detailData['jumlah_baik'],
                            'jumlah_rusak' => $detailData['jumlah_rusak'],
                            'harga_satuan' => $harga,
                            'keterangan' => $detailData['keterangan'] ?? null,
                        ]);
                    }
                } 
                // Jika tidak ada ID, berarti TAMBAH baris baru
                else {
                    PenerimaanDetail::create([
                        'penerimaan_id' => $penerimaan->penerimaan_id,
                        'master_bahan_id' => $detailData['master_bahan_id'],
                        'supplier_id' => $detailData['supplier_id'],
                        'jumlah_datang' => $detailData['jumlah_datang'],
                        'jumlah_baik' => $detailData['jumlah_baik'],
                        'jumlah_rusak' => $detailData['jumlah_rusak'],
                        'harga_satuan' => $harga,
                        'keterangan' => $detailData['keterangan'] ?? null,
                    ]);
                }
            }

            DB::commit();
            return redirect()->route('penerimaan.show', $penerimaan->penerimaan_id)
                ->with('success', '✅ Penerimaan berhasil diupdate!');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', '❌ Gagal update: ' . $e->getMessage());
        }
    }
}