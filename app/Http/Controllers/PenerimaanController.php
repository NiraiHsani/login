<?php

namespace App\Http\Controllers;

use App\Models\Penerimaan;
use App\Models\PenerimaanDetail;
use App\Models\MasterBahan;
use App\Models\Rencana;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Supplier;
use App\Helpers\NotifikasiHelper;
use App\Models\Satuan;


class PenerimaanController extends Controller
{
    // ======================
    // FORM CREATE
    // ======================

    private function isLogistik()
    {
        if (session('role') !== 'logistik') {
            abort(403, 'Akses ditolak. Hanya admin Logistik yang dapat mengelola penerimaan.');
        }
    }

    public function create($rencana_id = null)
    {
        $this->isLogistik();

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
        $this->isLogistik();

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
            'detail.*.foto_baik.*' => 'nullable|image|max:2048|mimes:jpg,jpeg,png',
            'detail.*.foto_rusak.*' => 'nullable|image|max:2048|mimes:jpg,jpeg,png',
            'detail.*.foto_timbangan.*' => 'nullable|image|max:2048|mimes:jpg,jpeg,png',
            'detail.*.keterangan' => 'nullable|string|max:100',
        ], [
            'detail.*.foto_baik.*.max' => 'Foto baik baris :position terlalu besar (max 2MB)',
            'detail.*.foto_rusak.*.max' => 'Foto rusak baris :position terlalu besar (max 2MB)',
            'detail.*.foto_timbangan.*.max' => 'Foto timbangan baris :position terlalu besar (max 2MB)',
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
            // Upload foto nota (max 10 file)
            $fotoPaths = [];
            if ($request->hasFile('foto_nota')) {
                foreach ($request->file('foto_nota') as $index => $foto) {
                    if ($index >= 10)
                        break;
                    if ($foto->isValid() && $foto->getSize() <= 2 * 1024 * 1024) {
                        $fotoPaths[] = $foto->store('penerimaan/nota', 'public');
                    }
                }
            }

            $penerimaan = Penerimaan::create([
                'rencana_id' => $request->rencana_id,
                'tanggal_penerimaan' => $request->tanggal_penerimaan,
                'nomor_nota' => $rencana->no_nota,
                'status' => 'menunggu',
                'user_id' => session('user_id'),
                'foto_nota' => json_encode($fotoPaths),
            ]);

            // Simpan detail
            foreach ($request->detail as $i => $d) {
                $fotoBaikPath = null;
                $fotoRusakPath = null;
                $fotoTimbanganPath = null;

                if (isset($request->file('detail')[$i]['foto_baik'])) {
                    $fotoBaikPath = $request->file('detail')[$i]['foto_baik']->store('penerimaan/baik', 'public');
                }

                if (isset($request->file('detail')[$i]['foto_rusak'])) {
                    $fotoRusakPath = $request->file('detail')[$i]['foto_rusak']->store('penerimaan/rusak', 'public');
                }

                if (isset($request->file('detail')[$i]['foto_timbangan'])) {
                    $fotoTimbanganPath = $request->file('detail')[$i]['foto_timbangan']->store('penerimaan/timbangan', 'public');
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
                    'foto_timbangan' => $fotoTimbanganPath,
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
    // STRUK FORMAT (Alfamart Style)
    // ======================
    public function struk($id)
    {
        $penerimaan = Penerimaan::with([
            'details.bahan.satuan',
            'details.supplier',
            'user'
        ])->findOrFail($id);

        return view('penerimaan.struk', compact('penerimaan'));
    }

    // ======================
    // EXPORT LAPORAN PENERIMAAN (Word/HTML)
    // ======================
    public function exportLaporan($id)
    {
        $penerimaan = Penerimaan::with([
            'details.bahan.satuan',
            'details.supplier',
            'user',
            'rencana',
        ])->findOrFail($id);

        $html = '
        <html xmlns:o="urn:schemas-microsoft-com:office:office"
              xmlns:w="urn:schemas-microsoft-com:office:word"
              xmlns="http://www.w3.org/TR/REC-html40">
        <head>
            <meta charset="UTF-8">
            <title>Laporan Penerimaan</title>
            <style>
                @page { size: A4 landscape; margin: 2cm 1.5cm; }
                body { font-family: Calibri, Arial, sans-serif; font-size: 11pt; color: #000; }
                h1 { font-size: 16pt; text-align: center; margin-bottom: 2px; text-transform: uppercase; }
                h2 { font-size: 12pt; text-align: center; margin-top: 0; font-weight: normal; }
                .header-info { width: 100%; margin: 10px 0; }
                .header-info td { padding: 2px 10px; font-size: 10pt; }
                table.data { border-collapse: collapse; width: 100%; margin-top: 10px; font-size: 9pt; }
                table.data th { background: #1e3a5f; color: white; padding: 6px 4px; text-align: center; border: 1px solid #333; }
                table.data td { border: 1px solid #999; padding: 4px; }
                table.data tr:nth-child(even) { background: #f5f7fa; }
                .total-row td { font-weight: bold; background: #e8ecf1; }
                .signature { width: 100%; margin-top: 40px; }
                .signature td { text-align: center; padding: 0 20px; font-size: 10pt; }
                .signature .line { margin-top: 50px; border-top: 1px solid #000; width: 180px; display: inline-block; }
                .footer { text-align: center; margin-top: 20px; font-size: 8pt; color: #999; }
            </style>
        </head>
        <body>
            <h1>LAPORAN PENERIMAAN BARANG</h1>
            <h2>SPPG Argosari Sidanegara</h2>
            <table class="header-info">
                <tr><td><strong>No. Nota:</strong> ' . ($penerimaan->nomor_nota ?? '-') . '</td>
                    <td><strong>Tanggal:</strong> ' . \Carbon\Carbon::parse($penerimaan->tanggal_penerimaan)->format('d/m/Y H:i') . ' WIB</td></tr>
                <tr><td><strong>Status:</strong> ' . ucfirst($penerimaan->status) . '</td>
                    <td><strong>Supplier:</strong> ' . ($penerimaan->details->first()?->supplier?->nama_supplier ?? '-') . '</td></tr>
            </table>
            <table class="data">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Bahan</th>
                        <th>Satuan</th>
                        <th>Jumlah Datang</th>
                        <th>Jumlah Baik</th>
                        <th>Jumlah Rusak</th>
                        <th>Harga Satuan</th>
                        <th>Subtotal</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>';

        $total = 0;
        foreach ($penerimaan->details as $i => $d) {
            $subtotal = $d->harga_satuan * $d->jumlah_datang;
            $total += $subtotal;
            $html .= '<tr>
                <td style="text-align:center;">' . ($i + 1) . '</td>
                <td>' . $d->bahan->nama_bahan . '</td>
                <td style="text-align:center;">' . ($d->bahan->satuan->nama_satuan ?? '-') . '</td>
                <td style="text-align:right;">' . number_format($d->jumlah_datang, 2) . '</td>
                <td style="text-align:right;">' . number_format($d->jumlah_baik, 2) . '</td>
                <td style="text-align:right;">' . number_format($d->jumlah_rusak, 2) . '</td>
                <td style="text-align:right;">Rp ' . number_format($d->harga_satuan, 0, ',', '.') . '</td>
                <td style="text-align:right;">Rp ' . number_format($subtotal, 0, ',', '.') . '</td>
                <td>' . ($d->keterangan ?? '-') . '</td>
            </tr>';
        }

        $html .= '
                </tbody>
                <tfoot>
                    <tr class="total-row">
                        <td colspan="7" style="text-align:right;">TOTAL</td>
                        <td style="text-align:right;">Rp ' . number_format($total, 0, ',', '.') . '</td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>

            <p style="margin-top:8px; font-size:9pt;">
                <strong>Foto Nota:</strong> ' . count($penerimaan->foto_nota_array ?? []) . ' file |
                <strong>Penerima:</strong> ' . ($penerimaan->user->nama ?? '-') . ' |
                <strong>Dicek Oleh:</strong> ' . ($penerimaan->dicek_oleh ?? '-') . '
            </p>

            <table class="signature">
                <tr>
                    <td>Mengetahui,<br>Kepala SPPG</td>
                    <td>Mengetahui,<br>Logistik</td>
                    <td>Mengetahui,<br>Akuntansi</td>
                </tr>
                <tr>
                    <td><div class="line"></div></td>
                    <td><div class="line"></div></td>
                    <td><div class="line"></div></td>
                </tr>
                <tr>
                    <td style="padding-top:5px;">( ___________________ )</td>
                    <td style="padding-top:5px;">( ___________________ )</td>
                    <td style="padding-top:5px;">( ___________________ )</td>
                </tr>
            </table>

            <div class="footer">
                Dicetak: ' . now()->format('d/m/Y H:i') . ' WIB &mdash; SILOGIN - SPPG Argosari Sidanegara
            </div>
        </body>
        </html>';

        $filename = 'Laporan_Penerimaan_' . ($penerimaan->nomor_nota ?? 'nota') . '_' . now()->format('Ymd') . '.doc';
        return response($html, 200, [
            'Content-Type' => 'application/msword',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    // ======================
    // LIST DATA (NEXT STEP)
    // ======================
    public function index(Request $request)
    {
        $query = Penerimaan::with([
            'rencana',
            'details.bahan.satuan',
            'details.supplier'
        ]);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nomor_nota', 'like', "%{$search}%")
                  ->orWhere('status', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $penerimaan = $query->latest('penerimaan_id')->paginate(10);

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
        $this->isLogistik();

        $penerimaan = Penerimaan::findOrFail($id);

        if ($penerimaan->status !== 'menunggu') {
            return back()->with('error', '❌ Penerimaan ini sudah diperiksa');
        }

        $penerimaan->update([
            'status' => 'dicek',
            'dicek_oleh' => session('nama') ?? 'Logistik',
            'tanggal_dicek' => now(),
        ]);

        return back()->with('success', '✅ Penerimaan telah diperiksa. Klik "Selesai" untuk menyelesaikan.');
    }

    /**
     * Update stok otomatis
     */
    public function markAsCompleted($id)
    {
        $this->isLogistik();

        $penerimaan = Penerimaan::findOrFail($id);

        if ($penerimaan->status !== 'dicek') {
            return back()->with('error', '❌ Penerimaan harus diperiksa dulu sebelum diselesaikan');
        }

        DB::beginTransaction();
        try {
            $penerimaan->update(['status' => 'selesai']);

            // ✅ Notifikasi ke Pimpinan
            NotifikasiHelper::kirimKeRole(
                'pimpinan',
                '✅ Penerimaan Barang Selesai',
                'Penerimaan dari rencana ' . $penerimaan->nomor_nota . ' telah SELESAI dan tidak bisa diedit lagi.',
                'success'
            );

            // ✅ TAMBAHKAN INI: Cek stok menipis setelah penerimaan
            NotifikasiHelper::cekStokMenipis();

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

    public function edit($id)
    {
        $this->isLogistik();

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
        $this->isLogistik();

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
            'details.*.keterangan' => 'nullable|string|max:100',
            'details.*.master_bahan_id' => 'required_without:details.*.id|exists:master_bahan,master_bahan_id',
            'details.*.supplier_id' => 'required_without:details.*.id|exists:supplier,supplier_id',
            'details.*.foto_baik.*' => 'nullable|image|max:2048|mimes:jpg,jpeg,png',
            'details.*.foto_rusak.*' => 'nullable|image|max:2048|mimes:jpg,jpeg,png',
            'details.*.foto_timbangan.*' => 'nullable|image|max:2048|mimes:jpg,jpeg,png',
        ]);

        // Validasi Logika: Baik + Rusak = Datang
        foreach ($request->details as $i => $d) {
            $total = ($d['jumlah_baik'] ?? 0) + ($d['jumlah_rusak'] ?? 0);
            if (abs($total - $d['jumlah_datang']) > 0.01) {
                $validator->errors()->add("details.$i.jumlah_baik", "Baris " . ($i + 1) . ": Total baik + rusak harus sama dengan datang");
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
                $penerimaan->foto_nota = json_encode(array_slice($existingFotos, 0, 10));
                $penerimaan->save();
            }

            // 3. Update atau Tambah Detail
            foreach ($request->details as $i => $detailData) {
                $harga = is_string($detailData['harga_satuan'])
                    ? (int) str_replace(['.', ','], '', $detailData['harga_satuan'])
                    : (int) $detailData['harga_satuan'];

                // Jika ada ID, berarti UPDATE baris lama
                if (isset($detailData['id']) && $detailData['id']) {
                    $existingDetail = $penerimaan->details->firstWhere('penerimaan_detail_id', $detailData['id']);
                    if ($existingDetail) {
                        $updateData = [
                            'jumlah_datang' => $detailData['jumlah_datang'],
                            'jumlah_baik' => $detailData['jumlah_baik'],
                            'jumlah_rusak' => $detailData['jumlah_rusak'],
                            'harga_satuan' => $harga,
                            'keterangan' => $detailData['keterangan'] ?? null,
                        ];

                        // Handle foto upload untuk detail yang diedit
                        if (isset($request->file('details')[$i]['foto_baik'])) {
                            $updateData['foto_baik'] = $request->file('details')[$i]['foto_baik']->store('penerimaan/baik', 'public');
                        }
                        if (isset($request->file('details')[$i]['foto_rusak'])) {
                            $updateData['foto_rusak'] = $request->file('details')[$i]['foto_rusak']->store('penerimaan/rusak', 'public');
                        }
                        if (isset($request->file('details')[$i]['foto_timbangan'])) {
                            $updateData['foto_timbangan'] = $request->file('details')[$i]['foto_timbangan']->store('penerimaan/timbangan', 'public');
                        }

                        $existingDetail->update($updateData);
                    }
                }
                // Jika tidak ada ID, berarti TAMBAH baris baru
                else {
                    $newDetailData = [
                        'penerimaan_id' => $penerimaan->penerimaan_id,
                        'master_bahan_id' => $detailData['master_bahan_id'],
                        'supplier_id' => $detailData['supplier_id'],
                        'jumlah_rencana' => $detailData['jumlah_rencana'] ?? 0,
                        'jumlah_datang' => $detailData['jumlah_datang'],
                        'jumlah_baik' => $detailData['jumlah_baik'],
                        'jumlah_rusak' => $detailData['jumlah_rusak'],
                        'harga_satuan' => $harga,
                        'keterangan' => $detailData['keterangan'] ?? null,
                    ];

                    if (isset($request->file('details')[$i]['foto_baik'])) {
                        $newDetailData['foto_baik'] = $request->file('details')[$i]['foto_baik']->store('penerimaan/baik', 'public');
                    }
                    if (isset($request->file('details')[$i]['foto_rusak'])) {
                        $newDetailData['foto_rusak'] = $request->file('details')[$i]['foto_rusak']->store('penerimaan/rusak', 'public');
                    }
                    if (isset($request->file('details')[$i]['foto_timbangan'])) {
                        $newDetailData['foto_timbangan'] = $request->file('details')[$i]['foto_timbangan']->store('penerimaan/timbangan', 'public');
                    }

                    PenerimaanDetail::create($newDetailData);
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