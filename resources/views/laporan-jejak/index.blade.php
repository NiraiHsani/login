@extends('layouts.app')

@section('content')
    <div class="container-fluid py-4">
        <h3 class="fw-bold mb-4">📊 Laporan Jejak Bahan</h3>

        <div class="card shadow-sm rounded-4 border-0">
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-modern table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Bahan</th>
                                <th>Kategori</th>
                                <th>Satuan</th>
                                <th class="text-end">Stok Akhir</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($bahan as $b)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td class="fw-bold">{{ $b['nama'] }}</td>
                                    <td>
                                        <span class="badge bg-light text-dark border">
                                            {{ ucfirst(str_replace('_', ' ', $b['kategori'] ?? 'makanan')) }}
                                        </span>
                                    </td>
                                    <td>{{ $b['satuan'] }}</td>
                                    <td class="text-end fw-bold">
                                        {{ number_format($b['stok'], 2) }}
                                    </td>
                                    <td>
                                        @if($b['stok'] < 0)
                                            <span class="badge bg-danger">🔴 Minus</span>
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
                                    <td colspan="7" class="text-center py-4 text-muted">
                                        Belum ada data bahan aktif
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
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