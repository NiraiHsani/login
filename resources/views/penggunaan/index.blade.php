@extends('layouts.app')

@section('content')
    <div class="container-fluid py-4">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
            <h3 class="fw-bold">📋 Riwayat Penggunaan Bahan</h3>
            @if(session('role') === 'logistik')
            <a href="{{ route('penggunaan.create') }}" class="btn btn-success rounded-3">
                ➕ Input Penggunaan Baru
            </a>
            @endif
        </div>

        <div class="card shadow-sm rounded-4 border-0">
            <div class="card-body p-4">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <!-- FILTER SECTION -->
                <div class="card mb-4 shadow-sm rounded-4 border-0">
                    <div class="card-body p-4">
                        <h6 class="fw-bold mb-3">🔍 Filter Data</h6>
                        <form action="{{ route('penggunaan.index') }}" method="GET">
                            <div class="row g-3">
                                <div class="col-md-3">
                                    <label class="form-label fw-bold">Cari</label>
                                    <input type="text" name="search" class="form-control rounded-3"
                                        placeholder="Cari bahan, keterangan..." value="{{ request('search') }}">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label fw-bold">Tanggal Dari</label>
                                    <input type="date" name="tanggal_dari" class="form-control rounded-3"
                                        value="{{ request('tanggal_dari') }}">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label fw-bold">📅 Tanggal Sampai</label>
                                    <input type="date" name="tanggal_sampai" class="form-control rounded-3"
                                        value="{{ request('tanggal_sampai') }}">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label fw-bold">📋 Jenis Penggunaan</label>
                                    <select name="jenis_penggunaan" class="form-select rounded-3">
                                        <option value="">Semua Jenis</option>
                                        <option value="racik" {{ request('jenis_penggunaan') == 'racik' ? 'selected' : '' }}>
                                            🥕 Racik</option>
                                        <option value="kitchen" {{ request('jenis_penggunaan') == 'kitchen' ? 'selected' : '' }}>🍳 Kitchen</option>
                                        <option value="pemorsian" {{ request('jenis_penggunaan') == 'pemorsian' ? 'selected' : '' }}>🍱 Pemorsian</option>
                                        <option value="operasional" {{ request('jenis_penggunaan') == 'operasional' ? 'selected' : '' }}>🧹 Operasional</option>
                                    </select>
                                </div>
                                <div class="col-md-3 d-flex align-items-end">
                                    <button type="submit" class="btn btn-primary rounded-3 me-2">
                                        🔍 Filter
                                    </button>
                                    <a href="{{ route('penggunaan.index') }}" class="btn btn-secondary rounded-3">
                                        🔄 Reset
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-modern">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Jenis Penggunaan</th>
                                <th>Jumlah Porsi</th>
                                <th>Total Item</th>
                                <th>Dicatat Oleh</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($penggunaan as $i => $p)
                                <tr>
                                    <td>{{ $penggunaan->firstItem() + $i }}</td>
                                    <td>{{ \Carbon\Carbon::parse($p->tanggal_penggunaan)->format('d/m/Y H:i') }}</td>
                                    <td>
                                        @php
                                            $badge = match ($p->jenis_penggunaan) {
                                                'racik' => ['bg' => 'warning', 'icon' => '🥕', 'label' => 'Racik', 'text' => 'text-dark'],
                                                'kitchen' => ['bg' => 'info', 'icon' => '🍳', 'label' => 'Kitchen', 'text' => 'text-dark'],
                                                'pemorsian' => ['bg' => 'success', 'icon' => '🍱', 'label' => 'Pemorsian', 'text' => ''],
                                                'operasional' => ['bg' => 'secondary', 'icon' => '🧹', 'label' => 'Operasional', 'text' => ''],
                                            };
                                        @endphp
                                        <span class="badge bg-{{ $badge['bg'] }} {{ $badge['text'] }}">
                                            {{ $badge['icon'] }} {{ $badge['label'] }}
                                        </span>
                                    </td>
                                    <td>{{ $p->jumlah_porsi ?? '-' }}</td>
                                    <td>{{ $p->details->count() }} item</td>
                                    <td>{{ optional($p->user)->nama ?? $p->user_id ?? '-' }}</td>
                                    <td>
                                        <a href="{{ route('penggunaan.show', $p->penggunaan_id) }}" class="btn btn-sm btn-info">
                                            👁 Detail
                                        </a>
                                        @if(session('role') === 'logistik' && $p->status !== 'selesai')
                                            <a href="{{ route('penggunaan.edit', $p->penggunaan_id) }}"
                                                class="btn btn-sm btn-warning">
                                                ✏️ Edit
                                            </a>
                                            <form action="{{ route('penggunaan.destroy', $p->penggunaan_id) }}" method="POST"
                                                style="display:inline;"
                                                onsubmit="return confirm('⚠️ Yakin ingin menghapus data ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    🗑️ Hapus
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">
                                        Belum ada data penggunaan
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($penggunaan->lastPage() > 1)
                    <div class="mt-3 d-flex justify-content-center gap-2">
                        @if($penggunaan->onFirstPage())
                            <span class="btn btn-sm btn-secondary" disabled>← Prev</span>
                        @else
                            <a href="{{ $penggunaan->previousPageUrl() }}" class="btn btn-sm btn-primary">← Prev</a>
                        @endif

                        @for($i = 1; $i <= $penggunaan->lastPage(); $i++)
                            <a href="{{ $penggunaan->url($i) }}"
                                class="btn btn-sm {{ $penggunaan->currentPage() == $i ? 'btn-success' : 'btn-outline-primary' }}">
                                {{ $i }}
                            </a>
                        @endfor

                        @if($penggunaan->hasMorePages())
                            <a href="{{ $penggunaan->nextPageUrl() }}" class="btn btn-sm btn-primary">Next →</a>
                        @else
                            <span class="btn btn-sm btn-secondary" disabled>Next →</span>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection