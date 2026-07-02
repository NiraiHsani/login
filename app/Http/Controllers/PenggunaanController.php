<?php

namespace App\Http\Controllers;

use App\Models\Penggunaan;
use App\Models\PenggunaanDetail;
use App\Models\MasterBahan;
use Illuminate\Http\Request;
use App\Helpers\NotifikasiHelper;
use Illuminate\Support\Facades\DB;

class PenggunaanController extends Controller
{
    private function isLogistik()
    {
        if (session('role') !== 'logistik') {
            abort(403, 'Akses ditolak. Hanya admin Logistik yang dapat mengelola penggunaan.');
        }
    }

    public function index(Request $request)
    {
        $query = Penggunaan::with(['details.bahan', 'details.bahan.satuan']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('keterangan', 'like', "%{$search}%")
                  ->orWhere('jenis_penggunaan', 'like', "%{$search}%")
                  ->orWhereHas('details.bahan', function ($q2) use ($search) {
                      $q2->where('nama_bahan', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('jenis_penggunaan')) {
            $query->where('jenis_penggunaan', $request->jenis_penggunaan);
        }

        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal_penggunaan', '>=', $request->tanggal_dari);
        }

        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal_penggunaan', '<=', $request->tanggal_sampai);
        }

        $penggunaan = $query->latest('penggunaan_id')->paginate(10);

        return view('penggunaan.index', compact('penggunaan'));
    }

    public function create($from_id = null, $to_type = null)
    {
        $this->isLogistik();

        $bahan = MasterBahan::where('is_active', 1)
            ->with('satuan')
            ->get();

        $jenisList = [
            'racik' => '🥕 Racik (Sortir, Cuci, Potong)',
            'kitchen' => '🍳 Kitchen (Masak)',
            'pemorsian' => '🍱 Pemorsian (Bagi Porsi)',
            'operasional' => '🧹 Operasional (HK, Staff, Cuci)',
        ];

        $prefillDetails = [];
        $prefillJumlahPorsi = null;
        $defaultJenis = null;
        $tanggalDefault = date('Y-m-d');

        if ($from_id) {
            $parent = Penggunaan::with(['details.bahan', 'details.bahan.satuan'])
                ->findOrFail($from_id);

            // ✅ PRIORITASKAN $to_type DARI URL, fallback ke getNextStage
            if ($to_type && isset($jenisList[$to_type])) {
                $defaultJenis = $to_type;
            } else {
                $defaultJenis = $this->getNextStage($parent->jenis_penggunaan);
            }

            // ✅ CEK: Apakah tahap ini SUDAH PERNAH DIBUAT dari parent ini?
            if ($defaultJenis) {
                $alreadyExists = Penggunaan::whereHas('details', function ($query) use ($parent) {
                    $query->whereIn('parent_detail_id', function ($q) use ($parent) {
                        $q->select('penggunaan_detail_id')
                            ->from('penggunaan_detail')
                            ->where('penggunaan_id', $parent->penggunaan_id);
                    });
                })
                    ->where('jenis_penggunaan', $defaultJenis)
                    ->exists();

                if ($alreadyExists) {
                    // Redirect ke show dengan pesan
                    return redirect()->route('penggunaan.show', $parent->penggunaan_id)
                        ->with('error', "❌ Tahap '{$jenisList[$defaultJenis]}' sudah dibuat untuk tanggal ini!");
                }
            }

            $prefillJumlahPorsi = $parent->jumlah_porsi;

            foreach ($parent->details as $detail) {
                // hitung netto dari tahap sebelumnya
                $nettoDariTahapSebelumnya = $detail->jumlah_digunakan - ($detail->jumlah_retur ?? 0);

                // FILTER: JANGAN BAWA BAHAN YANG NETTONYA 0
                if ($nettoDariTahapSebelumnya <= 0) {
                    continue; // Skip bahan ini, jangan dibawa ke tahap selanjutnya
                }

                $prefillDetails[] = [
                    'master_bahan_id' => $detail->master_bahan_id,
                    'nama_bahan' => $detail->bahan->nama_bahan,
                    'parent_detail_id' => $detail->penggunaan_detail_id,
                    'jumlah_digunakan' => $nettoDariTahapSebelumnya,
                    'jumlah_retur' => 0,
                    'satuan' => $detail->bahan->satuan->nama_satuan ?? 'pcs',
                    'keterangan' => null,
                    'is_from_parent' => true,
                    'stok_tersedia' => $nettoDariTahapSebelumnya,
                ];
            }
        }

        $bahanJson = $bahan->map(function ($b) {
            return [
                'master_bahan_id' => $b->master_bahan_id,
                'nama_bahan' => $b->nama_bahan,
                'stok_tersedia' => $b->stok_tersedia ?? 0,
                'satuan' => $b->satuan->nama_satuan ?? 'pcs',
            ];
        });

        return view('penggunaan.create', compact(
            'bahan',
            'bahanJson',
            'jenisList',
            'prefillDetails',
            'prefillJumlahPorsi',
            'defaultJenis',
            'tanggalDefault'
        ));
    }

    public function createClone($from_id, $to_type)
    {
        // ✅ PENTING: Kirim $to_type ke method create
        return $this->create($from_id, $to_type);
    }

    public function store(Request $request)
    {
        $this->isLogistik();

        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'tanggal_penggunaan' => 'required|date',
            'jenis_penggunaan' => 'required|in:racik,kitchen,pemorsian,operasional',
            'jumlah_porsi' => 'nullable|integer|min:1',
            'detail' => 'required|array|min:1',
            'detail.*.master_bahan_id' => 'required|exists:master_bahan,master_bahan_id',
            'detail.*.parent_detail_id' => 'nullable|exists:penggunaan_detail,penggunaan_detail_id',
            'detail.*.jumlah_digunakan' => 'required|numeric|min:0.01',
            'detail.*.jumlah_retur' => 'nullable|numeric|min:0',
            'detail.*.keterangan' => 'nullable|string|max:100',
        ]);

