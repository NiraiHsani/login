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
                </ul>
            </div>
        @elseif(isset($defaultJenis) && $defaultJenis === 'pemorsian')
            <div class="alert alert-warning rounded-3 mb-4">
                <strong>⚠️ Catatan Penting:</strong>
                <ul class="mb-0 mt-2">
                    <li>Bahan yang muncul adalah hasil dari tahap sebelumnya</li>
                    <li><strong>Input jumlah yang dibagi ke porsi</strong></li>
                </ul>
            </div>
        @endif

        {{-- ERROR & SUCCESS ALERTS --}}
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

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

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
                            <input type="datetime-local" name="tanggal_penggunaan" class="form-control form-control-lg rounded-3"
                                value="{{ $tanggalDefault ?? date('Y-m-d') }}" required
                                oninvalid="this.setCustomValidity('Tanggal wajib diisi')"
                                oninput="this.setCustomValidity('')">
                        </div>
                        <div class="col-md-4">
                            <label class="fw-bold">📋 Jenis Penggunaan <span class="text-danger">*</span></label>
                            {{-- DISABLED jika sudah ada defaultJenis (artinya dari tahap sebelumnya) --}}
                            <select name="jenis_penggunaan" class="form-select form-select-lg rounded-3" required
                                {{ isset($defaultJenis) ? 'disabled' : '' }}
                                oninvalid="this.setCustomValidity('Jenis penggunaan wajib dipilih')"
                                oninput="this.setCustomValidity('')">
                                <option value="">- Pilih Jenis -</option>
                                @foreach($jenisList as $key => $label)
                                    <option value="{{ $key }}" 
                                        {{ (isset($defaultJenis) && $defaultJenis == $key) ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            @if(isset($defaultJenis))
                                <input type="hidden" name="jenis_penggunaan" value="{{ $defaultJenis }}">
                                <small class="text-muted">🔒 Tahap ini sudah ditentukan dari alur</small>
                            @endif
                        </div>
                        <div class="col-md-4">
                            <label class="fw-bold">🍱 Jumlah Porsi</label>
                            <input type="number" name="jumlah_porsi" class="form-control form-control-lg rounded-3"
                                placeholder="Contoh: 100" min="1"
                                value="{{ old('jumlah_porsi', $prefillJumlahPorsi ?? '') }}"
                                @if(isset($prefillJumlahPorsi) && $prefillJumlahPorsi) readonly style="background:#f8f9fa;" @endif>
                            @if(isset($prefillJumlahPorsi) && $prefillJumlahPorsi)
                                <small class="text-muted">🔗 Dari tahap sebelumnya</small>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabel Detail -->
            <div class="card shadow-sm rounded-4 border-0">
                <div class="card-body p-4">
                    <h5 class="mb-3">📦 Detail Bahan yang Digunakan</h5>

                    <div class="table-responsive">
                        <table class="table table-bordered align-middle table-sticky-first" id="tabel-penggunaan">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 5%;">No</th>
                                    <th style="width: 28%;">Bahan <span class="text-danger">*</span></th>
                                    <th style="width: 13%;">Stok Tersedia</th>
                                    <th style="width: 9%;">Satuan</th>
                                    <th style="width: 14%;">Jumlah Digunakan <span class="text-danger">*</span></th>
                                    <th style="width: 9%;">Jumlah Retur</th>
                                    <th style="width: 9%;">Netto</th>
                                    <th style="width: 9%;">Keterangan</th>
                                    <th style="width: 5%;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                               {{-- PREFILL ROWS (Read-Only dari tahap sebelumnya) --}}
                                    @foreach($prefillDetails ?? [] as $i => $d)
                                    <tr class="table-light">
                                        <td class="text-center fw-bold">{{ $loop->iteration }}</td>
                                        <td>
                                            <input type="text" value="{{ $d['nama_bahan'] }}" 
                                                class="form-control form-control-sm" 
                                                readonly style="background:#f8f9fa; font-weight:600;">
                                            <input type="hidden" name="detail[{{ $i }}][master_bahan_id]" value="{{ $d['master_bahan_id'] }}" required>
                                            <input type="hidden" name="detail[{{ $i }}][parent_detail_id]" value="{{ $d['parent_detail_id'] ?? '' }}">
                                            <small class="text-muted">🔗 Dari: {{ ucfirst($to_type ?? 'sebelumnya') }}</small>
                                        </td>
                                        <td class="text-center">
                                            <span class="text-muted">{{ number_format($d['jumlah_digunakan'], 2) }}</span>
                                            <small class="text-muted d-block" style="font-size:9px;">{{ $d['satuan'] }}</small>
                                        </td>
                                        <td class="text-center">{{ $d['satuan'] }}</td>
                                        
                                        {{-- ✅ JUMLAH DIGUNAKAN: READ-ONLY (tidak bisa diubah) --}}
                                        <td>
                                            <input type="number" step="0.01" 
                                                name="detail[{{ $i }}][jumlah_digunakan]" 
                                                value="{{ old("detail.$i.jumlah_digunakan", $d['jumlah_digunakan']) }}"
                                                class="form-control form-control-sm jumlah-input" 
                                                readonly 
                                                style="background:#f8f9fa; cursor:not-allowed;">
                                            <small class="text-muted" style="font-size:9px;">Dari tahap sebelumnya</small>
                                        </td>
                                        
                                        {{-- ✅ JUMLAH RETUR: EDITABLE (bisa diisi jika ada retur) --}}
                                        <td>
                                            <input type="number" step="0.01" 
                                                name="detail[{{ $i }}][jumlah_retur]" 
                                                value="{{ old("detail.$i.jumlah_retur", $d['jumlah_retur']) }}"
                                                class="form-control form-control-sm"
                                                oninput="hitungNetto(this)">
                                            <small class="text-muted" style="font-size:9px;">{{ $d['satuan'] }}</small>
                                        </td>
                                        
                                        <td class="netto-cell fw-bold text-center">
                                            {{ number_format($d['jumlah_digunakan'] - ($d['jumlah_retur'] ?? 0), 2) }}
                                        </td>
                                        <td>
                                            <input type="text" name="detail[{{ $i }}][keterangan]" 
                                                value="{{ old("detail.$i.keterangan", $d['keterangan']) }}"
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
                                    <td class="text-center fw-bold">{{ count($prefillDetails ?? []) + 1 }}</td>
                                    <td>
                                        <input type="text" list="bahan-datalist" 
                                            class="form-control bahan-search rounded-3"
                                            placeholder="🔍 Ketik atau pilih bahan..." 
                                            onchange="updateStokDanSatuan(this)"
                                            required
                                            oninvalid="this.setCustomValidity('Pilih bahan dari daftar')"
                                            oninput="this.setCustomValidity('')"
                                            style="font-size: 1rem;">
                                        <input type="hidden" name="detail[{{ count($prefillDetails ?? []) }}][master_bahan_id]" class="bahan-id-hidden" required>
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
        row.querySelector('.stok-tersedia').innerHTML = `<span class="text-muted">${stok.toFixed(2)}</span><small class="text-muted d-block" style="font-size:9px;">${satuan}</small>`;
        row.querySelector('.satuan-cell').textContent = satuan;
        row.querySelector('.bahan-id-hidden').value = option.dataset.id;
        
        // ✅ SET MAX ATTRIBUTE UNTUK INPUT JUMLAH
        let jumlahInput = row.querySelector('[name*="jumlah_digunakan"]');
        if (jumlahInput) {
            jumlahInput.max = stok;
            jumlahInput.title = `Maksimal ${stok} ${satuan}`;
        }
        
        input.setCustomValidity('');
    } else {
        row.querySelector('.stok-tersedia').innerHTML = '<span class="text-muted">-</span>';
        row.querySelector('.satuan-cell').textContent = '-';
        row.querySelector('.bahan-id-hidden').value = '';
        if(inputValue.trim() !== '') {
            input.setCustomValidity('Pilih bahan dari daftar yang tersedia');
        }
    }
}

        function hitungNetto(input) {
            let row = input.closest('tr');
            let digunakanInput = row.querySelector('[name*="jumlah_digunakan"]');
            let digunakan = parseFloat(digunakanInput?.value) || 0;
            let retur = parseFloat(input.value) || 0;
            let netto = digunakan - retur;
            
            let nettoCell = row.querySelector('.netto-cell');
            if (nettoCell) {
                nettoCell.textContent = netto.toFixed(2);
            }
        }

        function hapusRow(btn) {
            let row = btn.closest('tr');
            
            // Cek apakah ini baris dari tahap sebelumnya (parent)
            let isFromParent = row.classList.contains('row-from-parent') || 
                            row.querySelector('input[name*="parent_detail_id"]')?.value;
            
            let pesan = '';
            if (isFromParent) {
                pesan = "⚠️ Hapus bahan dari tahap sebelumnya?\n\n" +
                        "Bahan ini akan dianggap TIDAK DIGUNAKAN di tahap ini, " +
                        "dan stoknya akan KEMBALI PENUH untuk tahap selanjutnya.";
            } else {
                pesan = "Yakin ingin menghapus baris bahan ini?";
            }

            if (confirm(pesan)) {
                row.remove();
            }
        }
        window.hapusRow = hapusRow;

        // ✅ VALIDASI STOK REAL-TIME
        function validateStokRealTime(row) {
            let stokCell = row.querySelector('.stok-tersedia');
            let jumlahInput = row.querySelector('[name*="jumlah_digunakan"]');
            
            if (!stokCell || !jumlahInput) return true;
            
            let stokText = stokCell.textContent;
            let stok = parseFloat(stokText.split(' ')[0]) || 0;
            let jumlah = parseFloat(jumlahInput.value) || 0;
            
            if (jumlah > stok && stok > 0) {
                let errorMsg = `Jumlah digunakan (${jumlah}) melebihi stok tersedia (${stok})`;
                jumlahInput.setCustomValidity(errorMsg);
                jumlahInput.reportValidity();
                
                setTimeout(() => {
                    jumlahInput.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    jumlahInput.focus();
                    jumlahInput.classList.add('is-invalid');
                    jumlahInput.style.borderColor = '#dc3545';
                }, 100);
                
                return false;
            } else {
                jumlahInput.setCustomValidity('');
                jumlahInput.classList.remove('is-invalid');
                jumlahInput.style.borderColor = '';
                return true;
            }
        }

        // ✅ MAIN LOGIC - SATU DOMContentLoaded SAJA
        document.addEventListener('DOMContentLoaded', function () {
            let bahanData = @json($bahanJson ?? []);
            
            // Event listener untuk update stok
            document.getElementById('tabel-penggunaan')?.addEventListener('change', function (e) {
                if (e.target.classList.contains('bahan-search')) {
                    updateStokDanSatuan(e.target);
                }
            });

            // Validasi stok saat input berubah
            document.getElementById('tabel-penggunaan')?.addEventListener('input', function(e) {
                if (e.target.classList.contains('jumlah-input') || e.target.name?.includes('jumlah_digunakan')) {
                    validateStokRealTime(e.target.closest('tr'));
                }
            });

            // Tambah row baru
            document.getElementById('add-new-material')?.addEventListener('click', function () {
                let index = document.querySelectorAll('#tabel-penggunaan tbody tr').length;
                let row = `
                    <tr>
                        <td class="text-center fw-bold">${index + 1}</td>
                        <td>
                            <input type="text" list="bahan-datalist" 
                                class="form-control bahan-search rounded-3"
                                placeholder="🔍 Ketik atau pilih bahan..." 
                                onchange="updateStokDanSatuan(this)"
                                required
                                oninvalid="this.setCustomValidity('Pilih bahan dari daftar')"
                                oninput="this.setCustomValidity('')"
                                style="font-size: 1rem;">
                            <input type="hidden" name="detail[${index}][master_bahan_id]" class="bahan-id-hidden" required>
                        </td>
                        <td class="stok-tersedia text-muted">-</td>
                        <td class="satuan-cell text-center">-</td>
                        <td>
                            <input type="number" step="0.01" name="detail[${index}][jumlah_digunakan]"
                                class="form-control jumlah-input" min="0.01" max="0"  {{-- ✅ Max akan diupdate via JS --}}
                                oninput="hitungNetto(this); validateStokRealTime(this.closest('tr'))" placeholder="0.00">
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
            
            // Validasi sebelum submit
            document.querySelector('form').addEventListener('submit', function(e) {
                let hasError = false;
                let firstErrorField = null;
                
                document.querySelectorAll('#tabel-penggunaan tbody tr').forEach(row => {
                    if (!validateStokRealTime(row) && !hasError) {
                        hasError = true;
                        firstErrorField = row.querySelector('[name*="jumlah_digunakan"]');
                    }

                    // Validasi retur
                    let returInput = row.querySelector('[name*="jumlah_retur"]');
                    let jumlahInput = row.querySelector('[name*="jumlah_digunakan"]');
                    let retur = parseFloat(returInput?.value) || 0;
                    let jumlah = parseFloat(jumlahInput?.value) || 0;

                    if (retur > 0) {
                        returInput.classList.remove('is-invalid');
                        returInput.style.borderColor = '';

                        if (jumlah === 0) {
                            returInput.classList.add('is-invalid');
                            returInput.style.borderColor = '#dc3545';
                            returInput.setCustomValidity('Retur tidak boleh diisi jika jumlah digunakan 0');
                            returInput.reportValidity();
                            if (!hasError) {
                                hasError = true;
                                firstErrorField = returInput;
                            }
                        } else {
                            if (retur > jumlah) {
                                returInput.classList.add('is-invalid');
                                returInput.style.borderColor = '#dc3545';
                                returInput.setCustomValidity('Retur (' + retur + ') tidak boleh melebihi jumlah digunakan (' + jumlah + ')');
                                returInput.reportValidity();
                                if (!hasError) {
                                    hasError = true;
                                    firstErrorField = returInput;
                                }
                            } else {
                                let stokText = row.querySelector('.stok-tersedia')?.textContent || '0';
                                let stok = parseFloat(stokText.split(' ')[0]) || 0;
                                if (retur > stok && stok > 0) {
                                    returInput.classList.add('is-invalid');
                                    returInput.style.borderColor = '#dc3545';
                                    returInput.setCustomValidity('Retur (' + retur + ') melebihi stok tersedia (' + stok + ')');
                                    returInput.reportValidity();
                                    if (!hasError) {
                                        hasError = true;
                                        firstErrorField = returInput;
                                    }
                                }
                            }
                        }
                    }
                });
                
                if (hasError) {
                    e.preventDefault();
                    if (firstErrorField) {
                        setTimeout(() => {
                            firstErrorField.scrollIntoView({ behavior: 'smooth', block: 'center' });
                            firstErrorField.focus();
                        }, 200);
                    }
                    alert('⚠️ Ada kesalahan input. Harap perbaiki!');
                    return false;
                }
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