@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <h3 class="fw-bold mb-4">📋 Form Penerimaan Bahan Baku (Harian)</h3>

    <div class="card shadow-sm rounded-4 border-0 mb-4">
        <div class="card-body p-4">
            <form action="{{ route('laporan-jejak.export-form-penerimaan') }}" method="GET" target="_blank" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label fw-bold">📅 Pilih Tanggal</label>
                    <input type="date" name="tanggal" class="form-control rounded-3" 
                           value="{{ request('tanggal') ?? now()->format('Y-m-d') }}" required>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-danger rounded-3">
                        📄 Download PDF Form Penerimaan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="alert alert-info">
        <strong>ℹ️ Informasi:</strong> 
        Form ini akan menampilkan <strong>semua bahan yang diterima</strong> pada tanggal yang dipilih, 
        sesuai dengan format resmi SPPG Sidanegara 3 Cilacap.
    </div>
</div>
@endsection