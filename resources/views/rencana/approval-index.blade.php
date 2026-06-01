@extends('layouts.app')
@section('page-title', 'Approval Pimpinan')
@section('breadcrumb', 'Pimpinan > Approval Rencana')

@section('content')
    <div class="card">
        <div class="title">✅ Daftar Rencana Menunggu Persetujuan</div>
        <a href="{{ route('rencana.index') }}" class="btn"> ← Kembali ke Data Akuntan</a>
        <br><br>

        @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div> @endif
        @if(session('warning'))
        <div class="alert alert-warning">{{ session('warning') }}</div> @endif

        {{-- SEARCH BAR --}}
        <div class="card mb-3">
            <div class="card-body">
                <form method="GET" action="{{ route('rencana.approval-index') }}" class="row g-3">
                    <div class="col-md-8">
                        <input type="text" name="search" class="form-control" value="{{ request('search') }}"
                            placeholder="🔍 Cari No. Nota atau Tanggal...">
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-primary">Cari</button>
                        <a href="{{ route('rencana.approval-index') }}" class="btn btn-secondary">Reset</a>
                    </div>
                </form>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-modern">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th>No. Nota</th>
                        <th>Periode</th>
                        <th>Porsi</th>
                        <th>Total Nilai</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rencana as $r)
                        <tr>
                            <td>{{ $rencana->firstItem() + $loop->index }}</td>
                            <td><strong>{{ $r->no_nota }}</strong></td>
                            <td>
                                {{ \Carbon\Carbon::parse($r->tanggal_mulai)->translatedFormat('d M Y, H:i') }} WIB
                            </td>
                            <td>{{ number_format($r->jumlah_porsi) }}</td>
                            <td>Rp {{ number_format($r->details->sum('subtotal'), 0, ',', '.') }}</td>
                            <td>
                                @if($r->status === 'menunggu')
                                    <span class="badge bg-warning text-dark">⏳ Menunggu</span>
                                @elseif($r->status === 'revisi')
                                    <span class="badge bg-danger">🔄 Perlu Revisi</span>
                                @else
                                    <span class="badge bg-success">✅ Disetujui</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('rencana.approval-detail', $r->rencana_id) }}" class="btn btn-sm btn-primary">
                                    👁 {{ $r->status === 'disetujui' ? 'Lihat' : 'Review' }}
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">🎉 Tidak ada data rencana</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION SIMPLE --}}
        @if($rencana->lastPage() > 1)
            <div class="mt-3 d-flex justify-content-center gap-2">
                {{-- Previous --}}
                @if($rencana->onFirstPage())
                    <span class="btn btn-sm btn-secondary" disabled>← Prev</span>
                @else
                    <a href="{{ $rencana->previousPageUrl() }}" class="btn btn-sm btn-primary">← Prev</a>
                @endif

                {{-- Page Numbers --}}
                @for($i = 1; $i <= $rencana->lastPage(); $i++)
                    <a href="{{ $rencana->url($i) }}"
                        class="btn btn-sm {{ $rencana->currentPage() == $i ? 'btn-success' : 'btn-outline-primary' }}">
                        {{ $i }}
                    </a>
                @endfor

                {{-- Next --}}
                @if($rencana->hasMorePages())
                    <a href="{{ $rencana->nextPageUrl() }}" class="btn btn-sm btn-primary">Next →</a>
                @else
                    <span class="btn btn-sm btn-secondary" disabled>Next →</span>
                @endif
            </div>
        @endif
    </div>
@endsection