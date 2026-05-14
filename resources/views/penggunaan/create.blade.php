@extends('layouts.app')

@section('content')
    <div class="container-fluid py-4">
        <h3 class="fw-bold mb-4">
            @if(isset($defaultJenis))
                @if($defaultJenis === 'kitchen')
                    🍳 Input Penggunaan - Kitchen
                @elseif($defaultJenis === 'pemorsian')
                    🍱 Input Penggunaan - Pemorsian
                @elseif($defaultJenis === 'racik')
                    🥕 Input Penggunaan - Racik
                @else
                    🍳 Input Penggunaan Bahan
                @endif
            @else
                🍳 Input Penggunaan Bahan
            @endif
        </h3>

        {{-- Info Box untuk clarity --}}
        @if(isset($defaultJenis))
            <div class="alert alert-info rounded-3 mb-4">
                <strong>ℹ️ Mode:</strong> 
                @if($defaultJenis === 'kitchen')
                    🍳 <strong>Kitchen (Masak)</strong> - Bahan dari tahap Racik akan diproses/dimasak
                @elseif($defaultJenis === 'pemorsian')
                    🍱 <strong>Pemorsian (Bagi Porsi)</strong> - Bahan siap santap dibagi ke wadah/porsi
                @elseif($defaultJenis === 'racik')
                    🥕 <strong>Racik (Persiapan)</strong> - Sortir, cuci, potong bahan baku
                @endif
                
                @if(isset($prefillDetails))
                    <br><small>✅ Data otomatis diambil dari tahap sebelumnya. Silakan sesuaikan jumlah jika perlu.</small>
                @endif
            </div>
        @endif

        @if(isset($defaultJenis) && $defaultJenis === 'kitchen')
    <div class="alert alert-warning rounded-3 mb-4">
        <strong>⚠️ Catatan Penting:</strong>
        <ul class="mb-0 mt-2">
            <li>Bahan yang muncul di sini adalah hasil dari tahap <strong>Racik</strong></li>
            <li><strong>Stok yang terlihat</strong> adalah stok saat ini (setelah Racik)</li>
            <li>Silakan <strong>input jumlah yang benar-benar dipakai untuk masak</strong></li>
            <li>Contoh: Di Racik ayam 5kg, tapi setelah dipotong yang dipakai masak cuma 4.5kg → Input 4.5kg</li>
        </ul>
    </div>
@elseif(isset($defaultJenis) && $defaultJenis === 'pemorsian')
    <div class="alert alert-warning rounded-3 mb-4">
        <strong>⚠️ Catatan Penting:</strong>
        <ul class="mb-0 mt-2">
            <li>Bahan yang muncul adalah hasil dari tahap sebelumnya (Racik atau Kitchen)</li>
            <li><strong>Input jumlah yang dibagi ke porsi/wadah makan</strong></li>
            <li>Contoh: Nasi hasil masak 10kg, yang dibagi ke porsi cuma 9kg (1kg sisa) → Input 9kg</li>
        </ul>
    </div>
