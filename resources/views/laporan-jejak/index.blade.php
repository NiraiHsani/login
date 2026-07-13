@extends('layouts.app')

@section('content')
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <h3 class="fw-bold mb-0">📊 Laporan Jejak Bahan</h3>
        </div>

        {{-- Filter Search --}}
        <div class="card shadow-sm rounded-4 border-0 mb-4">
            <div class="card-body p-4">
                <form method="GET" action="{{ route('laporan-jejak.index') }}">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">🔍 Cari Bahan</label>
                            <input type="text" name="search" class="form-control rounded-3"
                                placeholder="Cari nama, kategori, jenis, atau lokasi simpan..."
                                value="{{ $search ?? '' }}">
                        </div>
                        <div class="col-md-3">
                            <button type="submit" class="btn btn-primary rounded-3 w-100">🔍 Cari</button>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('laporan-jejak.index') }}" class="btn btn-secondary rounded-3 w-100">🔄 Reset</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="card shadow-sm rounded-4 border-0">
            <div class="card-body p-4">
                @if($search)
                    <div class="alert alert-info rounded-3 mb-3">
                        Menampilkan hasil untuk: <strong>"{{ $search }}"</strong>
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-modern table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Bahan</th>
                                <th>Kategori</th>
                                <th>Jenis</th>
                                <th>Lokasi Simpan</th>
                                <th>Satuan</th>
                                <th class="text-end">Stok Akhir</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($bahan as $b)
                                <tr>
                                    <td>{{ $bahan->firstItem() + $loop->index }}</td>
                                    <td class="fw-bold">{{ $b['nama'] }}</td>
                                    <td>
                                        <span class="badge bg-light text-dark border">
                                            {{ $b['kategori'] == 'sekali_pakai' ? 'Sekali Pakai' : 'Berulang' }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark border">
                                            {{ ucfirst($b['jenis']) }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark border">
                                            {{ ucfirst($b['lokasi_simpan']) }}
                                        </span>
                                    </td>
                                    <td>{{ $b['satuan'] }}</td>
                                    <td class="text-end fw-bold">
                                        {{ number_format($b['stok'], 2) }}
                                    </td>
                                    <td>
                                        @if($b['stok'] <= 0)
                                            <span class="badge bg-danger">🔴 Habis</span>
                                        @elseif($b['stok'] < 10)
                                            <span class="badge bg-warning text-dark">🟡 Rendah</span>
                                        @else
                                            <span class="badge bg-success">🟢 Aman</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('laporan-jejak.detail', $b['id']) }}"
                                            class="btn btn-sm btn-primary rounded-3">
                                            👁 Lihat Jejak
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center py-4 text-muted">
                                        @if($search)
                                            Tidak ada bahan yang cocok dengan pencarian "{{ $search }}"
                                        @else
                                            Belum ada data bahan aktif
                                        @endif
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($bahan->lastPage() > 1)
                    <div class="mt-3 d-flex justify-content-center gap-2">
                        @if($bahan->onFirstPage())
                            <span class="btn btn-sm btn-secondary" disabled>← Prev</span>
                        @else
                            <a href="{{ $bahan->appends(['search' => $search])->previousPageUrl() }}" class="btn btn-sm btn-primary">← Prev</a>
                        @endif

                        @for($i = 1; $i <= $bahan->lastPage(); $i++)
                            <a href="{{ $bahan->url($i) . ($search ? '&search=' . urlencode($search) : '') }}"
                                class="btn btn-sm {{ $bahan->currentPage() == $i ? 'btn-success' : 'btn-outline-primary' }}">
                                {{ $i }}
                            </a>
                        @endfor

                        @if($bahan->hasMorePages())
                            <a href="{{ $bahan->appends(['search' => $search])->nextPageUrl() }}" class="btn btn-sm btn-primary">Next →</a>
                        @else
                            <span class="btn btn-sm btn-secondary" disabled>Next →</span>
                        @endif
                    </div>
                @endif

                <div class="text-muted small mt-2">
                    Menampilkan {{ $bahan->firstItem() ?? 0 }} - {{ $bahan->lastItem() ?? 0 }}
                    dari {{ $bahan->total() }} bahan
                </div>
            </div>
        </div>
    </div>

    <style>
        .table-modern th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
            color: white !important;
            font-weight: 600;
        }
    </style>
@endsection