@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-0">📦 Pilih Rencana untuk Penerimaan</h3>
        <a href="{{ route('penerimaan.index') }}" class="btn btn-secondary btn-sm">← Kembali ke Penerimaan list</a>
    </div>

    @if($rencanaDisetujui->isEmpty())
        <div class="alert alert-warning text-center py-5">
            <i class="bi bi-clipboard-x d-block fs-1 mb-3"></i>
            <h5>Tidak ada rencana yang menunggu.</h5>
        </div>
    @else
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-modern table-hover align-middle mb-0">
                        <thead>
                            <tr style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                                <th class="ps-4" width="5%">No</th>
                                <th>No. Nota</th>
                                <th>Periode</th>
                                <th>Porsi</th>
                                <th>Item</th>
                                <th>Total Nilai</th>
                                <th class="text-center pe-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($rencanaDisetujui as $index => $rencana)
                            <tr>
                                <td class="ps-4 fw-bold">
                                    {{ $rencanaDisetujui->firstItem() + $index }}
                                </td>
                                <td class="ps-4">
                                    <strong class="text-primary">{{ $rencana->no_nota }}</strong>
                                </td>
                                <td>
                                    <small>
                                        {{ \Carbon\Carbon::parse($rencana->tanggal_mulai)->format('d M') }} 
                                        - {{ \Carbon\Carbon::parse($rencana->tanggal_selesai)->format('d M Y') }}
                                    </small>
                                </td>
                                <td><strong>{{ number_format($rencana->jumlah_porsi) }}</strong></td>
                                <td>{{ $rencana->details->count() }} item</td>
                                <td class="text-success fw-bold">
                                    Rp {{ number_format($rencana->details->sum('subtotal'), 0, ',', '.') }}
                                </td>
                                <td class="text-center pe-4">
                                    <a href="{{ route('penerimaan.create', $rencana->rencana_id) }}" 
                                       class="btn btn-success btn-sm rounded-3">
                                        <i class="bi bi-cart-plus me-1"></i>Buat
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- PAGINATION --}}
        <div class="mt-3">
            {{ $rencanaDisetujui->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection