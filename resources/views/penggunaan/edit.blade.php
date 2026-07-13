@extends('layouts.app')

@section('content')
    <div class="container-fluid py-4">
        <h3 class="fw-bold mb-4">✏️ Edit Penggunaan - {{ $jenisList[$penggunaan->jenis_penggunaan] ?? ucfirst($penggunaan->jenis_penggunaan) }}</h3>

        {{-- ERROR ALERTS --}}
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

        <form action="{{ route('penggunaan.update', $penggunaan->penggunaan_id) }}" method="POST" id="form-penggunaan">
            @csrf
            @method('PUT')

            <!-- Header -->
            <div class="card mb-4 shadow-sm rounded-4 border-0">
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="fw-bold">📅 Tanggal Penggunaan<span class="text-danger">*</span></label>
                            <input type="datetime-local" name="tanggal_penggunaan" class="form-control form-control-lg rounded-3"
                                value="{{ old('tanggal_penggunaan', \Carbon\Carbon::parse($penggunaan->tanggal_penggunaan)->format('Y-m-d\TH:i')) }}" required
                                oninvalid="this.setCustomValidity('Tanggal wajib diisi')"
                                oninput="this.setCustomValidity('')">
                        </div>
                        <div class="col-md-4">
                            <label class="fw-bold">📋 Jenis Penggunaan <span class="text-danger">*</span></label>
                            <select name="jenis_penggunaan" class="form-select form-select-lg rounded-3" required
                                oninvalid="this.setCustomValidity('Jenis penggunaan wajib dipilih')"
                                oninput="this.setCustomValidity('')">
                                <option value="">- Pilih Jenis -</option>
                                @foreach($jenisList as $key => $label)
                                    <option value="{{ $key }}" {{ old('jenis_penggunaan', $penggunaan->jenis_penggunaan) == $key ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="fw-bold">🍱 Jumlah Porsi</label>
                            <input type="number" name="jumlah_porsi" class="form-control form-control-lg rounded-3"
                                placeholder="Contoh: 100" min="1"
                                value="{{ old('jumlah_porsi', $penggunaan->jumlah_porsi) }}">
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
                                {{-- ✅ EXISTING DETAILS (dari database) --}}
                                @foreach($existingDetails as $i => $d)
                                <tr class="{{ $d['is_from_parent'] ? 'table-light row-from-parent' : '' }}" 
                                    data-is-from-parent="{{ $d['is_from_parent'] ? 'true' : 'false' }}">
                                    <td class="text-center fw-bold">{{ $loop->iteration }}</td>
                                    <td>
                                        @if($d['is_from_parent'])
                                            {{-- Row dari parent: READ-ONLY --}}
                                            <input type="text" value="{{ $d['nama_bahan'] }}" 
                                                class="form-control form-control-sm" 
                                                readonly required style="background:#f8f9fa; font-weight:600;">
                                            <input type="hidden" name="detail[{{ $i }}][master_bahan_id]" value="{{ $d['master_bahan_id'] }}" required>
                                            <input type="hidden" name="detail[{{ $i }}][parent_detail_id]" value="{{ $d['parent_detail_id'] }}">
                                            <small class="text-muted">🔗 Dari tahap sebelumnya</small>
                                        @else
                                            {{-- Row manual: EDITABLE --}}
                                            <input type="text" list="bahan-datalist" 
                                                class="form-control form-control-sm bahan-search rounded-3"
                                                value="{{ $d['nama_bahan'] }} ({{ number_format($d['stok_tersedia'], 2) }} {{ $d['satuan'] }})"
                                                onchange="updateStokDanSatuan(this)"
                                                required
                                                oninvalid="this.setCustomValidity('Pilih bahan dari daftar')"
                                                oninput="this.setCustomValidity('')">
                                            <input type="hidden" name="detail[{{ $i }}][master_bahan_id]" 
                                                class="bahan-id-hidden" value="{{ $d['master_bahan_id'] }}" required>
                                        @endif
                                    </td>
                                    <td class="stok-tersedia text-center">
                                        <span class="text-muted">{{ number_format($d['stok_tersedia'], 2) }}</span>
                                        <small class="text-muted d-block" style="font-size:9px;">{{ $d['satuan'] }}</small>
                                    </td>
                                    <td class="satuan-cell text-center">{{ $d['satuan'] }}</td>
                                    <td>
                                        <input type="number" step="0.01" 
                                            name="detail[{{ $i }}][jumlah_digunakan]" 
                                            value="{{ old("detail.$i.jumlah_digunakan", $d['jumlah_digunakan']) }}"
                                            class="form-control form-control-sm jumlah-input" required
                                            {{ $d['is_from_parent'] ? 'readonly style="background:#f8f9fa; cursor:not-allowed;"' : 'required min="0.01" max="' . $d['stok_tersedia'] . '"' }}
                                            oninput="hitungNetto(this); validateStokRealTime(this.closest('tr'))">
                                        @if($d['is_from_parent'])
                                            <small class="text-muted" style="font-size:9px;">Dari tahap sebelumnya</small>
                                        @endif
                                    </td>
                                    <td>
                                        <input type="number" step="0.01" 
                                            name="detail[{{ $i }}][jumlah_retur]" 
                                            value="{{ old("detail.$i.jumlah_retur", $d['jumlah_retur']) }}"
                                            class="form-control form-control-sm" min="0"
                                            oninput="hitungNetto(this)">
                                        <small class="text-muted" style="font-size:9px;">{{ $d['satuan'] }}</small>
                                    </td>
                                    <td class="netto-cell fw-bold text-center">
                                        {{ number_format($d['jumlah_digunakan'] - ($d['jumlah_retur'] ?? 0), 2) }}
                                    </td>
                                    <td>
                                        <input type="text" name="detail[{{ $i }}][keterangan]" 
                                            value="{{ old("detail.$i.keterangan", $d['keterangan']) }}"
                                            class="form-control form-control-sm" placeholder="Opsional">
                                    </td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-danger btn-sm" onclick="hapusRow(this)">🗑️</button>
                                    </td>
                                </tr>
                                @endforeach

                                {{-- ✅ ROW DEFAULT KOSONG (untuk tambah manual) --}}
                                @php $nextIndex = count($existingDetails); @endphp
                                <tr id="row-default">
                                    <td class="text-center fw-bold">{{ $nextIndex + 1 }}</td>
                                    <td>
                                        <input type="text" list="bahan-datalist" 
                                            class="form-control bahan-search rounded-3"
                                            placeholder="🔍 Ketik atau pilih bahan..." 
                                            onchange="updateStokDanSatuan(this)"
                                            oninvalid="this.setCustomValidity('Pilih bahan dari daftar')"
                                            oninput="this.setCustomValidity('')"
                                            required
                                            style="font-size: 1rem;">
                                        <input type="hidden" name="detail[{{ $nextIndex }}][master_bahan_id]" class="bahan-id-hidden">
                                    </td>
                                    <td class="stok-tersedia text-muted">-</td>
                                    <td class="satuan-cell text-center">-</td>
                                    <td>
                                        <input type="number" step="0.01" name="detail[{{ $nextIndex }}][jumlah_digunakan]"
                                            class="form-control jumlah-input" min="0.01"
                                            oninput="hitungNetto(this); validateStokRealTime(this.closest('tr'))" placeholder="0.00">
                                    </td>
                                    <td>
                                        <input type="number" step="0.01" name="detail[{{ $nextIndex }}][jumlah_retur]"
                                            class="form-control retur-input" value="0" min="0" oninput="hitungNetto(this)">
                                    </td>
                                    <td class="netto-cell fw-bold text-center">0.00</td>
                                    <td>
                                        <input type="text" name="detail[{{ $nextIndex }}][keterangan]" 
                                            class="form-control form-control-sm" placeholder="Opsional">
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
                            ➕ Tambah Bahan Baru
                        </button>
                    </div>
                </div>
            </div>

            <div class="d-flex gap-3 mt-4">
                <a href="{{ route('penggunaan.show', $penggunaan->penggunaan_id) }}" class="btn btn-secondary px-4 py-2">❌ Batal</a>
                <button type="submit" class="btn btn-success px-4 py-2">💾 Update Penggunaan</button>
            </div>
        </form>
    </div>

    {{-- ✅ JAVASCRIPT - SAMA PERSIS DENGAN CREATE --}}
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

        function validateStokRealTime(row) {
            // Skip validasi untuk row dari parent
            if (row.classList.contains('row-from-parent') || 
                row.dataset.isFromParent === 'true' || 
                row.dataset.isFromParent === '1') {
                return true;
            }
            
            let stokCell = row.querySelector('.stok-tersedia');
            let jumlahInput = row.querySelector('[name*="jumlah_digunakan"]');
            
            if (!stokCell || !jumlahInput) return true;
            if (!jumlahInput.value || jumlahInput.value == '0') return true;
            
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

        document.addEventListener('DOMContentLoaded', function () {
            let bahanData = @json($bahanJson ?? []);
            
            document.getElementById('tabel-penggunaan')?.addEventListener('change', function (e) {
                if (e.target.classList.contains('bahan-search')) {
                    updateStokDanSatuan(e.target);
                }
            });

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
                                oninvalid="this.setCustomValidity('Pilih bahan dari daftar')"
                                oninput="this.setCustomValidity('')"
                                required
                                style="font-size: 1rem;">
                            <input type="hidden" name="detail[${index}][master_bahan_id]" class="bahan-id-hidden">
                        </td>
                        <td class="stok-tersedia text-muted">-</td>
                        <td class="satuan-cell text-center">-</td>
                        <td>
                            <input type="number" step="0.01" name="detail[${index}][jumlah_digunakan]"
                                class="form-control jumlah-input" min="0.01"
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
                
                document.querySelectorAll('#tabel-penggunaan tbody tr').forEach((row, index) => {
                    let bahanId = row.querySelector('.bahan-id-hidden')?.value;
                    let parentDetailId = row.querySelector('input[name*="parent_detail_id"]')?.value;
                    let jumlahInput = row.querySelector('[name*="jumlah_digunakan"]');
                    let bahanInput = row.querySelector('.bahan-search');
                    
                    // Skip row yang benar-benar kosong (tidak ada bahan dan tidak ada parent)
                    if (!bahanId && !parentDetailId) {
                        // Cek apakah ada input jumlah yang diisi
                        if (jumlahInput && jumlahInput.value && parseFloat(jumlahInput.value) > 0) {
                            // Row kosong tapi jumlah diisi → ERROR
                            if (bahanInput) {
                                bahanInput.setCustomValidity('Bahan wajib dipilih jika jumlah diisi');
                                bahanInput.reportValidity();
                            }
                            if (!hasError) {
                                hasError = true;
                                firstErrorField = bahanInput || jumlahInput;
                            }
                        }
                        return; // Skip validasi stok untuk row kosong
                    }
                    
                    // Validasi stok
                    if (!validateStokRealTime(row) && !hasError) {
                        hasError = true;
                        firstErrorField = jumlahInput;
                    }

                    // Validasi retur
                    let returInput = row.querySelector('[name*="jumlah_retur"]');
                    let retur = parseFloat(returInput?.value) || 0;
                    let jumlah = parseFloat(jumlahInput?.value) || 0;

                    if (retur > 0) {
                        // Reset styling retur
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