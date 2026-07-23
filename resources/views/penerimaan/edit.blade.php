@extends('layouts.app')

@section('content')
<style>
    #tabel-edit td input[type="number"],
    #tabel-edit td input[type="text"] {
        min-width: 100px;
        font-size: 1.1rem !important;
        padding: 0.4rem 0.6rem;
    }
    #tabel-edit td input[type="file"] {
        min-width: 110px;
        font-size: 0.85rem !important;
    }
</style>
    <div class="container-fluid py-4">
        <h3 class="fw-bold mb-4 text-center">✏️ Edit Penerimaan</h3>

        <form action="{{ route('penerimaan.update', $penerimaan->penerimaan_id) }}" method="POST"
            enctype="multipart/form-data" id="form-edit">
            @csrf
            @method('PUT')

            <!-- Error Alert -->
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show rounded-3 py-3" role="alert">
                    <strong class="d-block mb-2 fs-5">⚠️ ADA KESALAHAN INPUT:</strong>
                    <ul class="mb-0 ps-3 fs-6">
                        @foreach($errors->all() as $error)
                            <li class="mb-1">{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <input type="hidden" name="rencana_id" value="{{ $penerimaan->rencana_id }}">

            <!-- HEADER INFO -->
            <div class="card mb-4 shadow-sm rounded-4 border-0">
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="fw-bold fs-6 mb-2">📅 Tanggal Penerimaan</label>
                            <input type="text" class="form-control form-control-lg rounded-3"
                                value="{{ \Carbon\Carbon::parse($penerimaan->rencana->tanggal_mulai ?? $penerimaan->tanggal_penerimaan)->format('d/m/Y H:i') }} WIB"
                                readonly style="background:#f8f9fa; font-weight:bold; font-size: 1.1rem;">
                            <input type="hidden" name="tanggal_penerimaan" value="{{ $penerimaan->rencana->tanggal_mulai ?? $penerimaan->tanggal_penerimaan }}">
                            <small class="text-muted">Auto dari tanggal rencana</small>
                        </div>
                        <div class="col-md-4">
                            <label class="fw-bold fs-6 mb-2">🧾 Nomor Nota</label>
                            <input type="text" class="form-control form-control-lg rounded-3"
                                value="{{ $penerimaan->nomor_nota }}" readonly
                                style="background:#f8f9fa; font-weight:bold;">
                            <small class="text-muted">Tidak dapat diubah</small>
                        </div>

                        <!-- FOTO NOTA EXISTING & UPLOAD BARU -->
                        <div class="col-md-4">
                            <label class="fw-bold fs-6 mb-2">📷 Foto Nota (Maksimal 10 file)</label>

                            @php
                                $existingFotos = json_decode($penerimaan->foto_nota, true) ?? [];
                            @endphp

                            @if(!empty($existingFotos))
                                <div class="d-flex gap-2 mb-2 flex-wrap">
                                    @foreach($existingFotos as $foto)
                                        <div style="position:relative;display:inline-block;">
                                            <img src="{{ asset('storage/' . $foto) }}"
                                                style="width:50px; height:50px; object-fit:cover; border-radius:6px; border:1px solid var(--border);">
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            <input type="file"
                                id="fotoNotaInput"
                                name="foto_nota[]"
                                class="form-control rounded-3"
                                accept=".jpg,.jpeg,.png"
                                multiple>

                            <div id="fotoNotaList" class="mt-2">
                                <small class="text-muted">Pilih foto baru (max 10)</small>
                            </div>
                            <input type="hidden" id="fotoNotaFiles" value="">

                            <small class="text-muted d-block mt-1" style="font-size:0.75rem;">
                                ✅ Format: JPG, JPEG, PNG • Max 2MB per file • Maksimal 10 file
                            </small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TABEL DETAIL -->
            <div class="card shadow-sm rounded-4 border-0">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0">📦 Detail Barang</h5>
                        <button type="button" class="btn btn-outline-primary btn-sm rounded-3" id="add-row-edit">
                            ➕ Tambah Bahan Baru
                        </button>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered align-middle table-sticky-first" id="tabel-edit">
                            <thead class="table-light">
                                    <tr>
                                        <th class="text-center" style="min-width:50px;">No</th>
                                        <th style="min-width:180px;">Bahan</th>
                                        <th style="min-width:120px;">Supplier</th>
                                        <th style="min-width:110px;">Datang</th>
                                        <th style="min-width:110px;">Baik</th>
                                        <th style="min-width:110px;">Rusak</th>
                                        <th style="min-width:140px;">Harga/Satuan</th>
                                        <th style="min-width:120px;">Subtotal</th>
                                        <th style="min-width:100px;">Foto Baik</th>
                                        <th style="min-width:100px;">Foto Rusak</th>
                                        <th style="min-width:100px;">Foto Timbangan</th>
                                        <th style="min-width:120px;">Keterangan</th>
                                        <th class="text-center" style="min-width:70px;">Aksi</th>
                                    </tr>
                            </thead>
                            <tbody id="tabel-body">
                                @foreach($penerimaan->details as $i => $d)
                                    <tr class="row-existing">
                                        <td class="text-center fw-bold">{{ $loop->iteration }}</td>

                                        <!-- BAHAN (READONLY) -->
                                        <td>
                                            <input type="text" class="form-control form-control-sm"
                                                value="{{ $d->bahan->nama_bahan }}" readonly style="background:#f8f9fa;">
                                            <input type="hidden" name="details[{{ $i }}][master_bahan_id]"
                                                value="{{ $d->master_bahan_id }}">
                                            <input type="hidden" name="details[{{ $i }}][id]"
                                                value="{{ $d->penerimaan_detail_id }}"> <!-- PENTING UNTUK UPDATE -->
                                        </td>

                                        <!-- SUPPLIER (READONLY) -->
                                        <td>
                                            <input type="text" class="form-control form-control-sm"
                                                value="{{ $d->supplier->nama_supplier ?? '-' }}" readonly
                                                style="background:#f8f9fa;">
                                            <input type="hidden" name="details[{{ $i }}][supplier_id]"
                                                value="{{ $d->supplier_id }}">
                                        </td>

                                        <!-- DATANG -->
                                        <td>
                                            <input type="number" step="0.01" name="details[{{ $i }}][jumlah_datang]"
                                                class="form-control input-datang" data-role="datang"
                                                value="{{ old("details.$i.jumlah_datang", $d->jumlah_datang) }}" required>
                                        </td>

                                        <!-- BAIK -->
                                        <td>
                                            <input type="number" step="0.01" name="details[{{ $i }}][jumlah_baik]"
                                                class="form-control input-baik" data-role="baik"
                                                value="{{ old("details.$i.jumlah_baik", $d->jumlah_baik) }}" required>
                                        </td>

                                        <!-- RUSAK -->
                                        <td>
                                            <input type="number" step="0.01" name="details[{{ $i }}][jumlah_rusak]"
                                                class="form-control input-rusak" data-role="rusak"
                                                value="{{ old("details.$i.jumlah_rusak", $d->jumlah_rusak) }}">
                                        </td>

                                        <!-- HARGA (Format Rupiah) -->
                                        <td>
                                            <input type="text" name="details[{{ $i }}][harga_satuan]"
                                                class="form-control harga-input"
                                                data-raw="{{ old("details.$i.harga_satuan", $d->harga_satuan) }}"
                                                value="{{ number_format(old("details.$i.harga_satuan", $d->harga_satuan), 0, ',', '.') }}"
                                                required>
                                        </td>

                                        <!-- SUBTOTAL -->
                                        <td class="fw-bold subtotal-cell text-success">
                                            Rp {{ number_format($d->harga_satuan * $d->jumlah_datang, 0, ',', '.') }}
                                        </td>

                                        <!-- FOTO BAIK -->
                                        <td>
                                            @if($d->foto_baik)
                                                <img src="{{ asset('storage/' . $d->foto_baik) }}"
                                                    style="width:40px; height:40px; object-fit:cover; border-radius:4px; display:block; margin-bottom:4px;"
                                                    onclick="window.open(this.src, '_blank')">
                                            @endif
                                            <input type="file" name="details[{{ $i }}][foto_baik]"
                                                class="form-control form-control-sm" accept=".jpg,.jpeg,.png">
                                        </td>

                                        <!-- FOTO RUSAK -->
                                        <td>
                                            @if($d->foto_rusak)
                                                <img src="{{ asset('storage/' . $d->foto_rusak) }}"
                                                    style="width:40px; height:40px; object-fit:cover; border-radius:4px; display:block; margin-bottom:4px;"
                                                    onclick="window.open(this.src, '_blank')">
                                            @endif
                                            <input type="file" name="details[{{ $i }}][foto_rusak]"
                                                class="form-control form-control-sm" accept=".jpg,.jpeg,.png">
                                        </td>

                                        <!-- FOTO TIMBANGAN -->
                                        <td>
                                            @if($d->foto_timbangan)
                                                <img src="{{ asset('storage/' . $d->foto_timbangan) }}"
                                                    style="width:40px; height:40px; object-fit:cover; border-radius:4px; display:block; margin-bottom:4px;"
                                                    onclick="window.open(this.src, '_blank')">
                                            @endif
                                            <input type="file" name="details[{{ $i }}][foto_timbangan]"
                                                class="form-control form-control-sm" accept=".jpg,.jpeg,.png">
                                        </td>

                                        <!-- KETERANGAN -->
                                        <td>
                                            <textarea name="details[{{ $i }}][keterangan]" class="form-control form-control-sm"
                                                rows="2"
                                                placeholder="Catatan opsional...">{{ old("details.$i.keterangan", $d->keterangan) }}</textarea>
                                        </td>

                                        <!-- HAPUS (KOSONG UNTUK ROW EXISTING) -->
                                        <td>Dari Create</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="table-light fw-bold">
                                <tr>
                                    <td colspan="7" class="text-end">TOTAL:</td>
                                    <td id="grand-total" class="text-success">
                                        Rp
                                        {{ number_format($penerimaan->details->sum(fn($d) => $d->harga_satuan * $d->jumlah_datang), 0, ',', '.') }}
                                    </td>
                                    <td colspan="5"></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            <div class="d-flex gap-3 mt-4">
                <a href="{{ route('penerimaan.show', $penerimaan->penerimaan_id) }}"
                    class="btn btn-secondary btn-lg px-5 py-3 rounded-3">❌ Batal</a>
                <button type="submit" class="btn btn-success btn-lg px-5 py-3 rounded-3 flex-grow-1">💾 Update
                    Penerimaan</button>
            </div>
        </form>
    </div>

    {{-- DATA UNTUK JAVASCRIPT --}}
    <div id="js-data" data-suppliers='@json($supplier)' data-bahan='@json($bahan)' style="display:none;">
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // === AMBIL DATA DARI HIDDEN DIV ===
            const jsData = document.getElementById('js-data');
            const supplierList = JSON.parse(jsData.dataset.suppliers || '[]');
            const bahanList = JSON.parse(jsData.dataset.bahan || '[]');

            let newIndex = {{ count($penerimaan->details) }};
            const tbody = document.getElementById('tabel-body');

            // === BUILD OPTIONS ===
            function buildSupplierOptions(selectedId = '') {
                let html = '<option value="">- Pilih -</option>';
                supplierList.forEach(s => {
                    const selected = s.supplier_id == selectedId ? 'selected' : '';
                    html += `<option value="${s.supplier_id}" ${selected}>${s.nama_supplier}</option>`;
                });
                return html;
            }

            function buildBahanDatalist() {
                let html = '';
                bahanList.forEach(b => {
                    html += `<option value="${b.nama_bahan}" data-id="${b.master_bahan_id}" data-satuan="${b.satuan?.nama_satuan || 'pcs'}">`;
                });
                return html;
            }

            // === FUNGSI FORMAT RUPIAH ===
            function formatRupiah(input) {
                let raw = input.value.replace(/\D/g, '');
                input.value = raw ? new Intl.NumberFormat('id-ID').format(raw) : '';
                input.dataset.raw = raw;
                return raw;
            }

            // === HITUNG RUSAK & SUBTOTAL ===
            function hitungRow(row) {
                let datang = parseFloat(row.querySelector('[data-role="datang"]')?.value) || 0;
                let baik = parseFloat(row.querySelector('[data-role="baik"]')?.value) || 0;
                let rusakInput = row.querySelector('[data-role="rusak"]');
                let hargaRaw = row.querySelector('.harga-input')?.dataset.raw || 0;
                let harga = parseFloat(hargaRaw) || 0;

                // Auto hitung rusak
                let rusak = datang - baik;
                if (rusak >= 0) {
                    if (rusakInput) rusakInput.value = parseFloat(rusak).toFixed(2);
                } else {
                    let baikInput = row.querySelector('[data-role="baik"]');
                    if (baikInput) baikInput.value = parseFloat(datang).toFixed(2);
                    if (rusakInput) rusakInput.value = '0.00';
                }

                // Hitung Subtotal
                let subtotalDatang = datang * harga;
                let cell = row.querySelector('.subtotal-cell');
                if (cell) cell.textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(subtotalDatang);

                hitungGrandTotal();
            }

            function hitungGrandTotal() {
                let total = 0;
                document.querySelectorAll('.subtotal-cell').forEach(cell => {
                    let val = cell.textContent.replace(/[^\d]/g, '');
                    total += parseFloat(val) || 0;
                });
                let grand = document.getElementById('grand-total');
                if (grand) grand.textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(total);
            }

            // === EVENT LISTENER UNTUK BARIS EXISTING ===
            if (tbody) {
                tbody.addEventListener('input', function (e) {
                    let target = e.target;
                    let row = target.closest('tr');
                    if (row) {
                        if (target.classList.contains('harga-input')) {
                            formatRupiah(target);
                        }
                        hitungRow(row);
                    }
                });
            }

            // Format awal saat load
            document.querySelectorAll('.harga-input').forEach(input => {
                formatRupiah(input);
            });
            hitungGrandTotal();

            // === TAMBAH BARIS BARU ===
            const addRowBtn = document.getElementById('add-row-edit');
            if (addRowBtn) {
                addRowBtn.addEventListener('click', function () {
                    let row = document.createElement('tr');
                    row.classList.add('row-new');
                    row.innerHTML = `
                                <td class="text-center fw-bold">${newIndex + 1}</td>
                                <td>
                                    <input type="text" list="bahan-list-global" class="form-control form-control-sm bahan-search" placeholder="Cari bahan..." required onchange="pilihBahan(this)">
                                    <input type="hidden" name="details[${newIndex}][master_bahan_id]" class="bahan-id" required>
                                </td>
                                <td>
                                    <select name="details[${newIndex}][supplier_id]" class="form-select form-select-sm" required>
                                        ${buildSupplierOptions()}
                                    </select>
                                </td>
                                <td><input type="number" step="0.01" name="details[${newIndex}][jumlah_datang]" class="form-control input-datang" data-role="datang" required></td>
                                <td><input type="number" step="0.01" name="details[${newIndex}][jumlah_baik]" class="form-control input-baik" data-role="baik" required></td>
                                <td><input type="number" step="0.01" name="details[${newIndex}][jumlah_rusak]" class="form-control input-rusak" data-role="rusak" value="0"></td>
                                <td><input type="text" name="details[${newIndex}][harga_satuan]" class="form-control harga-input" required></td>
                                <td class="fw-bold subtotal-cell text-success">Rp 0</td>
                                <td>
                                    <input type="file" name="details[${newIndex}][foto_baik]"
                                        class="form-control form-control-sm" accept=".jpg,.jpeg,.png">
                                </td>
                                <td>
                                    <input type="file" name="details[${newIndex}][foto_rusak]"
                                        class="form-control form-control-sm" accept=".jpg,.jpeg,.png">
                                </td>
                                <td>
                                    <input type="file" name="details[${newIndex}][foto_timbangan]"
                                        class="form-control form-control-sm" accept=".jpg,.jpeg,.png">
                                </td>
                                <td>
                                    <textarea name="details[${newIndex}][keterangan]" 
                                            class="form-control form-control-sm" 
                                            rows="2" 
                                            placeholder="Catatan opsional..."></textarea>
                                </td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-sm btn-outline-danger btn-hapus" title="Hapus Baris">🗑️</button>
                                </td>
                            `;
                    tbody.appendChild(row);
                    newIndex++;

                    // Attach event listeners ke input baru
                    row.querySelectorAll('input').forEach(input => {
                        input.addEventListener('input', function () {
                            if (input.classList.contains('harga-input')) formatRupiah(input);
                            hitungRow(row);
                        });
                    });

                    // Attach event listener ke tombol hapus
                    let btnHapus = row.querySelector('.btn-hapus');
                    if (btnHapus) {
                        btnHapus.addEventListener('click', function () {
                            if (confirm('Hapus bahan baru ini?')) {
                                row.remove();
                                hitungGrandTotal();
                            }
                        });
                    }

                    hitungGrandTotal();
                });
            }

            // === DATALIST GLOBAL BAHAN ===
            if (!document.getElementById('bahan-list-global')) {
                let datalist = document.createElement('datalist');
                datalist.id = 'bahan-list-global';
                datalist.innerHTML = buildBahanDatalist();
                document.body.appendChild(datalist);
            }

            // === PILIH BAHAN DARI DATALIST ===
            window.pilihBahan = function (input) {
                let val = input.value.trim();
                if (!val) return;

                let opt = document.querySelector(`#bahan-list-global option[value="${val}"]`);
                let idInput = input.parentElement.querySelector('.bahan-id');

                if (opt && idInput) {
                    idInput.value = opt.dataset.id;
                    input.setCustomValidity('');
                } else {
                    input.setCustomValidity('Pilih bahan dari daftar yang tersedia!');
                    input.reportValidity();
                }
            };

            // === FOTO NOTA PREVIEW (matching create) ===
            let selectedFiles = [];

            function updateFotoNotaPreview() {
                let list = document.getElementById('fotoNotaList');
                const dt = new DataTransfer();
                selectedFiles.forEach(file => dt.items.add(file));
                let input = document.getElementById('fotoNotaInput');
                if (input) input.files = dt.files;

                if (selectedFiles.length === 0) {
                    list.innerHTML = '<small class="text-muted">Pilih foto baru (max 10)</small>';
                    document.getElementById('fotoNotaFiles').value = '';
                    return;
                }

                let html = '<div style="display:flex; flex-direction:column; gap:8px;">';
                selectedFiles.forEach((file, index) => {
                    html += `
                        <div style="display:flex; align-items:center; gap:10px; background:#f8fafc; padding:8px; border-radius:6px;">
                            <span style="flex:1; font-size:0.85rem; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                                📄 ${file.name}
                            </span>
                            <button type="button" class="btn btn-sm btn-outline-danger"
                                    onclick="removeFotoNota(${index})" style="padding:2px 8px; font-size:0.75rem;">
                                ✕
                            </button>
                        </div>
                    `;
                });
                html += '</div>';
                list.innerHTML = html;
                document.getElementById('fotoNotaFiles').value = selectedFiles.map(f => f.name).join(', ');
            }

            window.removeFotoNota = function(index) {
                selectedFiles.splice(index, 1);
                updateFotoNotaPreview();
            };

            let fotoInput = document.getElementById('fotoNotaInput');
            if (fotoInput) {
                fotoInput.addEventListener('change', function(e) {
                    let newFiles = Array.from(e.target.files);
                    let parent = this.closest('.col-md-4');
                    parent.querySelectorAll('.file-error-msg').forEach(el => el.remove());
                    this.classList.remove('is-invalid');

                    for (let file of newFiles) {
                        let errorMsg = validateFile(file);
                        if (errorMsg) {
                            showFileError(this, errorMsg);
                            continue;
                        }
                        if (selectedFiles.length >= 10) {
                            alert('Maksimal 10 foto nota');
                            break;
                        }
                        if (!selectedFiles.find(f => f.name === file.name && f.size === file.size)) {
                            selectedFiles.push(file);
                        }
                    }
                    updateFotoNotaPreview();
                });
            }

            // === VALIDASI FILE & SUBMIT ===
            function validateFile(file) {
                const maxSize = 2 * 1024 * 1024;
                const allowedExts = ['.jpg', '.jpeg', '.png'];
                if (file.size > maxSize) {
                    return 'Ukuran file "' + file.name + '" melebihi 2MB';
                }
                let ext = '.' + file.name.split('.').pop().toLowerCase();
                if (!allowedExts.includes(ext)) {
                    return 'Format file "' + file.name + '" tidak didukung. Gunakan JPG/JPEG/PNG';
                }
                return null;
            }

            function showFileError(inputElement, message) {
                let existing = inputElement.parentElement.querySelector('.file-error-msg');
                if (existing) existing.remove();
                inputElement.classList.add('is-invalid');
                let errorDiv = document.createElement('div');
                errorDiv.className = 'invalid-feedback file-error-msg d-block';
                errorDiv.style.fontSize = '0.8rem';
                errorDiv.style.marginTop = '4px';
                errorDiv.textContent = message;
                inputElement.parentElement.appendChild(errorDiv);
            }

            let form = document.getElementById('form-edit');
            if (form) {
                form.addEventListener('submit', function (e) {
                    let hasError = false;
                    let firstErrorField = null;

                    // Reset
                    document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
                    document.querySelectorAll('.file-error-msg').forEach(el => el.remove());

                    // Validasi semua file input
                    document.querySelectorAll('input[type="file"]').forEach(input => {
                        if (input.files && input.files.length > 0) {
                            for (let file of input.files) {
                                let errorMsg = validateFile(file);
                                if (errorMsg) {
                                    showFileError(input, errorMsg);
                                    hasError = true;
                                    if (!firstErrorField) firstErrorField = input;
                                }
                            }
                        }
                    });

                    // Konversi harga ke angka
                    document.querySelectorAll('.harga-input').forEach(input => {
                        let raw = input.dataset.raw || input.value.replace(/\D/g, '');
                        input.value = parseInt(raw, 10) || 0;
                    });

                    if (hasError) {
                        e.preventDefault();
                        if (firstErrorField) {
                            firstErrorField.scrollIntoView({ behavior: 'smooth', block: 'center' });
                            firstErrorField.focus();
                        }
                    }
                });

                // Validasi file langsung saat dipilih
                form.querySelectorAll('input[type="file"]').forEach(input => {
                    input.addEventListener('change', function () {
                        let parent = this.parentElement;
                        parent.querySelectorAll('.file-error-msg').forEach(el => el.remove());
                        this.classList.remove('is-invalid');
                        if (this.files && this.files.length > 0) {
                            for (let file of this.files) {
                                let errorMsg = validateFile(file);
                                if (errorMsg) {
                                    showFileError(this, errorMsg);
                                    this.value = '';
                                }
                            }
                        }
                    });
                });
            }
        });
    </script>
@endsection