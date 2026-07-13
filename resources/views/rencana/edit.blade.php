{{-- fmt: off --}}
{{-- atau --}}
{{-- @php /* prettier-ignore */ @endphp --}}

@extends('layouts.app')

@section('content')
    <div class="card card-modern">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>✏️ Edit Rencana Kebutuhan</span>
            <a href="{{ route('rencana.index') }}" class="btn btn-secondary btn-sm">← Kembali</a>
        </div>
        <div class="card-body">

        {{-- TAMPILKAN CATATAN REVISI JIKA ADA --}}
        @if($rencana->status === 'revisi' && $rencana->catatan_approval)
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <h6 class="fw-bold">📋 Catatan dari Pimpinan:</h6>
                <p class="mb-0">{{ $rencana->catatan_approval }}</p>
                <small class="text-muted">Silakan perbaiki rencana sesuai catatan di atas</small>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif


        <form action="{{ route('rencana.update', $rencana->rencana_id) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- ========== HEADER: Info Rencana + No. Nota ========== -->
            <div class="row g-3">
                <!-- Tanggal Mulai -->
                    <!-- Tanggal Mulai dengan Waktu -->
<div class="col-md-4">
    <label class="form-label fw-semibold">📅 Tanggal Mulai</label>
    <input type="datetime-local" 
           name="tanggal_mulai" 
           id="tanggal_mulai"
           class="form-control form-control-lg" 
           value="{{ old('tanggal_mulai', $rencana->tanggal_mulai ?? now()->format('Y-m-d\TH:i')) }}"
           required>
    <small class="text-muted">Waktu Jakarta (WIB)</small>
</div>

<!-- Tanggal Selesai dengan Waktu -->
<div class="col-md-4">
    <label class="form-label fw-semibold">📅 Tanggal Selesai</label>
    <input type="datetime-local" 
           name="tanggal_selesai" 
           id="tanggal_selesai"
           class="form-control form-control-lg" 
           value="{{ old('tanggal_selesai', $rencana->tanggal_selesai ?? now()->format('Y-m-d\TH:i')) }}"
           required>
</div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">🍽️ Jumlah Porsi</label>
                    <input type="number" name="jumlah_porsi" class="form-control form-control-lg"
                        value="{{ $rencana->jumlah_porsi }}" min="1" required>
                </div>
            </div>

            <!-- No. Nota (Readonly - Info Saja) -->
            @if($rencana->no_nota)
                <div class="mt-3">
                    <label class="form-label text-muted">🧾 No. Nota (Referensi)</label>
                    <input type="text" class="form-control" value="{{ $rencana->no_nota }}" readonly
                        style="background:#f8f9fa; font-weight:bold;">
                    <small class="text-muted">No. nota auto-generate, tidak dapat diubah</small>
                </div>
            @endif

            <!-- ========== DETAIL: Tabel Edit Bahan ========== -->
            <div class="table-responsive mt-4">
                <table class="table table-bordered align-middle" id="table-detail">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">No</th>
                            <th width="23%">📦 Bahan</th>
                            <th width="18%">🏪 Supplier</th>
                            <th width="10%">🔢 Jumlah</th>
                            <th width="13%">⚖️ Satuan</th>
                            <th width="13%">💰 Harga/Satuan</th>
                            <th width="10%">🧮 Subtotal</th>
                            <th width="5%">🗑️</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- LOOP DATA YANG SUDAH ADA -->
                        @foreach($rencana->details as $i => $d)
                            <tr>
                                <td class="text-center fw-bold">{{ $loop->iteration }}</td>
                                <!-- Kolom Bahan: SEARCHABLE dengan Datalist -->
                                <td>
                                    <input type="text" name="detail[{{ $i }}][bahan_nama]"
                                        class="form-control form-control-sm bahan-search" list="bahan-list-{{ $i }}"
                                        placeholder="Ketik nama bahan..." autocomplete="off" data-index="{{ $i }}"
                                        value="{{ $d->bahan->nama_bahan ?? '' }}" onchange="pilihBahanDariDatalist(this)">

                                    <input type="hidden" name="detail[{{ $i }}][bahan]" class="bahan-id-hidden"
                                        value="{{ $d->master_bahan_id }}">

                                    <datalist id="bahan-list-{{ $i }}">
                                        @foreach($bahan as $b)
                                            <option value="{{ $b->nama_bahan }}" data-id="{{ $b->master_bahan_id }}"
                                                data-satuan-hint="{{ $b->satuan->nama_satuan ?? '' }}">
                                        @endforeach
                                    </datalist>

                                    <small class="text-muted satuan-hint">
                                        💡 Satuan saran: <span>{{ $d->bahan->satuan->nama_satuan ?? '-' }}</span>
                                    </small>
                                </td>

                                <!-- Kolom Supplier -->
                                <td>
                                    <select name="detail[{{ $i }}][supplier]" class="form-select form-select-sm" required>
                                        <option value="">- Pilih Supplier -</option>
                                        @foreach($supplier as $s)
                                            <option value="{{ $s->supplier_id }}" {{ $s->supplier_id == $d->supplier_id ? 'selected' : '' }}>
                                                {{ $s->nama_supplier }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>

                                <!-- Kolom Jumlah -->
                                <td>
                                    <input type="number" step="0.01" name="detail[{{ $i }}][qty]"
                                        class="form-control form-control-sm" value="{{ $d->jumlah_rencana }}" min="0.01"
                                        oninput="hitungSubtotal(this.closest('tr'))" required>
                                </td>

                                <!-- Kolom Satuan -->
                                <td>
                                    <select name="detail[{{ $i }}][satuan_id]" class="form-select form-select-sm satuan-select"
                                        required>
                                        <option value="">- Pilih -</option>
                                        @foreach($satuan as $st)
                                            <option value="{{ $st->satuan_id }}" {{ $st->satuan_id == $d->satuan_id ? 'selected' : '' }}>
                                                {{ $st->nama_satuan }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>

                                <!-- Kolom Harga: Format Rupiah -->
                                <td>
                                    <input type="text" name="detail[{{ $i }}][harga_display]"
                                        class="form-control form-control-sm harga-input" placeholder="80.000"
                                        value="{{ number_format($d->harga, 0, ',', '.') }}" oninput="formatRupiah(this)"
                                        required>

                                    <input type="hidden" name="detail[{{ $i }}][harga]" class="harga-clean"
                                        value="{{ $d->harga }}">
                                </td>

                                <!-- Kolom Subtotal -->
                                <td>
                                    <input type="text" class="subtotal form-control form-control-sm" readonly
                                        value="Rp {{ number_format($d->subtotal, 0, ',', '.') }}">
                                </td>

                                <!-- Kolom Hapus -->
                                <td class="text-center">
                                    <button type="button" class="btn btn-danger btn-sm" onclick="hapusBaris(this)"
                                        title="Hapus baris">🗑️</button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- ========== TOTAL & AKSI ========== -->
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div>
                    <label class="fw-semibold">💵 Total Rencana:</label>
                    <input type="text" id="grand_total" class="form-control d-inline-block w-auto" readonly
                        style="font-weight: bold; font-size: 1.2rem;">
                </div>
                <button type="button" class="btn btn-outline-primary" onclick="tambahBaris()">
                    ➕ Tambah Bahan Lain
                </button>
            </div>

            <!-- ========== TOMBOL AKSI: Simpan & Batal ========== -->
            <div class="d-flex flex-column flex-sm-row gap-3 justify-content-end pt-4 border-top mt-4">

                <!--  TOMBOL BATAL -->
                <!-- 
            Fungsi: Mengembalikan user ke halaman index TANPA menyimpan perubahan.
            - type="button": Agar tidak trigger submit form (berbeda dengan type="submit")
            - onclick="konfirmasiBatal()": Memunculkan popup konfirmasi sebelum redirect
            - btn-outline-secondary: Warna abu-abu, artinya "aksi sekunder/berhenti"
            - btn-lg: Ukuran besar, mudah diklik di HP/touchscreen
        -->
                <button type="button" class="btn btn-outline-secondary btn-lg px-5" onclick="konfirmasiBatal()">
                    ❌ Batal
                </button>

                <!--  TOMBOL UPDATE/SIMPAN -->
                <!-- 
            Fungsi: Menyimpan semua perubahan ke database.
            - type="submit": Trigger action form ke server (POST/PUT)
            - btn-success: Warna hijau, artinya "aksi utama/positif"
            - btn-lg: Ukuran besar, konsisten dengan tombol Batal
        -->
                <button type="submit" class="btn btn-success btn-lg px-5">
                    💾 Update Rencana
                </button>
            </div>
        </form>
        </div>
    </div>

    <!-- ========== JAVASCRIPT ========== -->
    <script>
        // Counter untuk baris baru (mulai dari jumlah detail yang sudah ada)
        let index = {{ count($rencana->details) }};

        /**
         * FORMAT RUPIAH: Sama seperti create
         */
        function formatRupiah(input) {
            let raw = input.value.replace(/\D/g, '');
            let formatted = raw ? new Intl.NumberFormat('id-ID').format(raw) : '';
            input.value = formatted;

            let hidden = input.closest('td').querySelector('.harga-clean');
            if (hidden) hidden.value = raw;

            hitungSubtotal(input.closest('tr'));
        }

        /**
             * SAAT BAHAN DIPILIH: Ambil data-id & hint dari option yang dipilih
             *  PLUS: Validasi browser tooltip jika tidak match
             */
            function pilihBahanDariDatalist(input) {
                let index = input.getAttribute('data-index');
                let value = input.value.trim();
                let datalist = document.getElementById('bahan-list-' + index);
                let idHidden = input.closest('td').querySelector('.bahan-id-hidden');

                // Cari option yang match (case-insensitive)
                let selectedOption = Array.from(datalist.options).find(opt => 
                    opt.value.toLowerCase() === value.toLowerCase()
                );

                if (selectedOption) {
                    // ✅ MATCH: Set ID & hint
                    if (idHidden) idHidden.value = selectedOption.getAttribute('data-id');
                    
                    let hint = selectedOption.getAttribute('data-satuan-hint') || '-';
                    let hintEl = input.closest('td').querySelector('.satuan-hint span');
                    if (hintEl) hintEl.textContent = hint;
                    
                    // ✅ CLEAR VALIDATION ERROR
                    input.setCustomValidity('');
                    input.style.borderColor = '';
                    
                } else {
                    // ❌ NO MATCH: Reset ID & SHOW ERROR
                    if (idHidden) idHidden.value = '';
                    
                    // ✅ TAMPILKAN TOOLTIP BROWSER
                    if (value !== '') {
                        input.setCustomValidity('⚠️ Pilih bahan dari daftar yang tersedia!');
                        input.style.borderColor = '#dc2626'; // Merah tipis
                    } else {
                        input.setCustomValidity('');
                        input.style.borderColor = '';
                    }
                }
            }
        /**
         * HITUNG SUBTOTAL
         */
        function hitungSubtotal(row) {
            let qty = parseFloat(row.querySelector('input[name*="[qty]"]').value) || 0;
            let hargaRaw = row.querySelector('.harga-clean')?.value || 0;
            let harga = parseFloat(hargaRaw) || 0;

            let subtotal = qty * harga;
            row.querySelector('.subtotal').value = subtotal ? 'Rp ' + new Intl.NumberFormat('id-ID').format(subtotal) : 'Rp 0';

            hitungTotal();
        }

        /**
         * HITUNG GRAND TOTAL
         */
        function hitungTotal() {
            let total = 0;
            document.querySelectorAll('.subtotal').forEach(el => {
                let val = el.value.replace(/\D/g, '');
                total += parseFloat(val) || 0;
            });
            document.getElementById('grand_total').value = total ? new Intl.NumberFormat('id-ID').format(total) : '0';
        }

        /**
         * HAPUS BARIS
         */
        function hapusBaris(btn) {
            if (confirm('Hapus baris ini?')) {
                btn.closest('tr').remove();
                hitungTotal();
            }
        }

        /**
         * TAMBAH BARIS BARU
         */
        function tambahBaris() {
            let table = document.querySelector("#table-detail tbody");

            // Generate options
            let datalistOptions = '';
            @foreach($bahan as $b)
                datalistOptions += `<option value="{{ $b->nama_bahan }}" 
                        data-id="{{ $b->master_bahan_id }}"
                        data-satuan-hint="{{ $b->satuan->nama_satuan ?? '' }}">`;
            @endforeach

            let optionsSupplier = '';
            @foreach($supplier as $s)
                optionsSupplier += `<option value="{{ $s->supplier_id }}">{{ $s->nama_supplier }}</option>`;
            @endforeach

            let optionsSatuan = '';
            @foreach($satuan as $st)
                optionsSatuan += `<option value="{{ $st->satuan_id }}">{{ $st->nama_satuan }}</option>`;
            @endforeach

            let row = `
            <tr>
                <td class="text-center fw-bold">${index + 1}</td>
                <td>
                    <input type="text" 
                           name="detail[${index}][bahan_nama]" 
                           class="form-control form-control-sm bahan-search"
                           list="bahan-list-${index}"
                           placeholder="Ketik nama bahan..."
                           autocomplete="off"
                           data-index="${index}"
                           onchange="pilihBahanDariDatalist(this)" required>
                    <input type="hidden" name="detail[${index}][bahan]" class="bahan-id-hidden" required>
                    <datalist id="bahan-list-${index}">${datalistOptions}</datalist>
                    <small class="text-muted satuan-hint">💡 Satuan saran: <span>-</span></small>
                </td>
                <td>
                    <select name="detail[${index}][supplier]" class="form-select form-select-sm" required>
                        <option value="">- Pilih Supplier -</option>
                        ${optionsSupplier}
                    </select>
                </td>
                <td>
                    <input type="number" step="0.01" name="detail[${index}][qty]" 
                           class="form-control form-control-sm" placeholder="0.5" min="0.01"
                           oninput="hitungSubtotal(this.closest('tr'))" required>
                </td>
                <td>
                    <select name="detail[${index}][satuan_id]" class="form-select form-select-sm satuan-select" required>
                        <option value="">- Pilih -</option>
                        ${optionsSatuan}
                    </select>
                </td>
                <td>
                    <input type="text" name="detail[${index}][harga_display]" 
                           class="form-control form-control-sm harga-input"
                           placeholder="80.000" oninput="formatRupiah(this)" required>
                    <input type="hidden" name="detail[${index}][harga]" class="harga-clean">
                </td>
                <td>
                    <input type="text" class="subtotal form-control form-control-sm" readonly placeholder="Rp 0">
                </td>
                <td class="text-center">
                    <button type="button" class="btn btn-danger btn-sm" onclick="hapusBaris(this)">🗑️</button>
                </td>
            </tr>`;

            table.insertAdjacentHTML('beforeend', row);

            // ✅ PENTING: Clear validation untuk row baru
    let newRow = table.lastElementChild;
    let newInput = newRow.querySelector('.bahan-search');
    let newHidden = newRow.querySelector('.bahan-id-hidden');
    
    if (newInput) {
        newInput.setCustomValidity('');
        newInput.style.borderColor = '';
        
        // Auto-focus ke field bahan
        newInput.focus();
    }
    
    index++;
        }

        

        // INIT: Hitung total saat load
        document.addEventListener('DOMContentLoaded', function () {
            hitungTotal();
        });

        /**
         * Tujuan: Mencegah user tidak sengaja klik "Batal" saat sedang edit.
         * Cara kerja:
         * 1. Muncul popup browser: "Yakin ingin batal? Perubahan belum disimpan."
         * 2. Jika user klik "OK" → redirect ke halaman index (rencana.index)
         * 3. Jika user klik "Cancel" → popup tutup, user tetap di form edit
         */
        function konfirmasiBatal() {
            // Confirm adalah fungsi bawaan browser untuk popup Yes/No
            if (confirm('⚠️ Yakin ingin batal?\n\nPerubahan yang belum disimpan akan hilang.')) {
                // Jika user klik "OK", arahkan ke halaman index rencana
                window.location.href = "{{ route('rencana.index') }}";
            }
            // Jika user klik "Cancel", tidak ada yang terjadi (tetap di halaman ini)
        }

        document.addEventListener('DOMContentLoaded', function() {
            const tanggalMulai = document.getElementById('tanggal_mulai');
            const tanggalSelesai = document.getElementById('tanggal_selesai');
            
            // Fungsi update min date untuk tanggal_selesai
            function updateMinTanggalSelesai() {
                if (tanggalMulai.value) {
                    // Set min attribute tanggal_selesai = tanggal_mulai
                    tanggalSelesai.setAttribute('min', tanggalMulai.value);
                    
                    // Jika tanggal_selesai < tanggal_mulai, auto-adjust
                    if (tanggalSelesai.value && tanggalSelesai.value < tanggalMulai.value) {
                        tanggalSelesai.value = tanggalMulai.value;
                    }
                }
            }
            
            // Event listener: Saat tanggal_mulai berubah
            tanggalMulai.addEventListener('change', function() {
                updateMinTanggalSelesai();
            });
            
            // Event listener: Saat tanggal_selesai berubah
            tanggalSelesai.addEventListener('change', function() {
                if (this.value && tanggalMulai.value && this.value < tanggalMulai.value) {
                    alert('❌ Tanggal selesai tidak boleh lebih awal dari tanggal mulai!');
                    this.value = '';
                    this.focus();
                }
            });
            
            // Jalankan saat halaman load
            updateMinTanggalSelesai();
        });

        // ✅ VALIDASI FORM: Blokir submit jika bahan tidak dipilih dari daftar
document.querySelector('form').addEventListener('submit', function(e) {
    let isValid = true;
    let firstErrorInput = null;
    
    // Cek semua baris bahan
    document.querySelectorAll('.bahan-search').forEach((input, rowIndex) => {
        const hiddenId = input.closest('td').querySelector('.bahan-id-hidden');
        const td = input.closest('td');
        
        // Jika teks diisi tapi ID kosong
        if (input.value.trim() !== '' && !hiddenId.value) {
            e.preventDefault();
            
            // Tampilkan error
            input.setCustomValidity('⚠️ Pilih bahan dari dropdown!');
            input.reportValidity();
            
            // Highlight row
            td.style.borderLeft = '4px solid #dc2626';
            td.scrollIntoView({ behavior: 'smooth', block: 'center' });
            
            if (!firstErrorInput) firstErrorInput = input;
            isValid = false;
        } else {
            input.setCustomValidity('');
            td.style.borderLeft = '';
        }
    });
    
    if (!isValid && firstErrorInput) {
        firstErrorInput.focus();
        return false;
    }
    
    if (!isValid) return false;
});

// ✅ FIX: Clear error saat user mengetik di row baru
document.addEventListener('input', function(e) {
    if (e.target.classList.contains('bahan-search')) {
        e.target.setCustomValidity('');
        e.target.closest('td').style.borderLeft = '';
    }
}, true);

        // ✅ FIX: Clear validation saat halaman edit load
        document.addEventListener('DOMContentLoaded', function() {
            // Clear semua validation error yang mungkin tersisa
            document.querySelectorAll('.bahan-search').forEach(input => {
                input.setCustomValidity('');
                input.style.borderColor = '';
            });
            
            // Pastikan hidden ID sudah terisi dengan benar
            document.querySelectorAll('.bahan-id-hidden').forEach(hidden => {
                if (hidden.value) {
                    // Jika ada ID, clear error
                    let input = hidden.closest('td').querySelector('.bahan-search');
                    if (input) {
                        input.setCustomValidity('');
                        input.style.borderColor = '';
                    }
                }
            });
        });
    </script>
@endsection