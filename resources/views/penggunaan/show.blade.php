@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; flex-wrap:wrap; gap:10px;">
        <div>
            <h3 class="fw-bold mb-1">📋 Detail Penggunaan</h3>
            <small class="text-muted">
                {{ \Carbon\Carbon::parse($penggunaan->tanggal_penggunaan)->translatedFormat('d F Y') }}
            </small>
        </div>
        
        <!-- Badge Jenis -->
        @php
            $badge = match($penggunaan->jenis_penggunaan) {
                'racik' => ['bg' => 'warning', 'icon' => '🥕', 'label' => 'Racik'],
                'kitchen' => ['bg' => 'info', 'icon' => '🍳', 'label' => 'Kitchen'],
                'pemorsian' => ['bg' => 'success', 'icon' => '🍱', 'label' => 'Pemorsian'],
                'operasional' => ['bg' => 'secondary', 'icon' => '🧹', 'label' => 'Operasional'],
            };
        @endphp
        <span class="badge bg-{{ $badge['bg'] }} fs-6 px-3 py-2">
            {{ $badge['icon'] }} {{ $badge['label'] }}
        </span>
    </div>

    <!-- Info Card -->
    <div class="card mb-4 shadow-sm rounded-4 border-0">
        <div class="card-body p-4">
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="text-muted small">📅 Tanggal</div>
                    <div class="fw-bold">{{ \Carbon\Carbon::parse($penggunaan->tanggal_penggunaan)->format('d/m/Y') }}</div>
                </div>
                <div class="col-md-4">
                    <div class="text-muted small">👤 Dicatat Oleh</div>
                    <div class="fw-bold">{{ $penggunaan->dicatat_oleh ?? '-' }}</div>
                </div>
                <div class="col-md-4">
                    <div class="text-muted small">🍱 Jumlah Porsi</div>
                    <div class="fw-bold">{{ $penggunaan->jumlah_porsi ?? '-' }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Detail -->
    <div class="card shadow-sm rounded-4 border-0">
        <div class="card-body p-4">
            <h5 class="mb-3">📦 Detail Bahan</h5>
            
            <div class="table-responsive">
                <table class="table table-modern">
                    <thead>
                        <tr>
                            <th>Bahan</th>
                            <th>Satuan</th>
                            <th>Digunakan</th>
                            <th>Retur</th>
                            <th>Netto</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($penggunaan->details as $d)
                            <tr>
                                <td class="fw-bold">{{ $d->bahan->nama_bahan }}</td>
                                <td>{{ $d->bahan->satuan->nama_satuan ?? '-' }}</td>
                                <td class="text-danger">{{ number_format($d->jumlah_digunakan, 2) }}</td>
                                <td class="text-warning">{{ number_format($d->jumlah_retur ?? 0, 2) }}</td>
                                <td class="fw-bold">{{ number_format($d->jumlah_digunakan - ($d->jumlah_retur ?? 0), 2) }}</td>
                                <td>{{ $d->keterangan ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <!-- Footer Total -->
                    <tfoot class="table-light">
                        <tr>
                            <td colspan="2" class="text-end fw-bold">TOTAL NETTO:</td>
                            <td colspan="4" class="fw-bold text-success">
                                {{ number_format($penggunaan->details->sum(fn($d) => $d->jumlah_digunakan - ($d->jumlah_retur ?? 0)), 2) }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <!-- Action Buttons: PILIH JALUR FLEKSIBEL -->
    <div class="card shadow-sm rounded-4 border-0 mt-4">
        <div class="card-body p-4">
            <h6 class="fw-bold mb-3">🔄 Lanjutkan Proses</h6>
            
            @if(isset($availableNextStages) && count($availableNextStages) > 0)
                <div class="alert alert-info rounded-3 mb-3">
                    <small>
                        <strong>💡 Tips:</strong> Pilih jalur sesuai kebutuhan bahan. 
                        Bahan yang tidak perlu dimasak bisa langsung ke Pemorsian.
                    </small>
                </div>
                
                <div class="d-flex flex-wrap gap-2">
                    @foreach($availableNextStages as $stage)
                        <a href="{{ route('penggunaan.create.clone', [
                            'from_id' => $penggunaan->penggunaan_id,
                            'to_type' => $stage['key']
                        ]) }}" 
                           class="btn btn-outline-primary rounded-3 d-flex align-items-center gap-2"
                           title="{{ $stage['desc'] }}">
                           <span class="fs-5">{{ $stage['icon'] }}</span>
                           <span class="fw-medium">{{ $stage['label'] }}</span>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="alert alert-success rounded-3">
                    ✅ <strong>Proses Selesai!</strong> Bahan ini sudah melalui semua tahap.
                </div>
            @endif
            
            <hr class="my-3">
            
            <!-- Tombol Lainnya -->
            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('penggunaan.index') }}" class="btn btn-secondary rounded-3">
                    ← Kembali ke Daftar
                </a>
                <button class="btn btn-outline-success rounded-3" onclick="window.print()">
                    🖨️ Cetak Laporan
                </button>
            </div>
        </div>
    </div>
</div>
@endsection