@extends('layouts.app')

@section('content')
    <div class="content">
        {{-- HEADER --}}
        <div class="card mb-3">
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
                <div>
                    <div style="font-size:18px; font-weight:600;">📦 Detail Penerimaan</div>
                    <div style="font-size:13px; color:#888;">
                        {{ \Carbon\Carbon::parse($penerimaan->tanggal_penerimaan)->translatedFormat('d F Y H:i') }} WIB
                    </div>
                </div>

                {{-- Status Badge --}}
                @php
                    $badge = match ($penerimaan->status) {
                        'menunggu' => ['bg' => '#f1c40f', 'text' => '⏳ Menunggu'],
                        'dicek' => ['bg' => '#3498db', 'text' => '✓ Dicek'],
                        'diterima' => ['bg' => '#2ecc71', 'text' => '✅ Diterima'],
                        default => ['bg' => '#95a5a6', 'text' => ucfirst($penerimaan->status)]
                    };
                @endphp
                <span
                    style="background:{{ $badge['bg'] }}; color:white; padding:6px 14px; border-radius:999px; font-size:13px; font-weight:500;">
                    {{ $badge['text'] }}
                </span>
            </div>
        </div>

        {{-- INFO CARD --}}
        <div class="card mb-3">
            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(200px, 1fr)); gap:20px;">
                <div>
                    <div style="font-size:12px; color:#888;">🧾 Nomor Nota</div>
                    <div style="font-weight:600;">{{ $penerimaan->nomor_nota ?? '-' }}</div>
                </div>
                <div>
                    <div style="font-size:12px; color:#888;">📅 Tanggal Terima</div>
                    <div style="font-weight:600;">
                        {{ \Carbon\Carbon::parse($penerimaan->tanggal_penerimaan)->format('d/m/Y H:i') }} WIB
                    </div>
                </div>
                <div>
                    <div style="font-size:12px; color:#888;">🏪 Supplier</div>
                    <div style="font-weight:600;">
                        @php
                            $suppliers = $penerimaan->details->pluck('supplier.nama_supplier')->unique()->filter();
                        @endphp
                        {{ $suppliers->count() == 1 ? $suppliers->first() : $suppliers->count() . ' Supplier' }}
                    </div>
                </div>
            </div>
        </div>

        {{-- FOTO NOTA (Jika Ada) --}}
        @php
            $fotosNota = $penerimaan->foto_nota_array;
        @endphp

        @if(!empty($fotosNota))
            <div class="card mb-3">
                <div style="font-weight:600; margin-bottom:10px;">
                    📷 Foto Nota ({{ count($fotosNota) }} file)
                </div>
                <div style="display:flex; gap:10px; flex-wrap:wrap;">
                    @foreach($fotosNota as $foto)
                        @if($foto)
                            <img src="{{ asset('storage/' . $foto) }}"
                                onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22120%22 height=%22120%22%3E%3Crect fill=%22%23ddd%22 width=%22120%22 height=%22120%22/%3E%3Ctext fill=%22%23999%22 x=%2250%%22 y=%2250%%22 text-anchor=%22middle%22 dy=%22.3em%22%3EGagal load%3C/text%3E%3C/svg%3E';"
                                style="width:120px; height:120px; object-fit:cover; border-radius:8px; cursor:pointer; border:2px solid #eee;"
                                onclick="window.open(this.src, '_blank')">
                        @endif
                    @endforeach
                </div>
            </div>
        @endif

        {{-- TABEL DETAIL BARANG --}}
        <div class="card">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
                <div style="font-weight:600;">📦 Detail Barang ({{ $penerimaan->details->count() }} item)</div>

                {{-- Tombol Edit (Hanya untuk Logistik & jika status memungkinkan) --}}
                @if(session('role') === 'logistik' && in_array($penerimaan->status, ['menunggu', 'dicek']))
                    <a href="{{ route('penerimaan.edit', $penerimaan->penerimaan_id) }}"
                        class="btn btn-outline-primary btn-sm rounded-3">
                        ✏️ Edit
                    </a>
                @endif
            </div>

            <div style="overflow-x:auto;">
                <table class="table-modern">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Bahan</th>
                            <th>Supplier</th>
                            <th>Satuan</th>
                            <th>Datang</th>
                            <th>Baik</th>
                            <th>Rusak</th>
                            <th>Harga Satuan</th>
                            <th>Subtotal</th>
                            <th>Foto Baik</th>
                            <th>Foto Rusak</th>
                            <th>Foto Timbangan</th>
                            <th>Keterangan</th>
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
    <!-- Di show.blade.php, bagian action buttons -->
    <div style="display:flex; gap:10px; margin-top:20px;">
        <a href="{{ route('penerimaan.index') }}" class="btn btn-secondary">← Kembali</a>

        @if(session('role') === 'logistik' && $penerimaan->status == 'selesai')
            <a href="{{ route('penggunaan.create', $penerimaan->penerimaan_id) }}"
                class="btn btn-outline-primary">
                🍳 Buat Penggunaan dari Penerimaan Ini
            </a>
        @endif

        <a href="{{ route('penerimaan.struk', $penerimaan->penerimaan_id) }}" class="btn btn-outline-dark" target="_blank">🧾 Struk</a>
        <a href="{{ route('penerimaan.export-laporan', $penerimaan->penerimaan_id) }}" class="btn btn-success">📄 Laporan Word</a>
    </div>
    </div>
@endsection