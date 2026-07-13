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
                $badge = match ($penggunaan->jenis_penggunaan) {
                    'racik' => ['bg' => 'warning', 'icon' => '🥕', 'label' => 'Racik', 'text' => 'text-dark'],
                    'kitchen' => ['bg' => 'info', 'icon' => '🍳', 'label' => 'Kitchen', 'text' => 'text-dark'],
                    'pemorsian' => ['bg' => 'success', 'icon' => '🍱', 'label' => 'Pemorsian', 'text' => ''],
                    'operasional' => ['bg' => 'secondary', 'icon' => '🧹', 'label' => 'Operasional', 'text' => ''],
                };
            @endphp
            <span class="badge bg-{{ $badge['bg'] }} {{ $badge['text'] }} fs-6 px-3 py-2">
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
                        <div class="fw-bold">{{ optional($penggunaan->user)->nama ?? $penggunaan->user_id ?? '-' }}</div>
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
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">📦 Detail Bahan</h5>
                    
                    {{-- ✅ TOMBOL EDIT: Hanya untuk Logistik & jika status belum selesai --}}
                    @if(session('role') === 'logistik' && $penggunaan->status !== 'selesai')
                        <a href="{{ route('penggunaan.edit', $penggunaan->penggunaan_id) }}" 
                           class="btn btn-warning btn-sm rounded-3">
                            ✏️ Edit Penggunaan
                        </a>
                    @elseif($penggunaan->status === 'selesai')
                        <span class="badge bg-secondary fs-6">🔒 Sudah Selesai</span>
                    @endif
                </div>

                <div class="table-responsive">
                    <table class="table table-modern">
                        <thead>
                            <tr>
                                <th>No</th>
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
                                    <td class="text-center fw-bold">{{ $loop->iteration }}</td>
                                    <td class="fw-bold">{{ $d->bahan->nama_bahan }}</td>
                                    <td>{{ $d->bahan->satuan->nama_satuan ?? '-' }}</td>
                                    <td class="text-danger">{{ number_format($d->jumlah_digunakan, 2) }}</td>
                                    <td class="text-warning">{{ number_format($d->jumlah_retur ?? 0, 2) }}</td>
                                    <td class="fw-bold">{{ number_format($d->jumlah_digunakan - ($d->jumlah_retur ?? 0), 2) }}</td>
                                    <td>{{ $d->keterangan ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <td colspan="3" class="text-end fw-bold">TOTAL NETTO:</td>
                                <td colspan="4" class="fw-bold text-success">
                                    {{ number_format($penggunaan->details->sum(fn($d) => $d->jumlah_digunakan - ($d->jumlah_retur ?? 0)), 2) }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="card shadow-sm rounded-4 border-0 mt-4">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3">🔄 Status Alur Proses</h6>

                @if($penggunaan->status === 'selesai')
                    <div class="alert alert-success rounded-3 mb-4">
                        ✅ <strong>Proses Selesai!</strong> Ditandai selesai pada
                        {{ \Carbon\Carbon::parse($penggunaan->completed_at)->format('d/m/Y H:i') }}
                    </div>
                @else
                    <!-- Timeline Visual -->
                    <div class="mb-4">
                        @php
                            $allStages = ['racik', 'kitchen', 'pemorsian', 'operasional'];
                            $currentStageIndex = array_search($penggunaan->jenis_penggunaan, $allStages);
                        @endphp
                        <div class="d-flex justify-content-between">
                            @foreach($allStages as $stage)
                                @php
                                    $stageIndex = array_search($stage, $allStages);
                                    $isDone = $stageIndex <= $currentStageIndex || in_array($stage, $existingJenis ?? []);
                                    $isCurrent = $stage == $penggunaan->jenis_penggunaan;
                                @endphp
                                <div class="text-center flex-grow-1">
                                    <div class="badge rounded-pill {{ $isDone ? 'bg-success' : 'bg-secondary' }} mb-2 p-2">
                                        {{ $isDone ? '✅' : '⏳' }} {{ ucfirst($stage) }}
                                    </div>
                                    @if($isCurrent)
                                        <small class="text-primary d-block">Saat ini</small>
                                    @elseif($isDone && !in_array($stage, $existingJenis ?? []))
                                        <small class="text-success d-block">Tahap ini</small>
                                    @elseif(in_array($stage, $existingJenis ?? []))
                                        <small class="text-success d-block">Selesai</small>
                                    @endif
                                </div>
                                @if(!$loop->last)
                                    <div class="align-self-center"
                                        style="flex:1; border-top: 2px solid {{ $isDone ? '#28a745' : '#dee2e6' }};"></div>
                                @endif
                            @endforeach
                        </div>
                    </div>

                    @if(isset($availableNextStages) && count($availableNextStages) > 0)
                        @if(session('role') === 'logistik')
                        <div class="alert alert-info rounded-3 mb-3">
                            <small>
                                <strong>💡 Pilihan:</strong> Lanjut ke tahap berikutnya atau tandai sebagai selesai.
                            </small>
                        </div>

                        <div class="d-flex flex-wrap gap-2 mb-3">
                            @foreach($availableNextStages as $stage)
                                <a href="{{ route('penggunaan.create.clone', [
                                    'from_id' => $penggunaan->penggunaan_id,
                                    'to_type' => $stage['key']
                                ]) }}" class="btn btn-outline-primary rounded-3 d-flex align-items-center gap-2">
                                    <span class="fs-5">{{ $stage['icon'] }}</span>
                                    <span class="fw-medium">{{ $stage['label'] }}</span>
                                </a>
                            @endforeach
                        </div>

                        <div class="mt-3 pt-3 border-top">
                            <form action="{{ route('penggunaan.mark-complete', $penggunaan->penggunaan_id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-success rounded-3"
                                    onclick="return confirm('✅ Tandai proses ini sebagai selesai?')">
                                    ✅ Tandai Selesai
                                </button>
                            </form>
                            <small class="text-muted d-block mt-1">
                                Gunakan jika tidak perlu lanjut ke tahap berikutnya
                            </small>
                        </div>
                        @endif
                    @else
                        <div class="alert alert-success rounded-3">
                            ✅ <strong>Proses Selesai!</strong> Bahan ini sudah melalui semua tahap untuk tanggal
                            {{ \Carbon\Carbon::parse($penggunaan->tanggal_penggunaan)->format('d/m/Y') }}.
                        </div>
                    @endif
                @endif

                <hr class="my-3">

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