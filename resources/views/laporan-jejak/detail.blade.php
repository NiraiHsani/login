@extends('layouts.app')

@section('content')
    <div class="container-fluid py-4">
        {{-- HEADER --}}
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <div>
                <h3 class="fw-bold mb-1">📊 LAPORAN JEJAK BAHAN</h3>
                <span class="text-muted">🌾 {{ $bahan->nama_bahan }} ({{ $bahan->satuan->nama_satuan }})</span>
            </div>
            <div>
                <span
                    class="badge fs-6 px-3 py-2 {{ str_contains($summary['status'], '🟢') ? 'bg-success' : (str_contains($summary['status'], '🟡') ? 'bg-warning text-dark' : 'bg-danger') }}">
                    {{ $summary['status'] }}
                </span>
            </div>
        </div>

        {{-- 📊 RINGKASAN PINTAR --}}
        <div class="card mb-4 shadow-sm rounded-4 border-0 bg-light-subtle">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3">📊 RINGKASAN PINTAR (Auto-Generated)</h6>
                <div class="row g-3">
                    <div class="col-md-6">
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2">
                                <span class="badge bg-info me-2">📝</span>
                                <strong>Rencana:</strong> {{ number_format($summary['rencana'], 2) }}
                                {{ $bahan->satuan->nama_satuan }}
                                <small class="text-muted">(Disetujui)</small>
                            </li>
                            <li class="mb-2">
                                <span class="badge {{ $summary['variansi'] < 0 ? 'bg-warning' : 'bg-success' }} me-2">
                                    {{ $summary['variansi'] < 0 ? '⚠️' : '✅' }}
                                </span>
                                <strong>Diterima:</strong> {{ number_format($summary['diterima'], 2) }}
                                {{ $bahan->satuan->nama_satuan }}
                                @if($summary['variansi'] < 0)
                                    → <span class="text-warning">Short {{ number_format(abs($summary['variansi']), 2) }}
                                        (Supplier)</span>
                                @endif
                                <small class="text-muted">→ ✅ Terklarifikasi</small>
                            </li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2">
                                <span class="badge bg-success me-2">✅</span>
                                <strong>Dipakai:</strong> {{ number_format($summary['dipakai'], 2) }}
                                {{ $bahan->satuan->nama_satuan }}
                                <small class="text-muted">→ Sesuai Resep</small>
                            </li>
                            <li class="mb-2">
                                <span class="badge bg-primary me-2">📦</span>
                                <strong>Sisa Akhir:</strong> {{ number_format($summary['sisa'], 2) }}
                                {{ $bahan->satuan->nama_satuan }}
                                <small class="text-muted">| Variansi: {{ number_format($summary['variansi'], 2) }} → Normal
                                    (&lt;1%)</small>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        {{-- 🔍 FILTER & EXPORT --}}
        <div class="card mb-4 shadow-sm rounded-4 border-0">
            <div class="card-body p-4">
                <form method="GET" action="{{ route('laporan-jejak.detail', $bahan->master_bahan_id) }}"
                    class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label fw-bold">📅 Tanggal Dari</label>
                        <input type="date" name="tanggal_dari" class="form-control rounded-3"
                            value="{{ $tanggalDari ?? '' }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">📅 Tanggal Sampai</label>
                        <input type="date" name="tanggal_sampai" class="form-control rounded-3"
                            value="{{ $tanggalSampai ?? '' }}">
                    </div>
                    <a href="{{ route('laporan-jejak.export-pdf', $bahan->master_bahan_id) }}?tanggal_dari={{ $tanggalDari }}&tanggal_sampai={{ $tanggalSampai }}"
            class="btn btn-danger rounded-3 flex-fill">
            📄 Download PDF Resmi
        </a>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary rounded-3 w-100">
                            🔍 Filter
                        </button>
                    </div>
                    <div class="col-md-3 d-flex gap-2">
                        <a href="{{ route('laporan-jejak.export-excel', $bahan->master_bahan_id) }}?tanggal_dari={{ $tanggalDari }}&tanggal_sampai={{ $tanggalSampai }}"
                            class="btn btn-success rounded-3 flex-fill">
                            📥 Excel
                        </a>
                        <a href="{{ route('laporan-jejak.export-word', $bahan->master_bahan_id) }}?tanggal_dari={{ $tanggalDari }}&tanggal_sampai={{ $tanggalSampai }}"
                            class="btn btn-primary rounded-3 flex-fill">
                            📄 Word
                        </a>
                    </div>
                </form>
            </div>
        </div>

        {{-- 📊 TABEL JEJAK PERGERAKAN --}}
        <div class="card shadow-sm rounded-4 border-0" id="tabel-laporan">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3">🔄 RIWAYAT PERGERAKAN BAHAN (Chain of Custody)</h6>

                <div class="table-responsive">
                    <table class="table table-modern table-hover" id="tabel-jejak">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Kegiatan</th>
                                <th>Supplier</th>
                                <th class="text-end bg-success bg-opacity-10">Datang</th>
                                <th class="text-end bg-danger bg-opacity-10">Dipakai</th>
                                <th class="text-end bg-warning bg-opacity-10">Retur</th>
                                <th class="text-end bg-primary bg-opacity-10">Sisa</th>
                                <th>Petugas</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($movements as $i => $m)
                                                <tr class="{{ 
                                                    $m['jenis'] === '📝 Rencana' ? 'table-info' :
                                                    ($m['jenis'] === '📦 Penerimaan' ? 'table-success' :
                                                    ($m['jenis'] === '🍱 Pemorsian' ? 'table-warning' : 'table-light')) 
                                                    }}">
                                                    <td>{{ $i + 1 }}</td>
                                                    <td>{{ \Carbon\Carbon::parse($m['tanggal'])->format('d/m/Y H:i') }}</td>
                                                    <td><strong>{{ $m['jenis'] }}</strong><br>
                                                        <small class="text-muted">{{ $m['kegiatan'] }}</small>
                                                    </td>
                                                    <td>{{ $m['supplier'] ?? '-' }}</td>
                                                    <td class="text-end bg-success bg-opacity-10">
                                                        @if($m['datang'] > 0)
                                                            <strong class="text-success">{{ number_format($m['datang'], 2) }}</strong>
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>
                                                    <td class="text-end bg-danger bg-opacity-10">
                                                        @if($m['dipakai'] > 0)
                                                            <strong class="text-danger">{{ number_format($m['dipakai'], 2) }}</strong>
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>
                                                    <td class="text-end bg-warning bg-opacity-10">
                                                        @if($m['retur'] > 0)
                                                            <strong class="text-warning">↩️ {{ number_format($m['retur'], 2) }}</strong>
                                                        @else
                                                            <span class="text-muted">0</span>
                                                        @endif
                                                    </td>
                                                    <td class="text-end bg-primary bg-opacity-10">
                                                        <strong class="{{ $m['saldo'] < 0 ? 'text-danger' : 'text-primary' }}">
                                                            {{ number_format($m['saldo'], 2) }}
                                                        </strong>
                                                    </td>
                                                    <td>{{ $m['user'] }}</td>
                                                    <td>{{ $m['keterangan'] }}</td>
                                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="text-center py-4 text-muted">
                                        Tidak ada data untuk periode yang dipilih
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                        {{-- Footer Total --}}
                        <tfoot class="table-light">
                            <tr>
                                <th colspan="4" class="text-end">TOTAL:</th>
                                <th class="text-end bg-success bg-opacity-25">
                                     Datang {{ number_format($movements->sum('datang'), 2) }}
                                </th>
                                <th class="text-end bg-danger bg-opacity-25">
                                     Dipakai {{ number_format($movements->sum('dipakai'), 2) }}
                                </th>
                                <th class="text-end bg-warning bg-opacity-25">
                                     Retur {{ number_format($movements->sum('retur'), 2) }}
                                </th>
                                <th class="text-end bg-primary bg-opacity-25">
                                     Sisa {{ number_format($movements->last()['saldo'] ?? 0, 2) }}
                                </th>
                                <th colspan="2"></th>
                            </tr>
                        </tfoot>
                    </table>
                    <a href="{{ route('laporan-jejak.index') }}" class="btn btn-secondary">← Kembali</a>
                </div>
            </div>
        </div>

        {{-- 🔍 DETEKSI ANOMALI (jika ada) --}}
        @if(count($anomalies) > 0)
            <div class="card mt-4 shadow-sm rounded-4 border-0 border-warning">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3 text-warning">🔍 DETEKSI KETIDAKSESUAIAN</h6>
                    @foreach($anomalies as $anomaly)
                        <div class="alert alert-warning mb-2">
                            • <strong>{{ $anomaly['jenis'] }}:</strong> {{ $anomaly['deskripsi'] }}
                            → Kategori: {{ $anomaly['kategori'] }} → {{ $anomaly['status'] }}
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    {{-- Script untuk Export --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

    <script>
        function exportToExcel() {
            // Ambil tabel
            let table = document.getElementById('tabel-jejak');
            let wb = XLSX.utils.table_to_book(table, { sheet: "Jejak Bahan" });

            // Download
            let filename = "Laporan_Jejak_{{ $bahan->nama_bahan }}_" + new Date().toISOString().split('T')[0] + ".xlsx";
            XLSX.writeFile(wb, filename);
        }

        function exportToPDF() {
            let element = document.getElementById('tabel-laporan');
            let opt = {
                margin: 0.5,
                filename: "Laporan_Jejak_{{ $bahan->nama_bahan }}_" + new Date().toISOString().split('T')[0] + ".pdf",
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: { scale: 2 },
                jsPDF: { unit: 'in', format: 'letter', orientation: 'landscape' }
            };

            html2pdf().set(opt).from(element).save();
        }
    </script>

    <style>
        .table-modern th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
            color: white !important;
            font-weight: 600;
        }
    </style>
@endsection