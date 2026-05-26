<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: 'Times New Roman', serif; font-size: 11px; margin: 20px; }
        .header { text-align: center; margin-bottom: 8px; position: relative; }
        .logo { position: absolute; left: 0; top: 0; width: 60px; }
        .doc-title { font-weight: bold; font-size: 13px; margin: 0; }
        .doc-info { position: absolute; right: 0; top: 0; font-size: 10px; text-align: right; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #000; padding: 3px 4px; text-align: center; vertical-align: middle; font-size: 10px; }
        th { background-color: #f0f0f0; }
        .text-left { text-align: left; padding-left: 5px; }
        
        .signature-section { margin-top: 35px; display: flex; justify-content: space-between; }
        .sign-box { width: 45%; text-align: center; }
        .sign-line { border-bottom: 1px solid #000; width: 80%; margin: 35px auto 4px; }
        .sign-name { font-weight: bold; }
        
        @page { margin: 15mm 10mm; size: A4 landscape; }
    </style>
</head>
<body>
    <div class="header">
        <img src="{{ public_path('assets/logo-yayasan.png') }}" class="logo" alt="Logo">
        <p class="doc-title">YAYASAN SURGA KITA ABADI<br>SPPG SIDANEGARA 3 CILACAP<br>FORM PENERIMAAN BAHAN BAKU</p>
        <div class="doc-info">
            No. Dokumen : {{ $docNumber ?? '05/FPBB/SIDANEGARA/' . now()->format('mY') }}<br>
            Revisi : -<br>
            Tanggal : {{ now()->translatedFormat('l, d F Y') }}
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th rowspan="2" style="width: 3%;">No</th>
                <th rowspan="2" style="width: 18%;">Jenis Bahan</th>
                <th colspan="2">QTY</th>
                <th colspan="2">Jumlah</th>
                <th colspan="2">Kondisi Bahan</th>
                <th colspan="2">Nota</th>
                <th rowspan="2" style="width: 12%;">Supplier</th>
                <th rowspan="2" style="width: 10%;">Penerima</th>
                <th rowspan="2" style="width: 8%;">KET</th>
            </tr>
            <tr>
                <th>Jumlah</th><th>Satuan</th>
                <th>Sesuai</th><th>Tidak</th>
                <th>Baik</th><th>Rusak</th>
                <th>Ada</th><th>Tidak</th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $i => $item)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td class="text-left">{{ $item['nama'] }}</td>
                <td>{{ number_format($item['qty'], $item['satuan'] == 'PCS' ? 0 : 2) }}</td>
                <td>{{ $item['satuan'] }}</td>
                <td>✓</td><td></td>
                <td>✓</td><td></td>
                <td>✓</td><td></td>
                <td>{{ $item['supplier'] }}</td>
                <td></td>
                <td>{{ $item['keterangan'] }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="signature-section">
        <div class="sign-box">
            Kepala SPPG Sidanegara 3
            <div class="sign-line"></div>
            <span class="sign-name">Nur Rochman</span>
        </div>
        <div class="sign-box">
            Logistik
            <div class="sign-line"></div>
            <span class="sign-name">Haris Wicaksono</span>
        </div>
    </div>
</body>
</html>