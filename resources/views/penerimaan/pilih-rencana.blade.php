@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-0">📦 Pilih Rencana untuk Penerimaan</h3>
        <a href="{{ route('penerimaan.index') }}" class="btn btn-secondary btn-sm rounded-3">
            ← Kembali ke Daftar Penerimaan
        </a>
    </div>

    @if($rencanaDisetujui->isEmpty())
        <div class="alert alert-warning rounded-3 shadow-sm text-center py-5">
            <i class="bi bi-clipboard-x d-block fs-1 mb-3 text-muted"></i>
            <h5>Tidak ada rencana yang menunggu penerimaan.</h5>
            <p class="text-muted">Silakan buat rencana baru atau tunggu approval pimpinan.</p>
        </div>
    @else
        {{-- CARD VERTIKAL - SATU KOLOM PENUH --}}
        <div class="row">
            @foreach($rencanaDisetujui as $rencana)
            <div class="col-12 mb-4">
                <div class="card shadow-sm border-0 rounded-4 h-100">
                    <div class="card-body p-4">
                        <div class="row align-items-center">
                            
                            {{-- KOLOM KIRI: Info Rencana --}}
                            <div class="col-lg-8">
                                {{-- Header: No. Nota & Status --}}
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div>
                                        <h4 class="card-title fw-bold mb-2 text-primary">
                                            {{ $rencana->no_nota }}
                                        </h4>
                                        <p class="text-muted mb-0">
                                            <i class="bi bi-calendar3 me-2"></i>
                                            <strong>{{ \Carbon\Carbon::parse($rencana->tanggal_mulai)->format('d M Y') }} </strong>
                                            <span class="mx-2 text-secondary"> s/d </span>
                                            <strong> {{ \Carbon\Carbon::parse($rencana->tanggal_selesai)->format('d M Y') }}</strong>
                                        </p>
                                    </div>
                                    <span class="badge bg-success rounded-pill px-3 py-2">
                                        ✅ {{ ucfirst($rencana->status) }}
                                    </span>
                                </div>

                                <hr class="my-3">

                                {{-- Detail Info dengan Grid --}}
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <div class="d-flex align-items-center p-3 bg-light rounded-3">
                                            <i class="bi bi-people fs-2 text-primary me-3"></i>
                                            <div>
                                                <small class="text-muted d-block">Jumlah Porsi</small>
                                                <strong class="fs-5">{{ number_format($rencana->jumlah_porsi) }} porsi</strong>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="d-flex align-items-center p-3 bg-light rounded-3">
                                            <i class="bi bi-box-seam fs-2 text-info me-3"></i>
                                            <div>
                                                <small class="text-muted d-block">Jumlah Bahan</small>
                                                <strong class="fs-5">{{ $rencana->details->count() }} item</strong>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="d-flex align-items-center p-3 bg-light rounded-3">
                                            <i class="bi bi-cash-stack fs-2 text-success me-3"></i>
                                            <div>
                                                <small class="text-muted d-block">Total Rencana</small>
                                                <strong class="fs-5 text-success">Rp {{ number_format($rencana->details->sum('subtotal'), 0, ',', '.') }}</strong>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- KOLOM KANAN: Tombol Aksi --}}
                            <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
                                <div class="d-grid gap-2">
                                    <a href="{{ route('penerimaan.create', $rencana->rencana_id) }}" 
                                       class="btn btn-success btn-lg rounded-3 py-3 fw-bold shadow-sm">
                                        <i class="bi bi-cart-plus me-2"></i>
                                        +Buat Penerimaan
                                    </a>
                                    <small class="text-muted">Klik untuk memvalidasi barang datang</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- PAGINATION --}}
        <div class="d-flex justify-content-center mt-4">
            {{ $rencanaDisetujui->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection