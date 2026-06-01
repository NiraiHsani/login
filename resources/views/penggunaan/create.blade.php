@extends('layouts.app')

@section('content')
    <div class="container-fluid py-4">
        <h3 class="fw-bold mb-4">
            @if(isset($to_type))
                @if($to_type === 'kitchen')
                    🍳 Input Penggunaan - Kitchen
                @elseif($to_type === 'pemorsian')
                    🍱 Input Penggunaan - Pemorsian
                @elseif($to_type === 'racik')
                    🥕 Input Penggunaan - Racik
                @else
                    🍳 Input Penggunaan Bahan
                @endif
            @else
                🍳 Input Penggunaan Bahan
            @endif
        </h3>

        {{-- Info Box --}}
        <div class="alert alert-info rounded-3 mb-4">
            <strong>ℹ️ Mode:</strong> 
            @if(isset($to_type))
                @if($to_type === 'kitchen')
                    🍳 <strong>Kitchen (Masak)</strong> - Data dari tahap Racik (read-only)
                @elseif($to_type === 'pemorsian')
                    🍱 <strong>Pemorsian (Bagi Porsi)</strong> - Data dari tahap sebelumnya (read-only)
                @else
                    🥕 <strong>Racik (Persiapan)</strong> - Input bahan baku dari gudang
                @endif
            @else
                🍳 <strong>Input Penggunaan Bahan</strong> - Pilih jenis di atas
            @endif
        </div>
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
                                    <th style="width: 10%;">Keterangan</th>
                                    <th style="width: 10%;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                {{-- ✅ PREFILL ROWS (Read-Only dari tahap sebelumnya) --}}
                                @foreach($prefillDetails ?? [] as $i => $d)
                                <tr class="table-light">
                                    <td>
                                        {{-- Nama Bahan: Readonly --}}
                                        <input type="text" value="{{ $d['nama_bahan'] }}" 
                                            class="form-control form-control-sm" 
                                            readonly required style="background:#f8f9fa; font-weight:600; cursor:not-allowed;">
                                        <input type="hidden" name="detail[{{ $i }}][master_bahan_id]" value="{{ $d['master_bahan_id'] }}" required>
                                        <input type="hidden" name="detail[{{ $i }}][parent_detail_id]" value="{{ $d['parent_detail_id'] ?? '' }}" required>
                                        <small class="text-muted">🔗 Dari: {{ ucfirst($to_type ?? 'sebelumnya') }}</small>
                                    </td>
                                    <td class="text-center">
                                        {{-- Stok Tersedia: Tampilkan dari tahap sebelumnya --}}
                                        <span class="text-muted">{{ number_format($d['jumlah_digunakan'], 2) }}</span>
                                        <small class="text-muted d-block" style="font-size:9px;">{{ $d['satuan'] }}</small>
                                    </td>
                                    <td class="text-center">{{ $d['satuan'] }}</td>
                                    <td>
                                        {{-- Jumlah Digunakan: READ-ONLY --}}
                                        <input type="number" step="0.01" 
                                            name="detail[{{ $i }}][jumlah_digunakan]" 
                                            value="{{ $d['jumlah_digunakan'] }}"
                                            class="form-control form-control-sm" 
                                            readonly style="background:#f8f9fa; cursor:not-allowed;">
                                        <small class="text-muted" style="font-size:9px;">Dari tahap sebelumnya</small>
                                    </td>
                                    <td>
                                        {{-- Jumlah Retur: EDITABLE --}}
                                        <input type="number" step="0.01" 
                                            name="detail[{{ $i }}][jumlah_retur]" 
                                            value="{{ $d['jumlah_retur'] }}" 
                                            class="form-control form-control-sm"
                                            oninput="hitungNetto(this)">
                                        <small class="text-muted" style="font-size:9px;">
                                            💡 Satuan: {{ $d['satuan'] }}
                                        </small>
                                    </td>
                                    <td class="netto-cell fw-bold text-center">
                                        {{ number_format($d['jumlah_digunakan'] - $d['jumlah_retur'], 2) }}
                                    </td>
                                    <td>
                                        {{-- Keterangan: EDITABLE --}}
                                        <input type="text" name="detail[{{ $i }}][keterangan]" 
                                            value="{{ $d['keterangan'] }}" 
                                            class="form-control form-control-sm"
                                            placeholder="Opsional">
                                    </td>
                                    <td class="text-center">
                                        <span class="text-muted small">🔗</span>
                                    </td>
                                </tr>
                                @endforeach

                                {{-- ✅ ROW DEFAULT KOSONG (untuk input manual) --}}
                                <tr id="row-default">
                                    <td>
                                        <input type="text" list="bahan-datalist" 
                                            class="form-control bahan-search rounded-3"
                                            placeholder="🔍 Ketik atau pilih bahan..." 
                                            onchange="updateStokDanSatuan(this)"
                                            style="font-size: 1rem;">
                                        <input type="hidden" name="detail[{{ count($prefillDetails ?? []) }}][master_bahan_id]" class="bahan-id-hidden">
                                    </td>
                                    <td class="stok-tersedia text-muted">-</td>
                                    <td class="satuan-cell text-center">-</td>
                                    <td>
                                        <input type="number" step="0.01" name="detail[{{ count($prefillDetails ?? []) }}][jumlah_digunakan]"
                                            class="form-control jumlah-input" required min="0.01"
                                            oninput="hitungNetto(this)" placeholder="0.00">
                                    </td>
                                    <td>
                                        <input type="number" step="0.01" name="detail[{{ count($prefillDetails ?? []) }}][jumlah_retur]"
                                            class="form-control retur-input" value="0" min="0" oninput="hitungNetto(this)">
                                    </td>
                                    <td class="netto-cell fw-bold text-center">0.00</td>
                                    <td>
                                        <input type="text" name="detail[{{ count($prefillDetails ?? []) }}][keterangan]" 
                                            class="form-control form-control-sm"
                                            placeholder="Opsional">
                                    </td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-danger btn-sm" onclick="hapusRow(this)">🗑️</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    {{-- Setelah tabel --}}
                    <div class="mt-3 pt-3 border-top">
                        <button type="button" class="btn btn-outline-primary btn-sm" id="add-new-material">
                            ➕ Tambah Bahan Baru (Opsional)
                        </button>
                        <small class="text-muted d-block mt-1">
                        Gunakan jika ada bahan tambahan yang tidak berasal dari tahap sebelumnya.
                        </small>
                    </div>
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
            let digunakanInput = row.querySelector('[name*="jumlah_digunakan"]');
            let digunakan = parseFloat(digunakanInput?.value) || 0;
            let retur = parseFloat(input.value) || 0;
            let netto = digunakan - retur;
            
            // Update cell netto
            let nettoCell = row.querySelector('.netto-cell');
            if (nettoCell) {
                nettoCell.textContent = netto.toFixed(2);
            }
        }

        function hapusRow(btn) {
            if (confirm('Hapus baris ini?')) {
                btn.closest('tr').remove();
            }
        }
        window.hapusRow = hapusRow;

        // ✅ MAIN LOGIC: Jalankan setelah DOM ready
        document.addEventListener('DOMContentLoaded', function () {
            let bahanData = @json($bahanJson ?? []);
            
            // Event listener untuk update stok
            document.getElementById('tabel-penggunaan')?.addEventListener('change', function (e) {
                if (e.target.classList.contains('bahan-search')) {
                    updateStokDanSatuan(e.target);
                }
            });

            // Tambah row baru (bahan manual - opsional)
            document.getElementById('add-new-material')?.addEventListener('click', function () {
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
                        <td>
                            <input type="text" name="detail[${index}][keterangan]" class="form-control">
                        </td>
                        <td class="text-center">
                            <button type="button" class="btn btn-danger btn-sm" onclick="hapusRow(this)">🗑️</button>
                        </td>
                    </tr>`;
                document.querySelector('#tabel-penggunaan tbody')?.insertAdjacentHTML('beforeend', row);
            });
        });
    </script>

    <!-- DATALIST UNTUK BAHAN -->
    <datalist id="bahan-datalist">
        @foreach($bahan as $b)
            @php
                $stok = number_format($b->stok_tersedia ?? 0, 2);
                $satuan = $b->satuan->nama_satuan ?? 'pcs';
                $displayValue = $b->nama_bahan . ' (' . $stok . ' ' . $satuan . ')';
            @endphp
            <option value="{{ $displayValue }}" 
                    data-id="{{ $b->master_bahan_id }}" 
                    data-stok="{{ $b->stok_tersedia ?? 0 }}"
                    data-satuan="{{ $satuan }}" 
                    data-nama-murni="{{ $b->nama_bahan }}">
        @endforeach
    </datalist>
@endsection