@endif
        {{-- TAMPILKAN ERROR VALIDASI --}}
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                <h5 class="alert-heading">⚠️ Ada kesalahan input:</h5>
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- TAMPILKAN ERROR DARI CONTROLLER --}}
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- TAMPILKAN SUCCESS --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <form action="{{ route('penggunaan.store') }}" method="POST">
            @csrf

            <!-- Header -->
            <div class="card mb-4 shadow-sm rounded-4 border-0">
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="fw-bold">📅 Tanggal Penggunaan<span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_penggunaan" class="form-control form-control-lg rounded-3"
                                value="{{ $tanggalDefault ?? date('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="fw-bold">📋 Jenis Penggunaan <span class="text-danger">*</span></label>
                            {{-- Ganti value default dengan $defaultJenis --}}
                            <select name="jenis_penggunaan" class="form-select form-select-lg rounded-3" required>
                                <option value="">- Pilih Jenis -</option>
                                @foreach($jenisList as $key => $label)
                                    <option value="{{ $key }}" {{ (isset($defaultJenis) && $defaultJenis == $key) ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="fw-bold">🍱 Jumlah Porsi (Opsional)</label>
                            <input type="number" name="jumlah_porsi" class="form-control form-control-lg rounded-3"
                                placeholder="Contoh: 100" min="1">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabel Detail -->
            <div class="card shadow-sm rounded-4 border-0">
                <div class="card-body p-4">
                    <h5 class="mb-3">📦 Detail Bahan yang Digunakan</h5>

                    <div class="table-responsive">
                        <table class="table table-bordered align-middle" id="tabel-penggunaan">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 30%;">Bahan <span class="text-danger">*</span></th>
                                    <th style="width: 15%;">Stok Tersedia</th>
                                    <th style="width: 10%;">Satuan</th>
                                    <th style="width: 15%;">Jumlah Digunakan <span class="text-danger">*</span></th>
                                    <th style="width: 10%;">Jumlah Retur</th>
                                    <th style="width: 10%;">Netto</th>
                                    <th style="width: 10%;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <input type="text" list="bahan-datalist" class="form-control bahan-search rounded-3"
                                            placeholder="🔍 Ketik atau pilih bahan..." onchange="updateStokDanSatuan(this)"
                                            style="font-size: 1rem;">
                                        <input type="hidden" name="detail[0][master_bahan_id]" class="bahan-id-hidden">
                                    </td>
                                    </td>
                                    <td class="stok-tersedia text-muted">-</td>
                                    <td class="satuan-cell text-center">-</td>
                                    <td>
                                        <input type="number" step="0.01" name="detail[0][jumlah_digunakan]"
                                            class="form-control jumlah-input" required min="0.01"
                                            oninput="hitungNetto(this)" placeholder="0.00">
                                    </td>
                                    <td>
                                        <input type="number" step="0.01" name="detail[0][jumlah_retur]"
                                            class="form-control retur-input" value="0" min="0" oninput="hitungNetto(this)">
                                    </td>
                                    <td class="netto-cell fw-bold text-center">0.00</td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-danger btn-sm"
                                            onclick="hapusRow(this)">🗑️</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <button type="button" class="btn btn-outline-primary btn-sm mt-2" id="add-row">
                        ➕ Tambah Bahan
                    </button>
                </div>
            </div>

            <div class="d-flex gap-3 mt-4">
                <a href="{{ route('penggunaan.index') }}" class="btn btn-secondary px-4 py-2">❌ Batal</a>
                <button type="submit" class="btn btn-success px-4 py-2">💾 Simpan Penggunaan</button>
            </div>
        </form>
    </div>

    <script>
// ✅ FUNGSI GLOBAL (bisa dipanggil dari mana saja)
function updateStokDanSatuan(input) {
    let row = input.closest('tr');
    let inputValue = input.value.trim();
    let option = document.querySelector(`#bahan-datalist option[value="${inputValue}"]`);
    
    if (!option && inputValue.includes('(')) {
        let namaMurni = inputValue.split(' (')[0];
        option = document.querySelector(`#bahan-datalist option[data-nama-murni="${namaMurni}"]`);
    }
    
    if (option) {
        let stok = parseFloat(option.dataset.stok) || 0;
        let satuan = option.dataset.satuan || 'pcs';
        row.querySelector('.stok-tersedia').textContent = stok.toFixed(2) + ' ' + satuan;
        row.querySelector('.satuan-cell').textContent = satuan;
        row.querySelector('.bahan-id-hidden').value = option.dataset.id;
    } else {
        row.querySelector('.stok-tersedia').textContent = '-';
        row.querySelector('.satuan-cell').textContent = '-';
        row.querySelector('.bahan-id-hidden').value = '';
    }
}

function hitungNetto(input) {
    let row = input.closest('tr');
    let digunakan = parseFloat(row.querySelector('.jumlah-input').value) || 0;
    let retur = parseFloat(row.querySelector('.retur-input').value) || 0;
    let netto = digunakan - retur;
    row.querySelector('.netto-cell').textContent = netto.toFixed(2);
}

function hapusRow(btn) {
    if (confirm('Hapus baris ini?')) {
        btn.closest('tr').remove();
    }
}
window.hapusRow = hapusRow; // Agar bisa dipanggil dari inline onclick

// ✅ MAIN LOGIC: Jalankan setelah DOM ready
document.addEventListener('DOMContentLoaded', function () {
    let bahanData = @json($bahanJson ?? []);
    
    // Event listener untuk update stok
    document.getElementById('tabel-penggunaan')?.addEventListener('change', function (e) {
        if (e.target.classList.contains('bahan-search')) {
            updateStokDanSatuan(e.target);
        }
    });

    // Tambah row baru
    document.getElementById('add-row')?.addEventListener('click', function () {
        let index = document.querySelectorAll('#tabel-penggunaan tbody tr').length;
        let row = `
            <tr>
                <td>
                    <input type="text" list="bahan-datalist" 
                           class="form-control bahan-search rounded-3"
                           placeholder="🔍 Ketik atau pilih bahan..." 
                           onchange="updateStokDanSatuan(this)"
                           style="font-size: 1rem;">
                    <input type="hidden" name="detail[${index}][master_bahan_id]" class="bahan-id-hidden">
                </td>
                <td class="stok-tersedia text-muted">-</td>
                <td class="satuan-cell text-center">-</td>
                <td>
                    <input type="number" step="0.01" name="detail[${index}][jumlah_digunakan]" 
                           class="form-control jumlah-input" required min="0.01" 
                           oninput="hitungNetto(this)" placeholder="0.00">
                </td>
                <td>
                    <input type="number" step="0.01" name="detail[${index}][jumlah_retur]" 
                           class="form-control retur-input" value="0" min="0"
                           oninput="hitungNetto(this)">
                </td>
                <td class="netto-cell fw-bold text-center">0.00</td>
                <td class="text-center">
                    <button type="button" class="btn btn-danger btn-sm" onclick="hapusRow(this)">🗑️</button>
                </td>
            </tr>`;
        document.querySelector('#tabel-penggunaan tbody')?.insertAdjacentHTML('beforeend', row);
    });
});

// ✅ PREFILL LOGIC: Langsung eksekusi jika ada data
@if(isset($prefillDetails) && count($prefillDetails) > 0)
(function() {
    console.log('🔄 Prefill running...');
    
    // Hapus row default
    let firstRow = document.querySelector('#tabel-penggunaan tbody tr:first-child');
    if (firstRow) firstRow.remove();
    
    // Tambah row dari prefill
    @foreach($prefillDetails as $i => $d)
    (function() {
        let index = {{ $i }};
        let stokVal = {{ number_format($bahan->firstWhere('master_bahan_id', $d['master_bahan_id'])->stok_tersedia ?? 0, 2) }};
        let satuanVal = "{{ $d['satuan'] }}";
        let bahanNama = "{{ addslashes($d['nama_bahan']) }}";
        let jumlahUsed = {{ $d['jumlah_digunakan'] }};
        let jumlahRetur = {{ $d['jumlah_retur'] }};
        let netto = {{ number_format($d['jumlah_digunakan'] - $d['jumlah_retur'], 2) }};
        let masterBahanId = {{ $d['master_bahan_id'] }};
        
        let row = `
            <tr>
                <td>
                    <input type="text" list="bahan-datalist" 
                           class="form-control bahan-search rounded-3"
                           value="${bahanNama}"
                           onchange="updateStokDanSatuan(this)"
                           placeholder="🔍 Ketik atau pilih bahan...">
                    <input type="hidden" name="detail[${index}][master_bahan_id]" 
                           class="bahan-id-hidden" value="${masterBahanId}">
                </td>
                <td class="stok-tersedia text-muted">${stokVal} ${satuanVal}</td>
                <td class="satuan-cell text-center">${satuanVal}</td>
                <td>
                    <input type="number" step="0.01" name="detail[${index}][jumlah_digunakan]" 
                           class="form-control jumlah-input" required min="0.01" 
                           value="${jumlahUsed}"
                           oninput="hitungNetto(this)">
                </td>
                <td>
                    <input type="number" step="0.01" name="detail[${index}][jumlah_retur]" 
                           class="form-control retur-input" value="${jumlahRetur}" min="0"
                           oninput="hitungNetto(this)">
                </td>
                <td class="netto-cell fw-bold text-center">${netto}</td>
                <td class="text-center">
                    <button type="button" class="btn btn-danger btn-sm" onclick="hapusRow(this)">🗑️</button>
                </td>
            </tr>`;
        
        document.querySelector('#tabel-penggunaan tbody')?.insertAdjacentHTML('beforeend', row);
        console.log('✅ Row ' + index + ' added: ' + bahanNama);
    })();
    @endforeach
    
    // ✅ PENTING: Update stok & satuan untuk semua row yang di-prefill
    setTimeout(function() {
        document.querySelectorAll('#tabel-penggunaan tbody tr').forEach((row, idx) => {
            let input = row.querySelector('.bahan-search');
            let hiddenId = row.querySelector('.bahan-id-hidden');
            
            if (input && input.value && hiddenId && hiddenId.value) {
                // Stok & satuan sudah di-set di HTML, tapi pastikan konsisten
                console.log('✅ Validated row ' + idx + ': ' + input.value);
            }
        });
        console.log('🎯 Prefill complete!');
    }, 150);
})();
@endif
</script>

    <!-- DATALIST UNTUK BAHAN (Stok muncul di dropdown) -->
    <datalist id="bahan-datalist">
        @foreach($bahan as $b)
            @php
                $stok = number_format($b->stok_tersedia ?? 0, 2);
                $satuan = $b->satuan->nama_satuan ?? 'pcs';
                // Format: "Nama Bahan (Stok Satuan)" → muncul di dropdown
                $displayValue = $b->nama_bahan . ' (' . $stok . ' ' . $satuan . ')';
            @endphp
            <option value="{{ $displayValue }}" data-id="{{ $b->master_bahan_id }}" data-stok="{{ $b->stok_tersedia ?? 0 }}"
                data-satuan="{{ $satuan }}" data-nama-murni="{{ $b->nama_bahan }}">
        @endforeach
    </datalist>
@endsection