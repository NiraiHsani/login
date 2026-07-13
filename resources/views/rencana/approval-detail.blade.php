@extends('layouts.app')
@section('page-title', 'Review Rencana')
@section('breadcrumb', 'Pimpinan > Review')

@section('content')
<div class="card card-modern">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>📋 Review: {{ $rencana->no_nota }}</span>
        <a href="{{ route('rencana.approval-index') }}" class="btn btn-secondary btn-sm">← Kembali</a>
    </div>
    <div class="card-body">

    {{-- TAMPILKAN STATUS --}}
    <div class="alert 
        @if($rencana->status === 'disetujui') alert-success 
        @elseif($rencana->status === 'revisi') alert-danger 
        @else alert-warning 
        @endif">
        <strong>Status:</strong> 
        @if($rencana->status === 'disetujui')
            ✅ Disetujui pada {{ \Carbon\Carbon::parse($rencana->approved_at)->translatedFormat('d M Y, H:i') }} WIB
        @elseif($rencana->status === 'revisi')
            🔄 Perlu Revisi
        @else
            ⏳ Menunggu Approval
        @endif
    </div>

    {{-- TAMPILKAN CATATAN REVISI JIKA ADA --}}
    @if($rencana->status === 'revisi' && $rencana->catatan_approval)
        <div class="alert alert-danger">
            <strong>📋 Catatan Pimpinan:</strong>
            <p class="mb-0">{{ $rencana->catatan_approval }}</p>
        </div>
    @endif

    <div class="row g-3 mb-4 p-3 bg-light rounded">
        <div class="col-md-3"><strong>Periode:</strong> {{ \Carbon\Carbon::parse($rencana->tanggal_mulai)->translatedFormat('d M Y, H:i') }} WIB s/d {{ \Carbon\Carbon::parse($rencana->tanggal_selesai)->translatedFormat('d M Y, H:i') }} WIB</div>
        <div class="col-md-3"><strong>Porsi:</strong> {{ number_format($rencana->jumlah_porsi) }}</div>
        <div class="col-md-3"><strong>Total:</strong> Rp {{ number_format($rencana->details->sum('subtotal'), 0, ',', '.') }}</div>
        <div class="col-md-3"><strong>Item:</strong> {{ $rencana->details->count() }} bahan</div>
    </div>

    <table class="table table-bordered mb-4">
        <thead class="table-light">
            <tr><th width="28%">Bahan</th><th width="20%">Supplier</th><th width="12%">Qty</th><th width="12%">Satuan</th><th width="14%">Harga</th><th width="14%">Subtotal</th></tr>
        </thead>
        <tbody>
            @foreach($rencana->details as $d)
                <tr>
                    <td>{{ $d->bahan->nama_bahan }}</td>
                    <td>{{ $d->supplier->nama_supplier }}</td>
                    <td>{{ number_format($d->jumlah_rencana, 2) }}</td>
                    <td>{{ $d->satuan->nama_satuan }}</td>
                    <td>Rp {{ number_format($d->harga, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($d->subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- FORM APPROVAL (HANYA MUNCUL JIKA BELUM DISETUJUI) --}}
    @if($rencana->status !== 'disetujui')
        <form action="{{ route('rencana.approval-process', $rencana->rencana_id) }}" method="POST">
            @csrf @method('PUT')
            
            <div class="mb-3">
                <label class="form-label fw-bold">📝 Catatan Pimpinan <span class="text-danger" id="catatan-star">*</span></label>
                <textarea name="catatan" id="catatan" class="form-control" rows="3" 
                    placeholder="Isi catatan jika merevisi. Kosongkan jika menyetujui."></textarea>
                <small class="text-muted">Wajib diisi jika memilih "Kembalikan Revisi"</small>
            </div>

            <div class="d-flex gap-3">
                <button type="submit" name="action" value="setujui" class="btn btn-success btn-lg px-4" onclick="return confirm('✅ Yakin SETUJUI rencana ini?')">
                    ✅ SETUJUI
                </button>
                <button type="submit" name="action" value="revisi" class="btn btn-warning btn-lg px-4" onclick="return checkCatatan()">
                    🔄 KEMBALIKAN REVISI
                </button>
                <a href="{{ route('rencana.approval-index') }}" class="btn btn-secondary btn-lg px-4">❌ Batal</a>
            </div>
        </form>
    @else
        {{-- SUDAH DISETUJUI - TIDAK PERLU FORM --}}
        <div class="alert alert-info">
            ℹ️ Rencana ini sudah disetujui dan tidak dapat diubah.
        </div>
    @endif
        </div>
</div>

<script>
function checkCatatan() {
    let textarea = document.getElementById('catatan');
    let catatan = textarea.value.trim();
    
    if (catatan === '' || catatan.length === 0) {
        alert('⚠️ CATATAN WAJIB diisi jika mengembalikan revisi!');
        textarea.focus();
        textarea.style.borderColor = 'red';
        return false;
    }
    
    let yakin = confirm('🔄 Yakin mengembalikan rencana untuk direvisi?\n\nCatatan: ' + catatan);
    
    if (yakin) {
        textarea.style.borderColor = '';
        return true;
    }
    
    return false;
}
</script>
@endsection