<?php
namespace App\Http\Controllers;

use App\Models\MasterBahan;
use App\Models\PenerimaanDetail;
use App\Models\PenggunaanDetail;
use App\Models\RencanaDetail;
use App\Models\User;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class LaporanJejakController extends Controller
{
    private $userCache = [];

    private function getUserNama($userId)
    {
        if (!$userId) return null;
        if (!isset($this->userCache[$userId])) {
            $this->userCache[$userId] = User::find($userId)?->nama;
        }
        return $this->userCache[$userId];
    }

    /**
     * Halaman utama - List semua bahan dengan search & pagination
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $query = MasterBahan::where('is_active', 1)
            ->with('satuan');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_bahan', 'like', "%{$search}%")
                  ->orWhere('kategori', 'like', "%{$search}%")
                  ->orWhere('jenis', 'like', "%{$search}%")
                  ->orWhere('lokasi_simpan', 'like', "%{$search}%");
            });
        }

        $bahan = $query->orderBy('nama_bahan')
            ->paginate(15)
            ->through(function ($b) {
                return [
                    'id' => $b->master_bahan_id,
                    'nama' => $b->nama_bahan,
                    'kategori' => $b->kategori,
                    'jenis' => $b->jenis,
                    'lokasi_simpan' => $b->lokasi_simpan,
                    'satuan' => $b->satuan->nama_satuan ?? 'pcs',
                    'stok' => $b->stok_tersedia,
                ];
            });

        return view('laporan-jejak.index', compact('bahan', 'search'));
    }

    /**
     * Detail jejak per bahan
     */
    public function detail($bahanId, Request $request)
    {
        $bahan = MasterBahan::with('satuan')->findOrFail($bahanId);

        // Get filter dates
        $tanggalDari = $request->input('tanggal_dari');
        $tanggalSampai = $request->input('tanggal_sampai');

        // Ambil semua pergerakan
        $movements = $this->getMovementTimeline($bahanId, $tanggalDari, $tanggalSampai);

        // Hitung ringkasan
        $summary = $this->generateSummary($movements, $bahan);

        // Deteksi anomali
        $anomalies = $this->detectAnomalies($movements, $bahan);

        return view('laporan-jejak.detail', compact(
            'bahan',
            'movements',
            'summary',
            'anomalies',
            'tanggalDari',
            'tanggalSampai'
        ));
    }

    /**
     * Get timeline pergerakan bahan dengan filter tanggal
     */
    private function getMovementTimeline($bahanId, $tanggalDari = null, $tanggalSampai = null)
    {
        $movements = collect();

        // 1. Rencana
        $rencanaQuery = RencanaDetail::where('master_bahan_id', $bahanId)->with('rencana', 'satuan', 'supplier');
        if ($tanggalDari) {
            $rencanaQuery->whereHas('rencana', function ($q) use ($tanggalDari) {
                $q->where('tanggal_mulai', '>=', $tanggalDari);
            });
        }
        if ($tanggalSampai) {
            $rencanaQuery->whereHas('rencana', function ($q) use ($tanggalSampai) {
                $q->where('tanggal_mulai', '<=', $tanggalSampai);
            });
        }

        $rencana = $rencanaQuery->get()->map(fn($r) => [
            'tanggal' => $r->rencana?->tanggal_mulai ?? $r->created_at ?? now(),
            'jenis' => '📝 Rencana',
            'kegiatan' => 'Rencana Dibuat',
            'datang' => 0,
            'dipakai' => 0,
            'retur' => 0,
            'jumlah' => $r->jumlah_rencana,
            'satuan' => $r->satuan?->nama_satuan ?? 'pcs',
            'user' => 'Sistem',
            'supplier' => $r->supplier?->nama_supplier ?? '-',
            'keterangan' => "Rencana: " . ($r->rencana?->no_nota ?? '-') .
                " | Supplier: " . ($r->supplier?->nama_supplier ?? '-'),
            'status' => 'planned',
            'saldo' => 0,
        ]);

        $movements = $movements->concat($rencana);

        // 2. Penerimaan
        $penerimaanQuery = PenerimaanDetail::where('master_bahan_id', $bahanId)
            ->with('penerimaan', 'bahan.satuan', 'supplier');
        if ($tanggalDari) {
            $penerimaanQuery->whereHas('penerimaan', function ($q) use ($tanggalDari) {
                $q->where('tanggal_penerimaan', '>=', $tanggalDari);
            });
        }
        if ($tanggalSampai) {
            $penerimaanQuery->whereHas('penerimaan', function ($q) use ($tanggalSampai) {
                $q->where('tanggal_penerimaan', '<=', $tanggalSampai);
            });
        }

        $penerimaan = $penerimaanQuery->get()->map(fn($p) => [
            'tanggal' => $p->penerimaan?->tanggal_penerimaan ?? now(),
            'jenis' => '📦 Penerimaan',
            'kegiatan' => 'Barang Diterima',
            'datang' => $p->jumlah_baik,
            'dipakai' => 0,
            'retur' => $p->jumlah_rusak, // ✅ RETUR DI PENERIMAAN
            'jumlah' => $p->jumlah_baik,
            'satuan' => $p->bahan?->satuan?->nama_satuan ?? 'pcs',
            'user' => $this->getUserNama($p->penerimaan?->user_id) ?? 'Logistik',
            'supplier' => $p->supplier?->nama_supplier ?? '-',
            'keterangan' => "Supplier: " . ($p->supplier?->nama_supplier ?? '-') .
                " | Nota: " . ($p->penerimaan?->nomor_nota ?? '-') .
                " | Datang: {$p->jumlah_datang}kg | Rusak: {$p->jumlah_rusak}kg",
            'status' => 'received',
            'saldo' => 0,
        ]);

        $movements = $movements->concat($penerimaan);

        // 3. Penggunaan (HANYA input baru, bukan clone/turunan)
        $penggunaanQuery = PenggunaanDetail::where('master_bahan_id', $bahanId)
            ->where('is_inherited', 0)
            ->with('penggunaan', 'bahan.satuan');
        if ($tanggalDari) {
            $penggunaanQuery->whereHas('penggunaan', function ($q) use ($tanggalDari) {
                $q->where('tanggal_penggunaan', '>=', $tanggalDari);
            });
        }
        if ($tanggalSampai) {
            $penggunaanQuery->whereHas('penggunaan', function ($q) use ($tanggalSampai) {
                $q->where('tanggal_penggunaan', '<=', $tanggalSampai);
            });
        }

        $penggunaan = $penggunaanQuery->get()->map(fn($p) => [
            'tanggal' => $p->penggunaan?->tanggal_penggunaan ?? now(),
            'jenis' => '🍳 ' . ucfirst($p->penggunaan?->jenis_penggunaan ?? 'penggunaan'),
            'kegiatan' => ucfirst($p->penggunaan?->jenis_penggunaan ?? 'Digunakan'),
            'datang' => 0,
            'dipakai' => $p->jumlah_digunakan,
            'retur' => $p->jumlah_retur ?? 0, // ✅ RETUR DI PENGGUNAAN
            'jumlah' => $p->jumlah_digunakan,
            'satuan' => $p->bahan?->satuan?->nama_satuan ?? 'pcs',
            'user' => $this->getUserNama($p->penggunaan?->user_id) ?? 'Dapur',
            'supplier' => '-',
            'keterangan' => "Porsi: " . ($p->penggunaan?->jumlah_porsi ?? '-') .
                " | Dipakai: {$p->jumlah_digunakan}kg | Retur: {$p->jumlah_retur}kg | " .
                ($p->keterangan ?? '-'),
            'status' => 'used',
            'saldo' => 0,
        ]);

        $movements = $movements->concat($penggunaan);

        // Hitung saldo berjalan
        $saldo = 0;
        $movements = $movements->sortBy('tanggal')->map(function ($m) use (&$saldo) {
            $saldo += ($m['datang'] - $m['dipakai'] + $m['retur']);
            $m['saldo'] = $saldo;
            return $m;
        })->values();

        return $movements;
    }
    /**
     * Generate ringkasan pintar
     */
    private function generateSummary($movements, $bahan)
    {
        $rencana = $movements->where('jenis', '📝 Rencana')->first();
        $semuaPenerimaan = $movements->where('jenis', '📦 Penerimaan');
        $totalDiterima = $semuaPenerimaan->sum('jumlah');
        $penggunaan = $movements->where('status', 'used');

        // ✅ Pastikan nilai default 0 jika null
        $totalDipakai = $penggunaan->sum('jumlah') ?? 0;
        $totalRetur = $penggunaan->sum('retur') ?? 0;
        $sisaAkhir = $totalDiterima - $totalDipakai + $totalRetur;

        // Hitung variansi
        $variansi = 0;
        if ($rencana && $totalDiterima > 0) {
            $variansi = $totalDiterima - ($rencana['jumlah'] ?? 0);
        }

        // Tentukan status
        $status = '🟢 AKUNTABEL';
        $rencanaQty = $rencana['jumlah'] ?? 0;
        if ($rencanaQty > 0) {
            if (abs($variansi) > $rencanaQty * 0.1) {
                $status = '🟡 PERLU REVIEW';
            }
            if (abs($variansi) > $rencanaQty * 0.2) {
                $status = '🔴 PERLU INVESTIGASI';
            }
        }

        // ✅ FIX: Ambil info porsi dari penggunaan terakhir (jangan di-sum string!)
        $lastPenggunaan = $penggunaan->last();
        $infoPorsi = $lastPenggunaan ? "Porsi: {$lastPenggunaan['keterangan']}" : '-';

        return [
            'rencana' => $rencana['jumlah'] ?? 0,
            'diterima' => $totalDiterima,
            'dipakai' => $totalDipakai,
            'sisa' => max(0, $sisaAkhir),
            'variansi' => $variansi,
            'status' => $status,
            'catatan_penerimaan' => $variansi < 0
                ? "Short " . abs($variansi) . " {$bahan->satuan->nama_satuan} (Supplier)"
                : "Sesuai target",
            // ✅ FIX: Gunakan totalDipakai yang sudah dihitung, bukan sum('keterangan')
            'catatan_pemakaian' => $totalDipakai > 0
                ? "Total dipakai: {$totalDipakai} {$bahan->satuan->nama_satuan} → Sesuai standar"
                : "Belum ada pemakaian",
        ];
    }

    public function exportPdf(Request $request, $bahanId)
    {
        $bahan = MasterBahan::with('satuan')->findOrFail($bahanId);

        // Ambil data sesuai filter
        $movements = $this->getMovementTimeline($bahanId, $request->tanggal_dari, $request->tanggal_sampai);

        // Filter hanya data PENERIMAAN untuk form ini
        $receipts = $movements->where('jenis', '📦 Penerimaan')->map(fn($m) => [
            'nama' => $bahan->nama_bahan,
            'qty' => $m['jumlah'],
            'satuan' => strtoupper($m['satuan']),
            'supplier' => $m['supplier'] ?? '-',
            'keterangan' => $m['keterangan'] ?? '-',
        ])->values();

        $pdf = Pdf::loadView('laporan-jejak.pdf-form', [
            'items' => $receipts,
            'docNumber' => '05/FPBB/SIDANEGARA/' . now()->format('mY') . '/' . rand(100, 999),
            'bahan' => $bahan,
        ])->setPaper('A4', 'landscape');

        return $pdf->download('Form_Penerimaan_' . $bahan->nama_bahan . '_' . now()->format('Ymd') . '.pdf');
    }

    /**
     * Export Excel Laporan Jejak
     */
    public function exportExcel(Request $request, $bahanId)
    {
        $bahan = MasterBahan::with('satuan')->findOrFail($bahanId);
        $movements = $this->getMovementTimeline($bahanId, $request->tanggal_dari, $request->tanggal_sampai);
        $summary = $this->generateSummary($movements, $bahan);

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Laporan Jejak');

        // Header
        $sheet->setCellValue('A1', 'LAPORAN JEJAK BAHAN');
        $sheet->setCellValue('A2', $bahan->nama_bahan);
        $sheet->mergeCells('A1:H1');
        $sheet->mergeCells('A2:H2');
        $sheet->getStyle('A1:A2')->getFont()->setBold(true)->setSize(14);

        // Summary
        $row = 4;
        $sheet->setCellValue('A'.$row, 'RINGKASAN');
        $sheet->getStyle('A'.$row)->getFont()->setBold(true);
        $row++;
        $sheet->setCellValue('A'.$row, 'Rencana:');
        $sheet->setCellValue('B'.$row, $summary['rencana']);
        $row++;
        $sheet->setCellValue('A'.$row, 'Diterima:');
        $sheet->setCellValue('B'.$row, $summary['diterima']);
        $row++;
        $sheet->setCellValue('A'.$row, 'Dipakai:');
        $sheet->setCellValue('B'.$row, $summary['dipakai']);
        $row++;
        $sheet->setCellValue('A'.$row, 'Sisa:');
        $sheet->setCellValue('B'.$row, $summary['sisa']);
        $row++;
        $sheet->setCellValue('A'.$row, 'Status:');
        $sheet->setCellValue('B'.$row, strip_tags($summary['status']));
        $row += 2;

        // Table header
        $headers = ['Tanggal', 'Jenis', 'Kegiatan', 'Datang', 'Dipakai', 'Retur', 'Supplier', 'Keterangan', 'Saldo'];
        $col = 'A';
        foreach ($headers as $h) {
            $sheet->setCellValue($col.$row, $h);
            $sheet->getStyle($col.$row)->getFont()->setBold(true);
            $col++;
        }
        $row++;

        // Data
        foreach ($movements as $m) {
            $sheet->setCellValue('A'.$row, $m['tanggal'] instanceof \Carbon\Carbon ? $m['tanggal']->format('d/m/Y') : $m['tanggal']);
            $sheet->setCellValue('B'.$row, strip_tags($m['jenis']));
            $sheet->setCellValue('C'.$row, $m['kegiatan']);
            $sheet->setCellValue('D'.$row, $m['datang']);
            $sheet->setCellValue('E'.$row, $m['dipakai']);
            $sheet->setCellValue('F'.$row, $m['retur']);
            $sheet->setCellValue('G'.$row, $m['supplier']);
            $sheet->setCellValue('H'.$row, $m['keterangan']);
            $sheet->setCellValue('I'.$row, $m['saldo']);
            $row++;
        }

        // Auto width
        foreach (range('A', 'I') as $c) {
            $sheet->getColumnDimension($c)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);
        $filename = 'Laporan_Jejak_' . $bahan->nama_bahan . '_' . now()->format('Ymd') . '.xlsx';

        $tempFile = tempnam(sys_get_temp_dir(), 'xlsx');
        $writer->save($tempFile);

        return response()->download($tempFile, $filename)->deleteFileAfterSend(true);
    }

    /**
     * Export Word Laporan Jejak (HTML-as-DOC)
     */
    public function exportWord(Request $request, $bahanId)
    {
        $bahan = MasterBahan::with('satuan')->findOrFail($bahanId);
        $movements = $this->getMovementTimeline($bahanId, $request->tanggal_dari, $request->tanggal_sampai);
        $summary = $this->generateSummary($movements, $bahan);

        $html = '
        <html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:w="urn:schemas-microsoft-com:office:word" xmlns="http://www.w3.org/TR/REC-html40">
        <head><meta charset="UTF-8"><title>Laporan Jejak Bahan</title>
        <style>
            body { font-family: Calibri, Arial, sans-serif; font-size: 11pt; }
            h1 { font-size: 16pt; text-align: center; margin-bottom: 4px; }
            h2 { font-size: 13pt; text-align: center; color: #555; margin-top: 0; }
            table { border-collapse: collapse; width: 100%; font-size: 10pt; }
            th { background: #2c3e50; color: white; padding: 6px 4px; text-align: left; }
            td { border: 1px solid #ccc; padding: 4px; }
            .summary { margin: 10px 0; }
            .summary td { border: none; padding: 2px 10px; }
            .footer { text-align: center; margin-top: 20px; font-size: 9pt; color: #999; }
    </style>
</head><body>
    <h1>LAPORAN JEJAK BAHAN</h1>
    <h2>' . $bahan->nama_bahan . '</h2>
    <table class="summary">
        <tr><td><strong>Rencana:</strong> ' . $summary['rencana'] . '</td><td><strong>Diterima:</strong> ' . $summary['diterima'] . '</td></tr>
        <tr><td><strong>Dipakai:</strong> ' . $summary['dipakai'] . '</td><td><strong>Sisa:</strong> ' . $summary['sisa'] . '</td></tr>
        <tr><td><strong>Status:</strong> ' . strip_tags($summary['status']) . '</td><td></td></tr>
    </table>
    <table>
        <tr><th>Tanggal</th><th>Jenis</th><th>Kegiatan</th><th>Datang</th><th>Dipakai</th><th>Retur</th><th>Supplier</th><th>Saldo</th></tr>';

        foreach ($movements as $m) {
            $tgl = $m['tanggal'] instanceof \Carbon\Carbon ? $m['tanggal']->format('d/m/Y') : $m['tanggal'];
            $html .= '<tr>
                <td>' . $tgl . '</td>
                <td>' . strip_tags($m['jenis']) . '</td>
                <td>' . $m['kegiatan'] . '</td>
                <td>' . $m['datang'] . '</td>
                <td>' . $m['dipakai'] . '</td>
                <td>' . $m['retur'] . '</td>
                <td>' . $m['supplier'] . '</td>
                <td>' . $m['saldo'] . '</td>
            </tr>';
        }

        $html .= '</table>
    <div class="footer">Dicetak: ' . now()->format('d/m/Y H:i') . ' | SILOGIN - SPPG Argosari Sidanegara</div>
</body></html>';

        $filename = 'Laporan_Jejak_' . $bahan->nama_bahan . '_' . now()->format('Ymd') . '.doc';
        return response($html, 200, [
            'Content-Type' => 'application/msword',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    /**
     * Deteksi anomali
     */
    private function detectAnomalies($movements, $bahan)
    {
        $anomalies = [];

        // Cek shortage penerimaan
        $penerimaan = $movements->where('jenis', '📦 Penerimaan')->first();
        if ($penerimaan && isset($penerimaan['shortage']) && $penerimaan['shortage'] > 0) {
            $anomalies[] = [
                'jenis' => 'Penerimaan',
                'deskripsi' => "Short {$penerimaan['shortage']} {$bahan->satuan->nama_satuan}",
                'kategori' => 'Supplier Short',
                'status' => '✅ Selesai',
            ];
        }

        // Cek penggunaan di luar toleransi
        // (Bisa ditambahkan logic sesuai kebutuhan)

        return $anomalies;
    }

    /**
 * Export Form Penerimaan PDF
 */
public function exportFormPenerimaan(Request $request)
{
    $tanggal = $request->input('tanggal', now()->format('Y-m-d'));
    
    // Ambil SEMUA penerimaan pada tanggal tersebut
    $items = PenerimaanDetail::whereHas('penerimaan', function($q) use ($tanggal) {
            $q->where('tanggal_penerimaan', $tanggal);
        })
        ->with(['penerimaan', 'bahan.satuan', 'supplier'])
        ->get()
        ->map(fn($p) => [
            'nama_bahan' => $p->bahan->nama_bahan,
            'qty' => $p->jumlah_baik,
            'satuan' => strtoupper($p->bahan->satuan->nama_satuan ?? 'PCS'),
            'jumlah_sesuai' => $p->jumlah_datang == $p->jumlah_baik ? '✓' : '',
            'jumlah_tidak' => $p->jumlah_datang != $p->jumlah_baik ? '✓' : '',
            'kondisi_baik' => $p->jumlah_rusak == 0 ? '✓' : '',
            'kondisi_rusak' => $p->jumlah_rusak > 0 ? '✓' : '',
            'nota_ada' => !empty($p->penerimaan->nomor_nota) ? '✓' : '',
            'nota_tidak' => empty($p->penerimaan->nomor_nota) ? '✓' : '',
            'supplier' => $p->supplier->nama_supplier ?? '-',
            'penerima' => User::find($p->penerimaan->user_id)?->nama ?? 'Logistik',
            'keterangan' => "Nota: {$p->penerimaan->nomor_nota} | Datang: {$p->jumlah_datang} | Rusak: {$p->jumlah_rusak}",
        ]);
    
    $data = [
        'tanggal' => \Carbon\Carbon::parse($tanggal)->translatedFormat('l, d F Y'),
        'docNumber' => '05/FPBB/SIDANEGARA/' . now()->format('mY') . '/' . rand(100,999),
        'items' => $items,
        'totalItems' => $items->count(),
    ];
    
    $pdf = Pdf::loadView('laporan-jejak.form-penerimaan-pdf', $data)
        ->setPaper('A4', 'landscape');
    
    return $pdf->download('Form_Penerimaan_' . now()->format('Ymd') . '.pdf');
}
/**
 * Halaman Form Penerimaan (Harian)
 */
public function formPenerimaan()
{
    return view('laporan-jejak.form-penerimaan');
}
}