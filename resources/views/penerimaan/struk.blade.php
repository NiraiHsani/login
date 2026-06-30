<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Struk Penerimaan - {{ $penerimaan->nomor_nota }}</title>
    <style>
        @page { margin: 0; size: 80mm auto; }
        body {
            width: 72mm;
            margin: 0 auto;
            padding: 8mm 4mm;
            font-family: 'Courier New', Courier, monospace;
            font-size: 10px;
            line-height: 1.3;
            color: #000;
        }
        .header { text-align: center; margin-bottom: 6px; }
        .header h2 { margin: 0; font-size: 13px; text-transform: uppercase; }
        .header p { margin: 2px 0; font-size: 9px; }
        .divider { border-top: 1px dashed #000; margin: 6px 0; }
        .divider-solid { border-top: 1px solid #000; margin: 6px 0; }
        .row { display: flex; justify-content: space-between; }
        .row span:last-child { text-align: right; }
        table { width: 100%; border-collapse: collapse; font-size: 9px; }
        th, td { padding: 2px 0; }
        th { border-bottom: 1px dashed #000; text-align: left; }
        td.num { text-align: right; }
        td.amt { text-align: right; }
        .total-row td { font-weight: bold; border-top: 1px solid #000; padding-top: 4px; }
        .footer { text-align: center; margin-top: 10px; font-size: 9px; }
        .footer p { margin: 2px 0; }
        @media print {
            body { margin: 0; padding: 4mm; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="no-print" style="text-align:center; margin-bottom:10px;">
        <button onclick="window.print()" style="padding:8px 20px; font-size:12px; cursor:pointer;">🖨️ Cetak Struk</button>
        <button onclick="window.close()" style="padding:8px 20px; font-size:12px; cursor:pointer;">✕ Tutup</button>
    </div>

    <div class="header">
        <h2>SILOGIN</h2>
        <p>Sistem Informasi Logistik</p>
        <p>SPPG Argosari Sidanegara</p>
    </div>

    <div class="divider-solid"></div>

    <div class="row"><span>No. Nota</span><span>{{ $penerimaan->nomor_nota }}</span></div>
    <div class="row"><span>Tanggal</span><span>{{ \Carbon\Carbon::parse($penerimaan->tanggal_penerimaan)->format('d/m/Y H:i') }} WIB</span></div>
    <div class="row"><span>Status</span><span>{{ ucfirst($penerimaan->status) }}</span></div>

    <div class="divider"></div>

    <table>
        <thead>
            <tr>
                <th style="width:5%">#</th>
                <th style="width:38%">Bahan</th>
                <th style="width:17%" class="num">Qty</th>
                <th style="width:20%" class="amt">Harga</th>
                <th style="width:20%" class="amt">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($penerimaan->details as $d)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $d->bahan->nama_bahan }}</td>
                <td class="num">{{ number_format($d->jumlah_datang, 1) }}</td>
                <td class="amt">{{ number_format($d->harga_satuan, 0, ',', '.') }}</td>
                <td class="amt">{{ number_format($d->harga_satuan * $d->jumlah_datang, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="divider"></div>

    <div class="row" style="font-weight:bold; font-size:11px;">
        <span>TOTAL</span>
        <span>Rp {{ number_format($penerimaan->details->sum(fn($d) => $d->harga_satuan * $d->jumlah_datang), 0, ',', '.') }}</span>
    </div>

    <div class="divider-solid"></div>

    <div class="row"><span>Supplier</span><span>
        @php
            $suppliers = $penerimaan->details->pluck('supplier.nama_supplier')->unique()->filter();
        @endphp
        {{ $suppliers->count() == 1 ? $suppliers->first() : $suppliers->count() . ' Supplier' }}
    </span></div>
    <div class="row"><span>Penerima</span><span>{{ $penerimaan->user->nama ?? '-' }}</span></div>

    <div class="divider"></div>

    <div style="font-size:8px;">
        @php $fotos = $penerimaan->foto_nota_array; @endphp
        @if(!empty($fotos))
            <div>📷 Foto Nota: {{ count($fotos) }} file</div>
        @endif
        @php
            $adaRusak = $penerimaan->details->sum('jumlah_rusak');
        @endphp
        @if($adaRusak > 0)
            <div>⚠️ Barang rusak: {{ number_format($adaRusak, 1) }} unit</div>
        @endif
    </div>

    <div class="footer">
        <p>— Terima Kasih —</p>
        <p>Barang yang sudah diterima<br>tidak dapat dikembalikan</p>
        <p style="font-size:8px; margin-top:6px;">{{ now()->format('d/m/Y H:i') }}</p>
    </div>

    <script>
        window.onload = function() { window.print(); };
    </script>
</body>
</html>
