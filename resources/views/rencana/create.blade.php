@extends('layouts.app')

@section('content')
    <div class="card">
        <div class="title">📝 Input Rencana Kebutuhan</div>
        <a href="{{ route('rencana.index') }}" class="btn"> ← Kembali ke Data Rencana</a>
        <br><br>

        <form action="{{ route('rencana.store') }}" method="POST">
            @csrf

            <!-- ========== HEADER: Info Umum Rencana ========== -->
            <div class="row g-3">
                <!-- Tanggal Mulai -->
                <div class="col-md-4">
                    <label class="form-label fw-semibold">📅 Tanggal Mulai</label>
                    <input type="date" name="tanggal_mulai" id="tanggal_mulai" class="form-control form-control-lg"
                        value="{{ date('Y-m-d') }}" required>
                    <small class="text-muted">💡 Tanggal mulai tidak boleh di masa lalu</small>
                </div>

                <!-- Tanggal Selesai -->
                <div class="col-md-4">
                    <label class="form-label fw-semibold">📅 Tanggal Selesai</label>
                    <input type="date" name="tanggal_selesai" id="tanggal_selesai" class="form-control form-control-lg"
                        min="{{ date('Y-m-d') }}" required>
                    <small class="text-muted">💡 Harus sama atau setelah tanggal mulai</small>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">🍽️ Jumlah Porsi</label>
                    <input type="number" name="jumlah_porsi" class="form-control form-control-lg" placeholder="Contoh: 2100"
                        min="1" required>
                </div>
            </div>

            <!-- ========== DETAIL: Tabel Input Bahan ========== -->
            <div class="table-responsive mt-4">
                <table class="table table-bordered align-middle" id="table-detail">
                    <thead class="table-light">
                        <tr>
                            <th width="25%">📦 Bahan</th>
                            <th width="20%">🏪 Supplier</th>
                            <th width="10%">🔢 Jumlah</th>
                            <th width="15%">⚖️ Satuan</th>
                            <th width="15%">💰 Harga/Satuan</th>
                            <th width="10%">🧮 Subtotal</th>
                            <th width="5%">🗑️</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- BARIS PERTAMA (Static) -->
                        <tr>
                            <!-- Kolom Bahan: SEARCHABLE dengan Datalist -->
                            <td>
                                <!-- Input untuk mengetik + autocomplete -->
                                <input type="text" name="detail[0][bahan_nama]"
                                    class="form-control form-control-sm bahan-search" list="bahan-list-0"
                                    placeholder="Ketik nama bahan..." autocomplete="off" data-index="0"
                                    oninput="filterBahan(this)" onchange="pilihBahanDariDatalist(this)" required>

                                <!-- Hidden field: menyimpan master_bahan_id yang dipilih (untuk dikirim ke backend) -->
                                <input type="hidden" name="detail[0][bahan]" class="bahan-id-hidden" required>

                                <!-- Datalist: daftar opsi untuk autocomplete (di-render oleh Blade) -->
                                <datalist id="bahan-list-0">
                                    @foreach($bahan as $b)
                                        <!-- 
                                                                            value: teks yang muncul di dropdown 
                                                                            data-*: menyimpan metadata untuk diambil saat dipilih 
                                                                        -->
                                        <option value="{{ $b->nama_bahan }}" data-id="{{ $b->master_bahan_id }}"
                                            data-satuan-hint="{{ $b->satuan->nama_satuan ?? '' }}">
                                    @endforeach
                                </datalist>

                                <!-- Hint satuan: muncul setelah bahan dipilih -->
                                <small class="text-muted satuan-hint">💡 Satuan saran: <span>-</span></small>
                            </td>

                            <!-- Kolom Supplier -->
                            <td>
                                <select name="detail[0][supplier]" class="form-select form-select-sm" required>
                                    <option value="">- Pilih Supplier -</option>
                                    @foreach($supplier as $s)
                                        <option value="{{ $s->supplier_id }}">{{ $s->nama_supplier }}</option>
                                    @endforeach
                                </select>
                            </td>

                            <!-- Kolom Jumlah (Qty) -->
                            <td>
                                <input type="number" step="0.01" name="detail[0][qty]" class="form-control form-control-sm"
                                    placeholder="0.5" min="0.01" oninput="hitungSubtotal(this.closest('tr'))" required>
                            </td>

                            <!-- Kolom Satuan: DROPDOWN MANUAL (Fleksibel!) -->
                            <td>
                                <select name="detail[0][satuan_id]" class="form-select form-select-sm satuan-select"
                                    required>
                                    <option value="">- Pilih -</option>
                                    @foreach($satuan as $st)
                                        <option value="{{ $st->satuan_id }}">{{ $st->nama_satuan }}</option>
                                    @endforeach
                                </select>
                            </td>

                            <!-- Kolom Harga: Format Rupiah (80.000) -->
                            <td>
                                <!-- Input tampilan: user ketik "80.000" -->
                                <input type="text" name="detail[0][harga_display]"
                                    class="form-control form-control-sm harga-input" placeholder="Contoh: 80.000"
                                    oninput="formatRupiah(this)" required>
                                <!-- Input tersembunyi: simpan angka bersih "80000" untuk DB -->
                                <input type="hidden" name="detail[0][harga]" class="harga-clean">
                            </td>

                            <!-- Kolom Subtotal: Otomatis (Qty x Harga) -->
                            <td>
                                <input type="text" class="subtotal form-control form-control-sm" readonly placeholder="0">
                            </td>

                            <!-- Kolom Aksi: Hapus Baris -->
                            <td class="text-center">
                                <button type="button" class="btn btn-danger btn-sm" onclick="hapusBaris(this)"
                                    title="Hapus baris">🗑️</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- ========== TOTAL & AKSI ========== -->
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div>
                    <label class="fw-semibold">💵 Total Rencana:</label>
                    <input type="text" id="grand_total" class="form-control d-inline-block w-auto" readonly placeholder="0"
                        style="font-weight: bold; font-size: 1.2rem;">
                </div>
                <button type="button" class="btn btn-outline-primary" onclick="tambahBaris()">
                    ➕ Tambah Bahan Lain
                </button>
            </div>

            <br>
            <button type="submit" class="btn btn-success btn-lg px-5">💾 Simpan Rencana</button>
        </form>
    </div>

    <!-- ========== JAVASCRIPT: Interaktivitas Form ========== -->
    <script>
        // Counter untuk index baris dinamis (agar name="detail[1][...]" unik)
        let index = 1;

        /**
         * FORMAT RUPIAH: Ubah input "80000" → tampil "80.000"
         * Tapi simpan nilai bersih "80000" ke hidden field untuk dikirim ke server
         */
        function formatRupiah(input) {
            // Hapus semua karakter selain angka
            let raw = input.value.replace(/\D/g, '');

            // Format dengan pemisah ribuan Indonesia (titik)
            let formatted = raw ? new Intl.NumberFormat('id-ID').format(raw) : '';

            // Update tampilan input
            input.value = formatted;

            // Simpan nilai bersih ke hidden field (untuk dikirim ke backend)
            let hidden = input.closest('td').querySelector('.harga-clean');
            if (hidden) hidden.value = raw;

            // Recalculate subtotal karena harga berubah
            hitungSubtotal(input.closest('tr'));
        }

        /**
         * TAMPILKAN HINT SATUAN: Saat pilih bahan, tampilkan saran satuan dari master
         * TAPI tidak auto-select, user tetap bebas pilih satuan lain di dropdown
         */
        function setSatuanHint(select) {
            let row = select.closest('tr');
            let option = select.options[select.selectedIndex];
            let hint = option.getAttribute('data-satuan-hint') || '-';

            // Update teks hint di bawah dropdown bahan
            let hintEl = row.querySelector('.satuan-hint span');
            if (hintEl) hintEl.textContent = hint;
        }

        /**
         *  HITUNG SUBTOTAL: Qty x Harga (pakai nilai bersih)
         */
        function hitungSubtotal(row) {
            let qty = parseFloat(row.querySelector('input[name*="[qty]"]').value) || 0;
            let hargaRaw = row.querySelector('.harga-clean')?.value || 0;
            let harga = parseFloat(hargaRaw) || 0;

            let subtotal = qty * harga;

            // Tampilkan subtotal dengan format ribuan
            row.querySelector('.subtotal').value = subtotal ? new Intl.NumberFormat('id-ID').format(subtotal) : '0';

            // Hitung ulang grand total
            hitungTotal();
        }

        /**
         *  HITUNG GRAND TOTAL: Jumlahkan semua subtotal
         */
        function hitungTotal() {
            let total = 0;
            document.querySelectorAll('.subtotal').forEach(el => {
                let val = el.value.replace(/\D/g, ''); // hapus titik
                total += parseFloat(val) || 0;
            });
            document.getElementById('grand_total').value = total ? new Intl.NumberFormat('id-ID').format(total) : '0';
        }

        /**
         *  HAPUS BARIS: Hapus tr + recalc total
         */
        function hapusBaris(btn) {
            if (confirm('Hapus baris ini?')) {
                btn.closest('tr').remove();
                hitungTotal();
            }
        }

        /**
    * SAAT BAHAN DIPILIH: Ambil data-id & hint dari option yang dipilih
    * ✅ PLUS: Validasi browser tooltip jika tidak match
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
         *  TAMBAH BARIS: Update untuk support searchable bahan
         */
        function tambahBaris() {
            let table = document.querySelector("#table-detail tbody");

            // 📦 OPTIONS UNTUK DATALIST (bahan)
            let datalistOptions = '';
            @foreach($bahan as $b)
                datalistOptions += `<option value="{{ $b->nama_bahan }}" 
                                            data-id="{{ $b->master_bahan_id }}"
                                            data-satuan-hint="{{ $b->satuan->nama_satuan ?? '' }}">`;
            @endforeach

            // 🏪 OPTIONS SUPPLIER (dropdown biasa)
            let optionsSupplier = '';
            @foreach($supplier as $s)
                optionsSupplier += `<option value="{{ $s->supplier_id }}">{{ $s->nama_supplier }}</option>`;
            @endforeach

            // ⚖️ OPTIONS SATUAN (dropdown biasa)
            let optionsSatuan = '';
            @foreach($satuan as $st)
                optionsSatuan += `<option value="{{ $st->satuan_id }}">{{ $st->nama_satuan }}</option>`;
            @endforeach

            //  TEMPLATE BARIS BARU (dengan searchable bahan)
            let row = `
                    <tr>
                        <!-- Bahan: Searchable -->
                        <td>
                            <input type="text" 
                                   name="detail[${index}][bahan_nama]" 
                                   class="form-control form-control-sm bahan-search"
                                   list="bahan-list-${index}"
                                   required
                                   placeholder="Ketik nama bahan..."
                                   autocomplete="off"
                                   data-index="${index}"
                                   oninput="filterBahan(this)"
                                   onchange="pilihBahanDariDatalist(this)">
                            <input type="hidden" name="detail[${index}][bahan]" class="bahan-id-hidden" required>
                            <datalist id="bahan-list-${index}">${datalistOptions}</datalist>
                            <small class="text-muted satuan-hint">💡 Satuan saran: <span>-</span></small>
                        </td>

                        <!-- Supplier: Dropdown biasa -->
                        <td>
                            <select name="detail[${index}][supplier]" class="form-select form-select-sm" required>
                                <option value="">- Pilih Supplier -</option>
                                ${optionsSupplier}
                            </select>
                        </td>

                        <!-- Qty -->
                        <td>
                            <input type="number" step="0.01" name="detail[${index}][qty]" 
                                   class="form-control form-control-sm" placeholder="0.5" min="0.01"
                                   oninput="hitungSubtotal(this.closest('tr'))" required>
                        </td>

                        <!-- Satuan: Dropdown manual (fleksibel) -->
                        <td>
                            <select name="detail[${index}][satuan_id]" class="form-select form-select-sm satuan-select" required>
                                <option value="">- Pilih -</option>
                                ${optionsSatuan}
                            </select>
                        </td>

                        <!-- Harga: Format Rupiah -->
                        <td>
                            <input type="text" name="detail[${index}][harga_display]" 
                                   class="form-control form-control-sm harga-input"
                                   placeholder="80.000" oninput="formatRupiah(this)" required>
                            <input type="hidden" name="detail[${index}][harga]" class="harga-clean">
                        </td>

                        <!-- Subtotal -->
                        <td>
                            <input type="text" class="subtotal form-control form-control-sm" readonly placeholder="0">
                        </td>

                        <!-- Hapus -->
                        <td class="text-center">
                            <button type="button" class="btn btn-danger btn-sm" onclick="hapusBaris(this)">🗑️</button>
                        </td>
                    </tr>`;

            table.insertAdjacentHTML('beforeend', row);
            index++;
        }

        //  INIT: Hitung total saat halaman load (jika ada data lama)
        document.addEventListener('DOMContentLoaded', function () {
            hitungTotal();
        });

        /**
    * VALIDASI TANGGAL: Auto-disable tanggal tidak valid
    */
        document.addEventListener('DOMContentLoaded', function () {
            const tanggalMulai = document.querySelector('input[name="tanggal_mulai"]');
            const tanggalSelesai = document.querySelector('input[name="tanggal_selesai"]');

            // Fungsi update min date untuk tanggal_selesai
            function updateMinTanggalSelesai() {
                if (tanggalMulai.value) {
                    // Set min attribute = tanggal_mulai
                    tanggalSelesai.setAttribute('min', tanggalMulai.value);

                    // Jika tanggal_selesai < tanggal_mulai, reset
                    if (tanggalSelesai.value && tanggalSelesai.value < tanggalMulai.value) {
                        tanggalSelesai.value = tanggalMulai.value;

                        // Tampilkan alert informatif
                        alert('⚠️ Tanggal selesai otomatis disesuaikan dengan tanggal mulai');
                    }
                }
            }

            // Fungsi update max date untuk tanggal_mulai (optional - untuk edit)
            function updateMaxTanggalMulai() {
                if (tanggalSelesai.value) {
                    tanggalMulai.setAttribute('max', tanggalSelesai.value);
                }
            }

            // Event listener saat tanggal_mulai berubah
            tanggalMulai.addEventListener('change', updateMinTanggalSelesai);

            // Event listener saat tanggal_selesai berubah (untuk validasi)
            tanggalSelesai.addEventListener('change', function () {
                if (this.value && tanggalMulai.value && this.value < tanggalMulai.value) {
                    alert('❌ Tanggal selesai tidak boleh lebih awal dari tanggal mulai!');
                    this.value = ''; // Reset field
                    this.focus(); // Fokus kembali
                }
            });

            // Jalankan saat halaman load (untuk mode edit)
            updateMinTanggalSelesai();
            updateMaxTanggalMulai();
        });

        // ✅ VALIDASI FORM: Blokir submit jika bahan tidak dipilih dari daftar
        document.querySelector('form').addEventListener('submit', function (e) {
            let isValid = true;

            // Cek semua baris bahan
            document.querySelectorAll('.bahan-search').forEach((input, index) => {
                const hiddenId = input.closest('td').querySelector('.bahan-id-hidden');

                // Jika teks diisi tapi ID kosong → artinya ketik bahan yang tidak ada di daftar
                if (input.value.trim() !== '' && !hiddenId.value) {
                    e.preventDefault(); // 🛑 STOP refresh halaman
                    input.setCustomValidity('⚠️ Pilih bahan dari daftar yang tersedia!');
                    input.reportValidity(); // Tampilkan tooltip browser
                    input.focus();
                    isValid = false;
                    return;
                }
                input.setCustomValidity(''); // Clear jika valid
            });

            if (!isValid) return false;
        });
    </script>
@endsection