        // VALIDASI STOK SERVER-SIDE
        if (!$validator->fails()) {
            foreach ($request->detail as $index => $detail) {
                // Skip validasi untuk row dari parent (sudah read-only)
                if (isset($detail['parent_detail_id']) && $detail['parent_detail_id']) {
                    // ✅ VALIDASI: Jumlah tidak boleh lebih dari netto tahap sebelumnya
                    $parentDetail = PenggunaanDetail::find($detail['parent_detail_id']);
                    if ($parentDetail) {
                        $nettoSebelumnya = $parentDetail->jumlah_digunakan - ($parentDetail->jumlah_retur ?? 0);
                        if ($detail['jumlah_digunakan'] > $nettoSebelumnya) {
                            $validator->errors()->add(
                                "detail.$index.jumlah_digunakan",
                                "Bahan '{$parentDetail->bahan->nama_bahan}': Jumlah digunakan tidak boleh melebihi netto tahap sebelumnya ({$nettoSebelumnya})"
                            );
                        }
                        // ✅ VALIDASI RETUR inherited
                        $retur = $detail['jumlah_retur'] ?? 0;
                        $jumlahDigunakan = $detail['jumlah_digunakan'] ?? 0;
                        if ($retur > 0 && $jumlahDigunakan <= 0) {
                            $validator->errors()->add(
                                "detail.$index.jumlah_retur",
                                "Baris " . ($index + 1) . ": Bahan '{$parentDetail->bahan->nama_bahan}' - Retur tidak boleh diisi jika jumlah digunakan 0"
                            );
                        } elseif ($retur > $jumlahDigunakan) {
                            $validator->errors()->add(
                                "detail.$index.jumlah_retur",
                                "Baris " . ($index + 1) . ": Bahan '{$parentDetail->bahan->nama_bahan}' - Retur ({$retur}) tidak boleh melebihi jumlah digunakan ({$jumlahDigunakan})"
                            );
                        } elseif ($retur > $nettoSebelumnya) {
                            $validator->errors()->add(
                                "detail.$index.jumlah_retur",
                                "Baris " . ($index + 1) . ": Bahan '{$parentDetail->bahan->nama_bahan}' - Retur ({$retur}) melebihi netto tahap sebelumnya ({$nettoSebelumnya})"
                            );
                        }
                    }
                    continue;
                }

                // Validasi untuk bahan manual (dari stok master)
                $bahan = MasterBahan::find($detail['master_bahan_id']);
                if (!$bahan) {
                    continue;
                }

                $stokTersedia = $bahan->stok_tersedia ?? 0;
                $jumlahDigunakan = $detail['jumlah_digunakan'];

                if ($jumlahDigunakan > $stokTersedia) {
                    $validator->errors()->add(
                        "detail.$index.jumlah_digunakan",
                        "Bahan '{$bahan->nama_bahan}': Jumlah digunakan ({$jumlahDigunakan}) melebihi stok ({$stokTersedia})"
                    );
                }

                // ✅ VALIDASI RETUR
                $retur = $detail['jumlah_retur'] ?? 0;
                $jumlahDigunakan = $detail['jumlah_digunakan'] ?? 0;
                if ($retur > 0 && $jumlahDigunakan <= 0) {
                    $validator->errors()->add(
                        "detail.$index.jumlah_retur",
                        "Baris " . ($index + 1) . ": Bahan '{$bahan->nama_bahan}' - Retur tidak boleh diisi jika jumlah digunakan 0"
                    );
                } elseif ($retur > $jumlahDigunakan) {
                    $validator->errors()->add(
                        "detail.$index.jumlah_retur",
                        "Baris " . ($index + 1) . ": Bahan '{$bahan->nama_bahan}' - Retur ({$retur}) tidak boleh melebihi jumlah digunakan ({$jumlahDigunakan})"
                    );
                } elseif ($retur > $stokTersedia) {
                    $validator->errors()->add(
                        "detail.$index.jumlah_retur",
                        "Baris " . ($index + 1) . ": Bahan '{$bahan->nama_bahan}' - Retur ({$retur}) melebihi stok tersedia ({$stokTersedia})"
                    );
                }
            }
        }

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();
        try {
            $penggunaan = Penggunaan::create([
                'tanggal_penggunaan' => $request->tanggal_penggunaan,
                'jenis_penggunaan' => $request->jenis_penggunaan,
                'jumlah_porsi' => $request->jumlah_porsi,
                'user_id' => session('user_id'),
                'status' => 'proses', // ✅ DEFAULT STATUS
            ]);

            foreach ($request->detail as $d) {
                $isInherited = isset($d['parent_detail_id']) && $d['parent_detail_id'];

                PenggunaanDetail::create([
                    'penggunaan_id' => $penggunaan->penggunaan_id,
                    'master_bahan_id' => $d['master_bahan_id'],
                    'parent_detail_id' => $d['parent_detail_id'] ?? null,
                    'jumlah_digunakan' => $d['jumlah_digunakan'],
                    'jumlah_retur' => $d['jumlah_retur'] ?? 0,
                    'is_inherited' => $isInherited ? 1 : 0, // ✅ SET FLAG
                    'keterangan' => $d['keterangan'] ?? null,
                ]);
            }

            DB::commit();
            return redirect()->route('penggunaan.index')
                ->with('success', '✅ Penggunaan berhasil disimpan!');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->withInput()->with('error', '❌ Gagal menyimpan: ' . $e->getMessage());
        }
    }

    public function markComplete($id)
    {
        $this->isLogistik();

        $penggunaan = Penggunaan::findOrFail($id);

        $penggunaan->update([
            'status' => 'selesai',
            'completed_at' => now(),
        ]);

        // ✅ Notifikasi ke semua user
        NotifikasiHelper::kirimKeSemua(
            '📋 Penggunaan Hari Ini Selesai',
            'Penggunaan bahan untuk tanggal ' . date('d/m/Y', strtotime($penggunaan->tanggal_penggunaan)) . ' telah SELESAI dan tidak bisa diedit lagi.',
            'success'
        );

        // ✅ TAMBAHKAN INI: Cek stok menipis setelah penggunaan
        NotifikasiHelper::cekStokMenipis();

        return redirect()->route('penggunaan.show', $id)
            ->with('success', '✅ Proses ditandai sebagai SELESAI pada ' . now()->format('d/m/Y H:i'));
    }

    public function show($id)
    {
        $penggunaan = Penggunaan::with(['details.bahan', 'details.bahan.satuan'])
            ->findOrFail($id);

        // ✅ CEK SEMUA PENGGUNAAN YANG BERASAL DARI BAHAN YANG SAMA DI HARI YANG SAMA
        $existingSameDay = Penggunaan::whereDate('tanggal_penggunaan', $penggunaan->tanggal_penggunaan)
            ->whereHas('details', function ($query) use ($penggunaan) {
                $query->whereIn('master_bahan_id', function ($q) use ($penggunaan) {
                    $q->select('master_bahan_id')
                        ->from('penggunaan_detail')
                        ->where('penggunaan_id', $penggunaan->penggunaan_id);
                });
            })
            ->get();

        $existingJenis = $existingSameDay->pluck('jenis_penggunaan')->unique()->toArray();

        // Tentukan tahap selanjutnya yang tersedia
        $availableNextStages = [];
        $stageOrder = ['racik' => 1, 'kitchen' => 2, 'pemorsian' => 3, 'operasional' => 4];
        $currentStageIndex = $stageOrder[$penggunaan->jenis_penggunaan] ?? 0;

        $stageConfigs = [
            'kitchen' => ['icon' => '🍳', 'label' => 'Kitchen', 'desc' => 'Lanjut ke tahap masak'],
            'pemorsian' => ['icon' => '🍱', 'label' => 'Pemorsian', 'desc' => 'Lanjut ke tahap bagi porsi'],
            'operasional' => ['icon' => '🧹', 'label' => 'Operasional', 'desc' => 'Lanjut ke tahap operasional'],
        ];

        foreach ($stageOrder as $key => $index) {
            if ($index > $currentStageIndex && !in_array($key, $existingJenis)) {
                $availableNextStages[] = [
                    'key' => $key,
                    'icon' => $stageConfigs[$key]['icon'] ?? '🔄',
                    'label' => $stageConfigs[$key]['label'] ?? ucfirst($key),
                    'desc' => $stageConfigs[$key]['desc'] ?? '',
                ];
            }
        }

        // ✅ PENTING: Kirim $existingJenis ke view
        return view('penggunaan.show', compact('penggunaan', 'availableNextStages', 'existingJenis'));
    }
    private function getNextStage($currentStage)
    {
        $flow = [
            'racik' => 'kitchen',
            'kitchen' => 'pemorsian',
            'pemorsian' => 'operasional',
            'operasional' => null,
        ];
        return $flow[$currentStage] ?? null;
    }

    public function edit($id)
    {
        $this->isLogistik();

        $penggunaan = Penggunaan::with(['details.bahan.satuan'])
            ->findOrFail($id);

        if ($penggunaan->status === 'selesai') {
            return back()->with('error', '❌ Tidak bisa edit data yang sudah selesai');
        }

        $bahan = MasterBahan::where('is_active', 1)->with('satuan')->get();

        // ✅ PREPARE JSON DATA
        $bahanJson = $bahan->map(function ($b) {
            return [
                'master_bahan_id' => $b->master_bahan_id,
                'nama_bahan' => $b->nama_bahan,
                'stok_tersedia' => $b->stok_tersedia ?? 0,
                'satuan' => $b->satuan->nama_satuan ?? 'pcs',
            ];
        });

        $jenisList = [
            'racik' => '🥕 Racik (Sortir, Cuci, Potong)',
            'kitchen' => '🍳 Kitchen (Masak)',
            'pemorsian' => '🍱 Pemorsian (Bagi Porsi)',
            'operasional' => '🧹 Operasional (HK, Staff, Cuci)',
        ];

        // ✅ PREPARE EXISTING DETAILS
        $existingDetails = [];
        foreach ($penggunaan->details as $detail) {
            $isFromParent = !empty($detail->parent_detail_id);

            // Hitung stok tersedia
            if ($isFromParent) {
                // Stok = netto dari parent detail
                $parentDetail = PenggunaanDetail::find($detail->parent_detail_id);
                $stokTersedia = $parentDetail
                    ? ($parentDetail->jumlah_digunakan - ($parentDetail->jumlah_retur ?? 0))
                    : 0;
            } else {
                // ✅ UNTUK BAHAN MANUAL: Cek apakah ada parent penggunaan
                $parentPenggunaan = Penggunaan::whereHas('details', function ($query) use ($detail, $penggunaan) {
                    $query->where('master_bahan_id', $detail->master_bahan_id)
                        ->where('penggunaan_id', '<', $penggunaan->penggunaan_id)
                        ->whereDate('tanggal_penggunaan', '<=', $penggunaan->tanggal_penggunaan);
                })->latest('penggunaan_id')->first();

                if ($parentPenggunaan) {
                    // Ada parent, ambil netto dari parent
                    $parentDetail = $parentPenggunaan->details()
                        ->where('master_bahan_id', $detail->master_bahan_id)
                        ->first();
                    $stokTersedia = $parentDetail
                        ? ($parentDetail->jumlah_digunakan - ($parentDetail->jumlah_retur ?? 0))
                        : ($detail->bahan->stok_tersedia ?? 0);
                } else {
                    // Tidak ada parent, pakai stok master
                    $stokTersedia = $detail->bahan->stok_tersedia ?? 0;
                }
            }

            $existingDetails[] = [
                'detail_id' => $detail->penggunaan_detail_id,
                'master_bahan_id' => $detail->master_bahan_id,
                'nama_bahan' => $detail->bahan->nama_bahan,
                'parent_detail_id' => $detail->parent_detail_id,
                'jumlah_digunakan' => $detail->jumlah_digunakan,
                'jumlah_retur' => $detail->jumlah_retur ?? 0,
                'satuan' => $detail->bahan->satuan->nama_satuan ?? 'pcs',
                'keterangan' => $detail->keterangan,
                'is_from_parent' => $isFromParent,
                'stok_tersedia' => $stokTersedia,
            ];
        }

        return view('penggunaan.edit', compact(
            'penggunaan',
            'bahan',
            'bahanJson',
            'jenisList',
            'existingDetails'
        ));
    }

    public function update(Request $request, $id)
    {
        $this->isLogistik();

        $penggunaan = Penggunaan::findOrFail($id);

        if ($penggunaan->status === 'selesai') {
            return back()->with('error', '❌ Tidak bisa update data yang sudah selesai');
        }

        // ✅ VALIDASI
        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'tanggal_penggunaan' => 'required|date',
            'jenis_penggunaan' => 'required|in:racik,kitchen,pemorsian,operasional',
            'jumlah_porsi' => 'nullable|integer|min:1',
            'detail' => 'required|array|min:1',
            'detail.*.master_bahan_id' => 'required|exists:master_bahan,master_bahan_id',
            'detail.*.jumlah_digunakan' => 'required|numeric|min:0.01',
            'detail.*.jumlah_retur' => 'nullable|numeric|min:0',
            'detail.*.keterangan' => 'nullable|string|max:100',
        ]);

        // ✅ VALIDASI STOK SERVER-SIDE
        if (!$validator->fails()) {
            foreach ($request->detail as $index => $detail) {
                // ✅ SKIP VALIDASI STOK UNTUK ITEM INHERITED (dari tahap sebelumnya)
                if (isset($detail['parent_detail_id']) && $detail['parent_detail_id']) {
                    // Hanya validasi: jumlah tidak boleh lebih dari netto parent
                    $parentDetail = PenggunaanDetail::find($detail['parent_detail_id']);
                    if ($parentDetail) {
                        $nettoSebelumnya = $parentDetail->jumlah_digunakan - ($parentDetail->jumlah_retur ?? 0);
                        if ($detail['jumlah_digunakan'] > $nettoSebelumnya) {
                            $validator->errors()->add(
                                "detail.$index.jumlah_digunakan",
                                "Baris " . ($index + 1) . ": Bahan '{$parentDetail->bahan->nama_bahan}' - Jumlah tidak boleh melebihi netto tahap sebelumnya ({$nettoSebelumnya})"
                            );
                        }
                        // ✅ VALIDASI RETUR inherited
                        $retur = $detail['jumlah_retur'] ?? 0;
                        $jumlahDigunakan = $detail['jumlah_digunakan'] ?? 0;
                        if ($retur > 0 && $jumlahDigunakan <= 0) {
                            $validator->errors()->add(
                                "detail.$index.jumlah_retur",
                                "Baris " . ($index + 1) . ": Bahan '{$parentDetail->bahan->nama_bahan}' - Retur tidak boleh diisi jika jumlah digunakan 0"
                            );
                        } elseif ($retur > $jumlahDigunakan) {
                            $validator->errors()->add(
                                "detail.$index.jumlah_retur",
                                "Baris " . ($index + 1) . ": Bahan '{$parentDetail->bahan->nama_bahan}' - Retur ({$retur}) tidak boleh melebihi jumlah digunakan ({$jumlahDigunakan})"
                            );
                        } elseif ($retur > $nettoSebelumnya) {
                            $validator->errors()->add(
                                "detail.$index.jumlah_retur",
                                "Baris " . ($index + 1) . ": Bahan '{$parentDetail->bahan->nama_bahan}' - Retur ({$retur}) melebihi netto tahap sebelumnya ({$nettoSebelumnya})"
                            );
                        }
                    }
                    continue; // ✅ SKIP validasi stok master
                }

                // ✅ VALIDASI STOK MASTER HANYA UNTUK BAHAN BARU (is_inherited=0)
                $bahan = MasterBahan::find($detail['master_bahan_id']);
                if ($bahan) {
                    if ($detail['jumlah_digunakan'] > ($bahan->stok_tersedia ?? 0)) {
                        $validator->errors()->add(
                            "detail.$index.jumlah_digunakan",
                            "Baris " . ($index + 1) . ": Bahan '{$bahan->nama_bahan}' - Jumlah digunakan ({$detail['jumlah_digunakan']}) melebihi stok ({$bahan->stok_tersedia})"
                        );
                    }
                    // ✅ VALIDASI RETUR: retur tidak boleh > stok
                    $retur = $detail['jumlah_retur'] ?? 0;
                    $jumlahDigunakan = $detail['jumlah_digunakan'] ?? 0;
                    if ($retur > 0 && $jumlahDigunakan <= 0) {
                        $validator->errors()->add(
                            "detail.$index.jumlah_retur",
                            "Baris " . ($index + 1) . ": Bahan '{$bahan->nama_bahan}' - Retur tidak boleh diisi jika jumlah digunakan 0"
                        );
                    } elseif ($retur > $jumlahDigunakan) {
                        $validator->errors()->add(
                            "detail.$index.jumlah_retur",
                            "Baris " . ($index + 1) . ": Bahan '{$bahan->nama_bahan}' - Retur ({$retur}) tidak boleh melebihi jumlah digunakan ({$jumlahDigunakan})"
                        );
                    } elseif ($retur > ($bahan->stok_tersedia ?? 0)) {
                        $validator->errors()->add(
                            "detail.$index.jumlah_retur",
                            "Baris " . ($index + 1) . ": Bahan '{$bahan->nama_bahan}' - Retur ({$retur}) melebihi stok tersedia ({$bahan->stok_tersedia})"
                        );
                    }
                }
            }
        }

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();
        try {
            // Update header
            $penggunaan->update([
                'tanggal_penggunaan' => $request->tanggal_penggunaan,
                'jenis_penggunaan' => $request->jenis_penggunaan,
                'jumlah_porsi' => $request->jumlah_porsi,
            ]);

            // ✅ HAPUS DETAIL LAMA
            $penggunaan->details()->delete();

            // ✅ SIMPAN DETAIL BARU DENGAN is_inherited YANG BENAR
            foreach ($request->detail as $d) {
                $isInherited = isset($d['parent_detail_id']) && !empty($d['parent_detail_id']);

                PenggunaanDetail::create([
                    'penggunaan_id' => $penggunaan->penggunaan_id,
                    'master_bahan_id' => $d['master_bahan_id'],
                    'parent_detail_id' => $isInherited ? $d['parent_detail_id'] : null,
                    'jumlah_digunakan' => $d['jumlah_digunakan'],
                    'jumlah_retur' => $d['jumlah_retur'] ?? 0,
                    'is_inherited' => $isInherited ? 1 : 0, // ✅ PENTING!
                    'keterangan' => $d['keterangan'] ?? null,
                ]);
            }

            DB::commit();
            return redirect()->route('penggunaan.show', $id)
                ->with('success', '✅ Penggunaan berhasil diupdate!');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->withInput()->with('error', '❌ Gagal update: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $this->isLogistik();

        $penggunaan = Penggunaan::findOrFail($id);

        if ($penggunaan->status === 'selesai') {
            return back()->with('error', '❌ Tidak bisa hapus data yang sudah selesai');
        }

        DB::beginTransaction();
        try {
            // Hapus semua detail
            foreach ($penggunaan->details as $detail) {
                $detail->delete();
            }

            // Hapus penggunaan
            $penggunaan->delete();

            DB::commit();
            return redirect()->route('penggunaan.index')
                ->with('success', '✅ Penggunaan berhasil dihapus!');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', '❌ Gagal hapus: ' . $e->getMessage());
        }
    }
}