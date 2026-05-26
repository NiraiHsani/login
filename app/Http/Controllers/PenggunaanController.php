<?php
namespace App\Http\Controllers;

use App\Models\Penggunaan;
use App\Models\PenggunaanDetail;
use App\Models\MasterBahan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenggunaanController extends Controller
{
    // PenggunaanController methode@index()
    public function index(Request $request)
    {
        $query = Penggunaan::with(['details.bahan.satuan']);

        // Filter tanggal
        if ($request->filled('tanggal_dari')) {
            $query->where('tanggal_penggunaan', '>=', $request->tanggal_dari);
        }

        if ($request->filled('tanggal_sampai')) {
            $query->where('tanggal_penggunaan', '<=', $request->tanggal_sampai);
        }

        // Filter jenis
        if ($request->filled('jenis_penggunaan')) {
            $query->where('jenis_penggunaan', $request->jenis_penggunaan);
        }

        $penggunaan = $query->latest('penggunaan_id')->paginate(10);

        return view('penggunaan.index', compact('penggunaan'));
    }
    // Form Create
    public function create($penerimaan_id = null, $to_type = null)
    {
        $bahan = \App\Models\MasterBahan::where('is_active', 1)
            ->with('satuan')
            ->get();

        $bahanJson = $bahan->map(function ($b) {
            return [
                'id' => $b->master_bahan_id,
                'nama' => $b->nama_bahan,
                'satuan' => $b->satuan->nama_satuan ?? 'pcs',
                'stok' => $b->stok_tersedia ?? 0,
            ];
        });

        $jenisList = [
            'racik' => '🥕 Racik (Sortir, Cuci, Potong)',
            'kitchen' => '🍳 Kitchen (Masak)',
            'pemorsian' => '🍱 Pemorsian (Bagi Porsi)',
            'operasional' => '🧹 Operasional (HK, Staff, Cuci)',
        ];

        $tanggalDefault = $penerimaan_id
            ? \App\Models\Penerimaan::find($penerimaan_id)?->tanggal_penerimaan
            : date('Y-m-d');

        // Set default jenis_penggunaan jika ada to_type
        $defaultJenis = $to_type ?? 'racik';

        // ✅ $prefillDetails TIDAK dari parameter, hanya dari view call
        return view('penggunaan.create', compact(
            'bahan',
            'jenisList',
            'tanggalDefault',
            'penerimaan_id',
            'bahanJson',
            'defaultJenis'
            // ❌ JANGAN include $prefillDetails di sini
        ));
    }


    // Store
    public function store(Request $request)
    {

        // LOGGING UNTUK DEBUG
        \Log::info('=== PENGGUNAAN STORE START ===');
        \Log::info('Input:', $request->all());

        try {
            $validated = $request->validate([
                'tanggal_penggunaan' => 'required|date',
                'jenis_penggunaan' => 'required|in:racik,kitchen,pemorsian,operasional',
                //  SEMENTARA: HAPUS validasi jumlah_porsi dulu
                // 'jumlah_porsi' => 'nullable|integer|min:1', 
                'jumlah_porsi' => 'nullable|integer', // Lebih longgar dulu
                'detail' => 'required|array|min:1',
                'detail.*.master_bahan_id' => 'required|exists:master_bahan,master_bahan_id',
                'detail.*.jumlah_digunakan' => 'required|numeric|min:0.01',
                'detail.*.jumlah_retur' => 'nullable|numeric|min:0',
                'detail.*.keterangan' => 'nullable|string|max:99', // Tambah ini
            ]);

            \Log::info('Validasi sukses');

            // validasi stok berdasarkan tahap
            // Di dalam method store(), bagian validasi stok:

            foreach ($validated['detail'] as $d) {
                $bahan = MasterBahan::find($d['master_bahan_id']);

                // ✅ Validasi stok berdasarkan jenis_penggunaan
                $stokTersedia = $bahan->stok_tersedia ?? 0;

                if ($d['jumlah_digunakan'] > $stokTersedia) {
                    return back()->withInput()->with(
                        'error',
                        "❌ Stok {$bahan->nama_bahan} tidak cukup!<br>
            Tersedia: <strong>{$stokTersedia} {$bahan->satuan->nama_satuan}</strong><br>
            Dipakai: <strong>{$d['jumlah_digunakan']} {$bahan->satuan->nama_satuan}</strong>"
                    );
                }
            }

            DB::beginTransaction();

            // Simpan header
            $penggunaan = Penggunaan::create([
                'tanggal_penggunaan' => $validated['tanggal_penggunaan'],
                'jenis_penggunaan' => $validated['jenis_penggunaan'],
                'jumlah_porsi' => $validated['jumlah_porsi'] ?? null,
                'dicatat_oleh' => session('user_name') ?? 'Logistik',
            ]);

            \Log::info('Header disimpan, ID: ' . $penggunaan->penggunaan_id);

            // Simpan detail
            foreach ($validated['detail'] as $d) {
                PenggunaanDetail::create([
                    'penggunaan_id' => $penggunaan->penggunaan_id,
                    'master_bahan_id' => $d['master_bahan_id'],
                    'jumlah_digunakan' => $d['jumlah_digunakan'],
                    'jumlah_retur' => $d['jumlah_retur'] ?? 0,
                    'parent_detail_id' => $d['parent_detail_id'] ?? null,
                    'is_inherited' => isset($d['parent_detail_id']) ? 1 : 0,
                    'keterangan' => $d['keterangan'] ?? null,
                ]);
            }

            \Log::info('Detail disimpan');

            DB::commit();
            \Log::info('=== PENGGUNAAN STORE SUCCESS ===');

            return redirect()->route('penggunaan.index')
                ->with('success', '✅ Penggunaan berhasil disimpan!');

        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Validasi gagal: ' . json_encode($e->errors()));
            // RETAIN DATA: Laravel otomatis retain input dengan withInput()
            return back()->withInput()->withErrors($e->errors());

        } catch (\Exception $e) {
            DB::rollback();
            \Log::error('=== PENGGUNAAN STORE ERROR ===');
            \Log::error('Message: ' . $e->getMessage());
            \Log::error('File: ' . $e->getFile() . ':' . $e->getLine());
            \Log::error('Trace: ' . $e->getTraceAsString());

            return back()->withInput()->with('error', 'Gagal: ' . $e->getMessage());
        }
    }


    // Show
    public function show($id)
    {
        $penggunaan = Penggunaan::with(['details.bahan.satuan'])->findOrFail($id);

        // ✅ TENTUKAN OPSI JALUR SELANJUTNYA (Flexible)
        $availableNextStages = [];

        if ($penggunaan->jenis_penggunaan === 'racik') {
            // Setelah Racik, bisa ke Kitchen ATAU langsung Pemorsian
            $availableNextStages = [
                ['key' => 'kitchen', 'label' => 'Lanjut ke Kitchen', 'icon' => '🍳', 'desc' => 'Untuk bahan yang perlu dimasak'],
                ['key' => 'pemorsian', 'label' => 'Langsung ke Pemorsian', 'icon' => '🍱', 'desc' => 'Untuk bahan siap santap (salad, buah, dll)'],
            ];
        } elseif ($penggunaan->jenis_penggunaan === 'kitchen') {
            // Setelah Kitchen, biasanya ke Pemorsian
            $availableNextStages = [
                ['key' => 'pemorsian', 'label' => 'Lanjut ke Pemorsian', 'icon' => '🍱', 'desc' => 'Bagi ke porsi/wadah makan'],
            ];
        }
        // Tambahkan logic untuk stage lainnya jika perlu

        return view('penggunaan.show', compact('penggunaan', 'availableNextStages'));
    }

    /**
     * Create form dengan pre-fill READ-ONLY dari usage sebelumnya
     * URL: /penggunaan/clone/{from_id}/{to_type}
     */
    public function createClone($from_id, $to_type, $penerimaan_id = null)
    {
        // 1. Validasi to_type
        $validTypes = ['racik', 'kitchen', 'pemorsian', 'operasional'];
        if (!in_array($to_type, $validTypes)) {
            return redirect()->route('penggunaan.index')
                ->with('error', '❌ Jalur tujuan tidak valid');
        }

        // 2. Ambil usage sumber
        $source = Penggunaan::with('details.bahan.satuan')->findOrFail($from_id);

        // 3. Pre-fill details (SEMUA READ-ONLY kecuali retur & keterangan)
        $prefillDetails = $source->details->map(fn($d) => [
            'master_bahan_id' => $d->master_bahan_id,
            'nama_bahan' => $d->bahan->nama_bahan,
            'stok_tersedia' => $d->jumlah_digunakan - ($d->jumlah_retur ?? 0),
            'satuan' => $d->bahan->satuan->nama_satuan ?? 'pcs',
            'jumlah_digunakan' => $d->jumlah_digunakan, // ✅ READ-ONLY
            'jumlah_retur' => $d->jumlah_retur ?? 0,    // ✅ Editable
            'keterangan' => $d->keterangan,              // ✅ Editable
            'parent_detail_id' => $d->penggunaan_detail_id, // ✅ Untuk tracking
            'is_readonly' => true, // ✅ Flag untuk view
        ])->values();

        // 4. Prepare data lain
        $bahan = \App\Models\MasterBahan::where('is_active', 1)->with('satuan')->get();

        $bahanJson = $bahan->map(fn($b) => [
            'id' => $b->master_bahan_id,
            'nama' => $b->nama_bahan,
            'satuan' => $b->satuan->nama_satuan ?? 'pcs',
            'stok' => $b->stok_tersedia ?? 0,
        ]);

        $jenisList = [
            'racik' => '🥕 Racik (Sortir, Cuci, Potong)',
            'kitchen' => '🍳 Kitchen (Masak)',
            'pemorsian' => '🍱 Pemorsian (Bagi Porsi)',
            'operasional' => '🧹 Operasional (HK, Staff, Cuci)',
        ];

        $tanggalDefault = $penerimaan_id
            ? \App\Models\Penerimaan::find($penerimaan_id)?->tanggal_penerimaan
            : date('Y-m-d');

        // 5. Return view
        return view('penggunaan.create', compact(
            'bahan',
            'jenisList',
            'tanggalDefault',
            'penerimaan_id',
            'bahanJson',
            'to_type',
            'prefillDetails',
            'source',
        ));
    }
}