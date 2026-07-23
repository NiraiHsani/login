@extends('layouts.app')

@section('content')
    <div class="card card-modern">
        <div class="card-header">📦 Detail Penerimaan</div>
        <div class="card-body">

        {{-- Status & Date --}}
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <div style="font-size:13px; color:var(--text-secondary);">
                {{ \Carbon\Carbon::parse($penerimaan->tanggal_penerimaan)->translatedFormat('d F Y H:i') }} WIB
            </div>
            @php
                $badge = match ($penerimaan->status) {
                    'menunggu' => ['bg' => '#fef3c7', 'text' => '⏳ Menunggu', 'textColor' => '#92400e'],
                    'dicek' => ['bg' => '#dbeafe', 'text' => '✓ Dicek', 'textColor' => '#1e40af'],
                    'diterima' => ['bg' => '#d1fae5', 'text' => '✅ Diterima', 'textColor' => '#065f46'],
                    default => ['bg' => '#e5e7eb', 'text' => ucfirst($penerimaan->status), 'textColor' => '#374151']
                };
            @endphp
            <span class="badge-modern" style="background:{{ $badge['bg'] }}; color:{{ $badge['textColor'] }};">
                {{ $badge['text'] }}
            </span>
        </div>

        {{-- INFO GRID --}}
        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <div style="font-size:12px; color:var(--text-secondary);">🧾 Nomor Nota</div>
                <div style="font-weight:600;">{{ $penerimaan->nomor_nota ?? '-' }}</div>
            </div>
            <div class="col-md-4">
                <div style="font-size:12px; color:var(--text-secondary);">📅 Tanggal Terima</div>
                <div style="font-weight:600;">
                    {{ \Carbon\Carbon::parse($penerimaan->tanggal_penerimaan)->format('d/m/Y H:i') }} WIB
                </div>
            </div>
            <div class="col-md-4">
                <div style="font-size:12px; color:var(--text-secondary);">🏪 Supplier</div>
                <div style="font-weight:600;">
                    @php
                        $suppliers = $penerimaan->details->pluck('supplier.nama_supplier')->unique()->filter();
                    @endphp
                    {{ $suppliers->count() == 1 ? $suppliers->first() : $suppliers->count() . ' Supplier' }}
                </div>
            </div>
        </div>

        {{-- FOTO NOTA (Jika Ada) --}}
        @php
            $fotosNota = $penerimaan->foto_nota_array;
        @endphp

        @if(!empty($fotosNota))
            <div class="card-modern mb-3">
                <div class="card-header">📷 Foto Nota ({{ count($fotosNota) }} file)</div>
                <div class="card-body">
                    <div class="d-flex gap-2 flex-wrap">
                        @foreach($fotosNota as $foto)
                            @if($foto)
                                <img src="{{ asset('storage/' . $foto) }}"
                                    onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22120%22 height=%22120%22%3E%3Crect fill=%22%23ddd%22 width=%22120%22 height=%22120%22/%3E%3Ctext fill=%22%23999%22 x=%2250%%22 y=%2250%%22 text-anchor=%22middle%22 dy=%22.3em%22%3EGagal load%3C/text%3E%3C/svg%3E';"
                                    style="width:120px; height:120px; object-fit:cover; border-radius:8px; cursor:pointer; border:2px solid var(--border);"
                                    onclick="window.open(this.src, '_blank')">
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

        {{-- TABEL DETAIL BARANG --}}
        <div class="card-modern">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>📦 Detail Barang ({{ $penerimaan->details->count() }} item)</span>
                @if(session('role') === 'logistik' && in_array($penerimaan->status, ['menunggu', 'dicek']))
                    <a href="{{ route('penerimaan.edit', $penerimaan->penerimaan_id) }}" class="btn btn-outline-primary btn-sm">✏️ Edit</a>
                @endif
            </div>
            <div class="card-body">
            <div class="table-responsive">
                <table class="table table-modern">
                    <thead>
                            <tr>
                                <th class="text-center" style="min-width:50px;">No</th>
                                <th style="min-width:180px;">Bahan</th>
                                <th style="min-width:120px;">Supplier</th>
                                <th class="text-center" style="min-width:70px;">Satuan</th>
                                <th class="text-center" style="min-width:90px;">Datang</th>
                                <th class="text-center" style="min-width:90px;">Baik</th>
                                <th class="text-center" style="min-width:90px;">Rusak</th>
                                <th style="min-width:130px;">Harga Satuan</th>
                                <th style="min-width:130px;">Subtotal</th>
                                <th style="min-width:100px;">Foto Baik</th>
                                <th style="min-width:100px;">Foto Rusak</th>
                                <th style="min-width:100px;">Foto Timbangan</th>
                                <th style="min-width:120px;">Keterangan</th>
                            </tr>
                    </thead>
                    <tbody>
                        @foreach($penerimaan->details as $d)
                            <tr style="{{ $d->jumlah_rusak > 0 ? 'background:#fff5f5;' : '' }}">
                                <td class="text-center fw-bold">{{ $loop->iteration }}</td>
                                <td><strong>{{ $d->bahan->nama_bahan }}</strong></td>
                                <td>{{ $d->supplier->nama_supplier ?? '-' }}</td>
                                <td>{{ $d->bahan->satuan->nama_satuan ?? '-' }}</td>
                                <td>{{ number_format($d->jumlah_datang, 2) }}</td>
                                <td style="color:#27ae60; font-weight:500;">{{ number_format($d->jumlah_baik, 2) }}</td>
                                <td style="color:#e74c3c; font-weight:500;">{{ number_format($d->jumlah_rusak, 2) }}</td>
                                <td>Rp {{ number_format($d->harga_satuan, 0, ',', '.') }}</td>
                                <td class="fw-bold">Rp {{ number_format($d->harga_satuan * $d->jumlah_datang, 0, ',', '.') }}
                                </td>
                                <td class="text-center">
                                    @if($d->foto_baik)
                                        <div style="display:flex; gap:5px;">
                                            @if($d->foto_baik)
                                                <img src="{{ asset('storage/' . $d->foto_baik) }}"
                                                    style="width:40px; height:40px; object-fit:cover; border-radius:4px; cursor:pointer;"
                                                    title="Foto Baik" onclick="window.open(this.src, '_blank')">
                                            @endif
                                        </div>
                                    @else
                                        <span style="color:#ccc;">Tidak Ada</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($d->foto_rusak)
                                        <div style="display:flex; gap:5px;">
                                            @if($d->foto_rusak)
                                                <img src="{{ asset('storage/' . $d->foto_rusak) }}"
                                                    style="width:40px; height:40px; object-fit:cover; border-radius:4px; cursor:pointer;"
                                                    title="Foto Rusak" onclick="window.open(this.src, '_blank')">
                                            @endif
                                        </div>
                                    @else
                                        <span style="color:#ccc;">Tidak Ada</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($d->foto_timbangan)
                                        <img src="{{ asset('storage/' . $d->foto_timbangan) }}"
                                            style="width:40px; height:40px; object-fit:cover; border-radius:4px; cursor:pointer;"
                                            title="Foto Timbangan" onclick="window.open(this.src, '_blank')">
                                    @else
                                        <span style="color:#ccc;">Tidak Ada</span>
                                    @endif
                                </td>
                                <td>{{ $d->keterangan ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    {{-- FOOTER TOTAL --}}
                    <tfoot style="background:#f8f9fa; font-weight:600;">
                        <tr>
                            <td colspan="8" style="text-align:right;">TOTAL:</td>
                            <td class="text-success">
                                Rp
                                {{ number_format($penerimaan->details->sum(fn($d) => $d->harga_satuan * $d->jumlah_datang), 0, ',', '.') }}
                            </td>
                            <td colspan="4"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <div class="d-flex gap-2 mt-3 flex-wrap">
        <a href="{{ route('penerimaan.index') }}" class="btn btn-secondary">← Kembali</a>

        @if(session('role') === 'logistik' && $penerimaan->status == 'selesai')
            <a href="{{ route('penggunaan.create', $penerimaan->penerimaan_id) }}" class="btn btn-outline-primary">🍳 Buat Penggunaan</a>
        @endif

        <a href="{{ route('penerimaan.struk', $penerimaan->penerimaan_id) }}" class="btn btn-outline-dark" target="_blank">🧾 Struk</a>
        <a href="{{ route('penerimaan.export-laporan', $penerimaan->penerimaan_id) }}" class="btn btn-success">📄 Laporan Word</a>
    </div>
        </div>
    </div>
@endsection