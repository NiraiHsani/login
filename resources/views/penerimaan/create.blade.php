@extends('layouts.app')

@section('content')
<style>
    #tabel-penerimaan td input[type="number"],
    #tabel-penerimaan td input[type="text"] {
        min-width: 100px;
        font-size: 1.1rem !important;
        padding: 0.4rem 0.6rem;
    }
    #tabel-penerimaan td select {
        min-width: 100px;
    }
    #tabel-penerimaan td input[type="file"] {
        min-width: 110px;
        font-size: 0.85rem !important;
    }
</style>
<div class="container-fluid py-4">
    <h3 class="fw-bold mb-4 text-center">📦 TABEL PENERIMAAN BARANG</h3>

    @if(session('error'))
        <div class="alert alert-danger rounded-3 py-3">
            <strong>❌ ERROR:</strong> {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('penerimaan.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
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

        <input type="hidden" name="rencana_id" value="{{ $rencana->rencana_id }}">
        
        <!-- HEADER -->
        <div class="card mb-4 shadow-sm rounded-4 border-0">
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="fw-bold fs-6 mb-2">📅 Tanggal Penerimaan</label>
                        <input type="text" class="form-control form-control-lg rounded-3"
                            value="{{ \Carbon\Carbon::parse($rencana->tanggal_mulai)->format('d/m/Y H:i') }} WIB"
                            readonly style="background:#f8f9fa; font-weight:bold; font-size: 1.1rem;">
                        <input type="hidden" name="tanggal_penerimaan" value="{{ $rencana->tanggal_mulai }}">
                        <small class="text-muted">Auto dari tanggal rencana</small>
                    </div>
                    <div class="col-md-4">
                        <label class="fw-bold fs-6 mb-2">🧾 Nomor Nota</label>
                        <input type="text" value="{{ $rencana->no_nota ?? 'Belum ada' }}"
                            class="form-control form-control-lg rounded-3" readonly
                            style="background:#f8f9fa; font-weight:bold; font-size: 1.1rem;">
                        <small class="text-muted">Auto dari rencana</small>
                    </div>
                    <div class="col-md-4">
                        <label class="fw-bold fs-6 mb-2">📷 Foto Nota (Maksimal 10 file)</label>
                        
                        <input type="file" 
                            id="fotoNotaInput"
                            name="foto_nota[]" 
                            class="form-control form-control-lg rounded-3"
                            accept=".jpg,.jpeg,.png"
                            multiple 
                            style="font-size: 1rem;">
                        
                        <div id="fotoNotaList" class="mt-2">
                            <small class="text-muted">Belum ada foto dipilih</small>
                        </div>
                        <input type="hidden" id="fotoNotaFiles" value="">
                        
                        <small class="text-muted d-block mt-1" style="font-size: 0.8rem;">
                            ✅ Format: JPG, JPEG, PNG • Max 2MB per file • Maksimal 10 file
                            ✅ Semua upload foto baik/rusak/timbangan maks 2 MB
                        </small>
                    </div>
                </div>
            </div>
        </div>

        <!-- TABEL -->
        <div class="card shadow-sm rounded-4 border-0">
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-bordered align-middle table-sticky-first" id="tabel-penerimaan">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center" style="min-width:50px;">No</th>
                                <th style="min-width:180px;">Nama Bahan</th>
                                <th style="min-width:120px;">Supplier</th>
                                <th class="text-center" style="min-width:80px;">Rencana</th>
                                <th class="text-center" style="min-width:70px;">Satuan</th>
                                <th style="min-width:110px;">Jml Datang</th>
                                <th style="min-width:110px;">Jml Baik</th>
                                <th style="min-width:110px;">Jml Rusak</th>
                                <th style="min-width:140px;">Harga Satuan</th>
                                <th style="min-width:100px;">Foto Baik</th>
                                <th style="min-width:100px;">Foto Rusak</th>
                                <th style="min-width:100px;">Foto Timbangan</th>
                                <th style="min-width:120px;">Keterangan</th>
                                <th class="text-center" style="min-width:70px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($rencanaDetails as $i => $d)
                                <tr class="row-rencana" data-from-rencana="true">
                                    <td class="text-center fw-bold">{{ $loop->iteration }}</td>
                                    <td>
                                        <!-- Input searchable dengan datalist -->
                                        <input type="text" 
                                            name="detail[{{ $loop->index }}][bahan_nama]"
                                            class="form-control form-control-sm rounded-3"
                                            list="bahan-list-rencana"
                                            value="{{ $d['bahan_nama'] }}"
                                            required
                                            oninvalid="this.setCustomValidity('Pilih bahan dari daftar')"
                                            oninput="this.setCustomValidity('')"
                                            title="Pilih bahan dari daftar yang tersedia"
                                            style="font-size: 1.1rem;">
                                        
                                        <!-- Hidden field untuk master_bahan_id -->
                                        <input type="hidden" 
                                            name="detail[{{ $loop->index }}][master_bahan_id]"
                                            value="{{ $d['master_bahan_id'] }}"
                                            required>
                                        
                                        <!-- Datalist untuk autocomplete (satu untuk semua baris rencana) -->
                                        <datalist id="bahan-list-rencana">
                                            @foreach($bahan as $b)
                                                <option value="{{ $b->nama_bahan }}">
                                            @endforeach
                                        </datalist>
                                        
                                        <small class="text-muted">💡 Ketik untuk mencari bahan</small>
                                    </td>
                                    <td>
                                        {{ $d['supplier_nama'] }}
                                        <input type="hidden" name="detail[{{ $loop->index }}][supplier_id]"
                                            value="{{ $d['supplier_id'] }}">
                                    </td>
                                    <td class="text-center"><strong>{{ $d['jumlah_rencana'] }}</strong>
                                        <input type="hidden" name="detail[{{ $loop->index }}][jumlah_rencana]"
                                            value="{{ $d['jumlah_rencana'] }}">
                                    </td>
                                    <td class="text-center">
                                        <strong class="satuan-text">{{ $d['satuan'] }}</strong>
                                        <input type="hidden" name="detail[{{ $loop->index }}][satuan]"
                                            value="{{ $d['satuan'] }}">
                                    </td>
                                    <td>
                                        <input type="number" step="0.01"
                                            name="detail[{{ $loop->index }}][jumlah_datang]"
                                            class="form-control input-datang rounded-3"
                                            data-role="datang" required style="font-size: 1.1rem;">
                                    </td>
                                    <td>
                                        <input type="number" step="0.01" name="detail[{{ $loop->index }}][jumlah_baik]"
                                            class="form-control input-baik rounded-3" data-role="baik"
                                            required style="font-size: 1.1rem;">
                                    </td>
                                    <td>
                                        <input type="number" step="0.01" name="detail[{{ $loop->index }}][jumlah_rusak]"
                                            class="form-control input-rusak rounded-3" value="0"
                                            data-role="rusak" style="font-size: 1.1rem;">
                                    </td>
                                    <td>
                                        <input type="text" name="detail[{{ $loop->index }}][harga_satuan]"
                                            value="{{ number_format($d['harga'], 0, ',', '.') }}"
                                            class="form-control harga-input rounded-3"
                                            data-raw="{{ $d['harga'] }}" required style="font-size: 1.1rem;">
                                    </td>
                                    <td>
                                        <input type="file" name="detail[{{ $loop->index }}][foto_baik]"
                                            class="form-control rounded-3" accept=".jpg,.jpeg,.png">
                                    </td>
                                    <td>
                                        <input type="file" name="detail[{{ $loop->index }}][foto_rusak]"
                                            class="form-control rounded-3" accept=".jpg,.jpeg,.png">
                                    </td>
                                    <td>
                                        <input type="file" name="detail[{{ $loop->index }}][foto_timbangan]"
                                            class="form-control rounded-3" accept=".jpg,.jpeg,.png">
                                    </td>
                                    <td>
                                        <input type="text" name="detail[{{ $loop->index }}][keterangan]"
                                            class="form-control rounded-3" style="font-size: 1.1rem;">
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-info fs-6 px-3 py-2">Dari Rencana</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <!-- TOMBOL TAMBAH BARIS -->
                <button type="button" class="btn btn-outline-primary btn-lg mt-3 rounded-3 w-100 py-3" id="add-row" style="font-size: 1.2rem; font-weight: bold;">
                    ➕ TAMBAH BARIS BARU
                </button>
            </div>
        </div>
        
        <div class="d-flex gap-3 mt-4">
            <a href="{{ route('penerimaan.index') }}" class="btn btn-secondary btn-lg px-5 py-3 rounded-3" style="font-size: 1.2rem; font-weight: bold;">❌ BATAL</a>
            <button type="submit" class="btn btn-success btn-lg px-5 py-3 rounded-3 flex-grow-1" style="font-size: 1.2rem; font-weight: bold;">💾 SIMPAN DATA</button>
        </div>
    </form>
</div>
@endsection



<!-- MODAL TAMBAH BAHAN BARU -->
<div class="modal fade" id="modalBahanBaru" tabindex="-1" aria-hidden="true" 
     style="z-index: 99999;">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg"
         style="pointer-events: auto;">
        <div class="modal-content rounded-4 shadow-lg border-0"
             style="background: white; z-index: 100000;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold fs-4" id="modalBahanBaruLabel">➕ TAMBAH BAHAN BARU KE MASTER</h5>
                <button type="button" class="btn-close fs-5" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body pt-0">
                <p class="text-muted fs-6 mb-4">
                    Tambah bahan yang belum ada di master data. Bahan ini akan otomatis tersedia untuk penerimaan ini.
                </p>
                <form id="formBahanBaru">
                    @csrf
                    <div class="mb-4">
                        <label class="form-label fw-bold fs-6">Nama Bahan <span class="text-danger">*</span></label>
                        <input type="text" id="newBahanNama" class="form-control form-control-lg rounded-3"
                            placeholder="Contoh: Garam Halus" required style="font-size: 1.1rem;">
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold fs-6">Kategori</label>
                            <select id="newBahanKategori" class="form-select form-select-lg rounded-3" style="font-size: 1.1rem;">
                                <option value="sekali_pakai">Sekali Pakai</option>
                                <option value="berulang">Berulang</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold fs-6">Jenis</label>
                            <select id="newBahanJenis" class="form-select form-select-lg rounded-3" style="font-size: 1.1rem;">
                                <option value="makanan">Makanan</option>
                                <option value="operasional">Operasional</option>
                            </select>
                        </div>
                    </div>
                    <div class="row g-3 mt-1">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold fs-6">Lokasi Simpan</label>
                            <select id="newBahanLokasi" class="form-select form-select-lg rounded-3" style="font-size: 1.1rem;">
                                <option value="basah">Basah</option>
                                <option value="kering">Kering</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold fs-6">Satuan <span class="text-danger">*</span></label>
                            <select id="newBahanSatuan" class="form-select form-select-lg rounded-3" style="font-size: 1.1rem;">
                                @foreach($satuan as $st)
                                    <option value="{{ $st->satuan_id }}">{{ $st->nama_satuan }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-secondary btn-lg rounded-3 px-4 py-3" data-bs-dismiss="modal" style="font-size: 1.1rem; font-weight: bold;">BATAL</button>
                <button type="button" class="btn btn-success btn-lg rounded-3 px-4 py-3" id="btnSimpanBahanBaru" style="font-size: 1.1rem; font-weight: bold;">💾 SIMPAN & PAKAI</button>
            </div>
        </div>
    </div>
</div>

<!-- DATALIST UNTUK BAHAN -->
<datalist id="bahan-datalist">
    @foreach($bahan as $b)
        <option value="{{ $b->nama_bahan }}" 
                data-id="{{ $b->master_bahan_id }}" 
                data-satuan="{{ $b->satuan->nama_satuan ?? 'pcs' }}">
    @endforeach
</datalist>

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    let supplierList = @json($supplier);
    let bahanList = @json($bahan);
    let satuanList = @json($satuan);
    let index = {{ count($rencana->details) }};

    // Build options
    let supplierOptions = '<option value="">- Pilih -</option>' +
        supplierList.map(s => `<option value="${s.supplier_id}">${s.nama_supplier}</option>`).join('');
    let satuanOptions = '<option value="">- Pilih -</option>' +
        satuanList.map(st => `<option value="${st.nama_satuan}" data-id="${st.satuan_id}">${st.nama_satuan}</option>`).join('');

    // Format harga
    document.querySelectorAll('.harga-input').forEach(input => {
        let raw = input.dataset.raw || input.value.replace(/\D/g, '');
        if (raw) input.value = new Intl.NumberFormat('id-ID').format(raw);
    });


    document.addEventListener('blur', function (e) {
        if (e.target.classList.contains('harga-input')) {
            let raw = e.target.value.replace(/\D/g, '');
            e.target.value = raw ? new Intl.NumberFormat('id-ID').format(raw) : '';
            e.target.dataset.raw = raw;
        }
    }, true);

   // Sebelum submit: pastikan harga dikirim sebagai angka bersih
    document.querySelector('form').addEventListener('submit', function (e) {
        document.querySelectorAll('.harga-input').forEach(input => {
            // Prioritaskan dataset.raw, fallback ke parsing value
            let rawValue = input.dataset.raw;
            
            if (!rawValue) {
                // Jika dataset.raw kosong, parse dari value yang diformat
                let formatted = input.value.replace(/\D/g, '');
                rawValue = formatted || '0';
            }
            
            // Pastikan jadi integer (bukan string dengan leading zero)
            input.value = parseInt(rawValue, 10) || 0;
        });
    });

    // Auto-hitung rusak
    document.getElementById('tabel-penerimaan').addEventListener('input', function (e) {
        let target = e.target;
        let row = target.closest('tr');
        
        if (!row) return;
        
        // ✅ JIKA USER UBAH 'rusak' → HITUNG 'baik'
        if (target.dataset.role === 'rusak') {
            hitungBaikDariRusak(row);
        }
        
        // ✅ JIKA USER UBAH 'baik' → HITUNG 'rusak'
        if (target.dataset.role === 'baik') {
            hitungRusakDariBaik(row);
        }
        
        // ✅ JIKA USER UBAH 'datang' → HITUNG 'rusak' (default)
        if (target.dataset.role === 'datang') {
            hitungRusakDariBaik(row);
        }
        
        // Validasi row
        validasiRow(row);
    });

    // ✅ FUNGSI BARU: Hitung BAIK dari RUSAK
    function hitungBaikDariRusak(row) {
        let datang = parseFloat(row.querySelector('[data-role="datang"]').value) || 0;
        let rusak = parseFloat(row.querySelector('[data-role="rusak"]').value) || 0;
        let baikInput = row.querySelector('[data-role="baik"]');
        
        // ✅ BAIK = DATANG - RUSAK
        let baik = datang - rusak;
        
        if (baik >= 0) {
            baikInput.value = parseFloat(baik).toFixed(2);
        } else {
            // Jika rusak > datang, set rusak = 0
            row.querySelector('[data-role="rusak"]').value = '0.00';
            baikInput.value = parseFloat(datang).toFixed(2);
        }
    }

    // ✅ FUNGSI BARU: Hitung RUSAK dari BAIK
    function hitungRusakDariBaik(row) {
        let datang = parseFloat(row.querySelector('[data-role="datang"]').value) || 0;
        let baik = parseFloat(row.querySelector('[data-role="baik"]').value) || 0;
        let rusakInput = row.querySelector('[data-role="rusak"]');
        
        // ✅ RUSAK = DATANG - BAIK
        let rusak = datang - baik;
        
        if (rusak >= 0) {
            rusakInput.value = parseFloat(rusak).toFixed(2);
        } else {
            // Jika baik > datang, set baik = datang
            row.querySelector('[data-role="baik"]').value = parseFloat(datang).toFixed(2);
            rusakInput.value = '0.00';
        }
    }

    function validasiRow(row) {
        let datang = parseFloat(row.querySelector('[data-role="datang"]').value) || 0;
        let baik = parseFloat(row.querySelector('[data-role="baik"]').value) || 0;
        let rusak = parseFloat(row.querySelector('[data-role="rusak"]').value) || 0;
        
        if (datang > 0 && Math.abs((baik + rusak) - datang) > 0.01) {
            row.classList.add('table-danger');
            row.title = `⚠️ Tidak valid: ${baik} + ${rusak} ≠ ${datang}`;
        } else {
            row.classList.remove('table-danger');
            row.removeAttribute('title');
        }
    }

    // TAMBAH BARIS KOSONG
    document.getElementById('add-row').addEventListener('click', function () {
        let row = `
            <tr class="row-manual" data-from-rencana="false">
                <td class="text-center fw-bold">${index + 1}</td>
                <td>
                    <input type="text" list="bahan-datalist" 
                        class="form-control form-control-lg bahan-search rounded-3 mb-2" 
                        placeholder="Ketik atau pilih bahan..." 
                        onchange="pilihBahanManual(this)" 
                        required
                        oninvalid="this.setCustomValidity('Pilih bahan dari daftar')"
                        oninput="this.setCustomValidity('')"
                        title="Pilih bahan dari daftar yang tersedia"
                        style="font-size: 1.1rem;">
                    
                    <input type="hidden" name="detail[${index}][master_bahan_id]" class="bahan-id-hidden" required>
                    <input type="hidden" name="detail[${index}][bahan_nama]" class="bahan-nama-hidden" required>
                    
                    <small><a href="#" class="text-primary text-decoration-none fw-bold" onclick="bukaModalBahanBaru(); return false;">+ Bahan tidak ada?</a></small>
                </td>
                <td><select name="detail[${index}][supplier_id]" class="form-select form-select-lg rounded-3" required style="font-size: 1.1rem;">${supplierOptions}</select></td>
                <td class="text-center">-</td>
                <td class="text-center">
                    <select name="detail[${index}][satuan]" class="form-select form-select-lg satuan-select rounded-3" required style="font-size: 1.1rem;">${satuanOptions}</select>
                </td>
                <td><input type="number" step="0.01" name="detail[${index}][jumlah_datang]" class="form-control form-control-lg input-datang rounded-3" data-role="datang" required style="font-size: 1.1rem;"></td>
                <td><input type="number" step="0.01" name="detail[${index}][jumlah_baik]" class="form-control form-control-lg input-baik rounded-3" data-role="baik" required style="font-size: 1.1rem;"></td>
                <td><input type="number" step="0.01" name="detail[${index}][jumlah_rusak]" class="form-control form-control-lg input-rusak rounded-3" value="0" data-role="rusak" style="font-size: 1.1rem;"></td>
                <td><input type="text" name="detail[${index}][harga_satuan]" class="form-control form-control-lg harga-input rounded-3" placeholder="7.500" required style="font-size: 1.1rem;"></td>
                <td><input type="file" name="detail[${index}][foto_baik]" class="form-control rounded-3"></td>
                <td><input type="file" name="detail[${index}][foto_rusak]" class="form-control rounded-3"></td>
                <td><input type="file" name="detail[${index}][foto_timbangan]" class="form-control rounded-3"></td>
                <td><input type="text" name="detail[${index}][keterangan]" class="form-control form-control-lg rounded-3" style="font-size: 1.1rem;"></td>
                <td class="text-center"><button type="button" class="btn btn-danger btn-lg remove-row">🗑️</button></td>
            </tr>`;
        document.querySelector('#tabel-penerimaan tbody').insertAdjacentHTML('beforeend', row);
        index++;
    });

    // Pilih bahan dari datalist
        window.pilihBahanManual = function (input) {
        let row = input.closest('tr');
        let value = input.value;
        let option = document.querySelector(`#bahan-datalist option[value="${value}"]`);
        
        if (option) {
            // Update hidden fields
            let idHidden = row.querySelector('.bahan-id-hidden');
            let namaHidden = row.querySelector('.bahan-nama-hidden');
            
            if (idHidden) idHidden.value = option.dataset.id;
            if (namaHidden) namaHidden.value = value;
            
            // ✅ CLEAR VALIDATION
            input.setCustomValidity('');
            input.title = '';
        } else {
            // Jika tidak match, set error
            if (value.trim() !== '') {
                input.setCustomValidity('Pilih bahan dari daftar');
            }
        }
    };

    // Hapus row
    document.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove-row')) {
            let row = e.target.closest('tr');
            if (row.dataset.fromRencana === 'false') {
                if (confirm('Hapus baris ini?')) row.remove();
            } else {
                alert('❌ Baris dari rencana tidak bisa dihapus');
            }
        }
    });

    // BUKA MODAL
    window.bukaModalBahanBaru = function () {
        let modalEl = document.getElementById('modalBahanBaru');
        let modal = new bootstrap.Modal(modalEl, {
            backdrop: 'static',
            keyboard: true
        });
        modal.show();
    };

    // SIMPAN BAHAN BARU VIA AJAX
    document.getElementById('btnSimpanBahanBaru').addEventListener('click', function () {
        let nama = document.getElementById('newBahanNama').value.trim();
        if (!nama) { alert('Nama bahan wajib diisi'); return; }

        this.disabled = true;
        this.innerHTML = '⏳ Menyimpan...';

        fetch('{{ route("master-bahan.store") }}', {
            method: 'POST',
            headers: { 
                'Content-Type': 'application/json', 
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                nama_bahan: nama,
                kategori: document.getElementById('newBahanKategori').value,
                jenis: document.getElementById('newBahanJenis').value,
                lokasi_simpan: document.getElementById('newBahanLokasi').value,
                satuan_id: document.getElementById('newBahanSatuan').value,
                stok_min_persen: 10,
                is_active: 1  // ✅ TAMBAHKAN INI! (default aktif)
            })
        })
        .then(res => res.json())
        .then(data => {
            if (data.id || data.master_bahan_id) {
                let bahanId = data.id || data.master_bahan_id;
                let satuanNama = satuanList.find(s => s.satuan_id == document.getElementById('newBahanSatuan').value)?.nama_satuan || 'pcs';
                
                // Tambah ke datalist
                let datalist = document.getElementById('bahan-datalist');
                let opt = document.createElement('option');
                opt.value = nama;
                opt.dataset.id = bahanId;
                opt.dataset.satuan = satuanNama;
                datalist.appendChild(opt);

                // Tambah row baru otomatis
                document.getElementById('add-row').click();
                let lastRow = document.querySelector('#tabel-penerimaan tbody tr:last-child');
                lastRow.querySelector('.bahan-search').value = nama;
                lastRow.querySelector('.bahan-id-hidden').value = bahanId;
                lastRow.querySelector('.bahan-nama-hidden').value = nama;
                lastRow.querySelector('.satuan-select').value = satuanNama;

                // Tutup & reset modal
                let modal = bootstrap.Modal.getInstance(document.getElementById('modalBahanBaru'));
                modal.hide();
                document.getElementById('formBahanBaru').reset();
                
                alert('✅ Bahan "' + nama + '" berhasil ditambahkan!');
            } else {
                alert('❌ Gagal: ' + (data.message || 'Unknown error'));
            }
        })
        .catch(err => {
            console.error(err);
            alert('⚠️ Error koneksi. Coba lagi.');
        })
        .finally(() => {
            let btn = document.getElementById('btnSimpanBahanBaru');
            btn.disabled = false;
            btn.innerHTML = '💾 Simpan & Pakai';
        });
    });

    // ✅ VALIDASI LENGKAP SEBELUM SUBMIT (Tanpa Refresh)
document.querySelector('form').addEventListener('submit', function (e) {
    let hasError = false;
    let firstErrorField = null;
    let errorMessages = [];
    
    // Reset semua error
    document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
    document.querySelectorAll('.table-danger').forEach(el => el.classList.remove('table-danger'));
    
    // Validasi setiap baris
    document.querySelectorAll('#tabel-penerimaan tbody tr').forEach((row, rowIndex) => {
        let rowErrors = [];
        let isFromRencana = row.dataset.fromRencana === 'true';
        
        // Ambil semua field
        let masterBahanId = row.querySelector('[name*="master_bahan_id"]')?.value;
        let supplierId = row.querySelector('[name*="supplier_id"]')?.value;
        let jumlahDatang = parseFloat(row.querySelector('[name*="jumlah_datang"]')?.value) || 0;
        let jumlahBaik = row.querySelector('[name*="jumlah_baik"]')?.value;
        let jumlahRusak = row.querySelector('[name*="jumlah_rusak"]')?.value;
        let hargaSatuan = row.querySelector('[name*="harga_satuan"]')?.value;
        
        // Validasi field required
        if (!masterBahanId && !isFromRencana) {
            row.querySelector('.bahan-search')?.classList.add('is-invalid');
            rowErrors.push(`Baris ${rowIndex + 1}: Bahan wajib dipilih`);
            if (!firstErrorField) firstErrorField = row.querySelector('.bahan-search');
        }
        
        if (!supplierId && !isFromRencana) {
            row.querySelector('[name*="supplier_id"]')?.classList.add('is-invalid');
            rowErrors.push(`Baris ${rowIndex + 1}: Supplier wajib dipilih`);
            if (!firstErrorField) firstErrorField = row.querySelector('[name*="supplier_id"]');
        }
        
        if (jumlahDatang <= 0) {
            row.querySelector('[name*="jumlah_datang"]')?.classList.add('is-invalid');
            rowErrors.push(`Baris ${rowIndex + 1}: Jumlah datang wajib diisi`);
            if (!firstErrorField) firstErrorField = row.querySelector('[name*="jumlah_datang"]');
        }
        
        if (!jumlahBaik && jumlahBaik !== '0') {
            row.querySelector('[name*="jumlah_baik"]')?.classList.add('is-invalid');
            rowErrors.push(`Baris ${rowIndex + 1}: Jumlah baik wajib diisi`);
            if (!firstErrorField) firstErrorField = row.querySelector('[name*="jumlah_baik"]');
        }
        
        if (!hargaSatuan || hargaSatuan == '0' || hargaSatuan == '0.00') {
            row.querySelector('[name*="harga_satuan"]')?.classList.add('is-invalid');
            rowErrors.push(`Baris ${rowIndex + 1}: Harga satuan wajib diisi`);
            if (!firstErrorField) firstErrorField = row.querySelector('[name*="harga_satuan"]');
        }
        
        // Validasi math: Baik + Rusak = Datang
        if (jumlahDatang > 0) {
            let baik = parseFloat(jumlahBaik) || 0;
            let rusak = parseFloat(jumlahRusak) || 0;
            if (Math.abs((baik + rusak) - jumlahDatang) > 0.01) {
                row.classList.add('table-danger');
                rowErrors.push(`Baris ${rowIndex + 1}: Baik + Rusak harus = Datang`);
                if (!firstErrorField) firstErrorField = row.querySelector('[name*="jumlah_baik"]');
            }
        }
        
        if (rowErrors.length) {
            hasError = true;
            errorMessages = errorMessages.concat(rowErrors);
        }
    });
    
            // Jika ada error, cegah submit & tampilkan error
            if (hasError) {
                e.preventDefault();
                
                // Hapus alert lama jika ada
                let oldAlert = document.querySelector('.alert-danger.custom-validation');
                if (oldAlert) oldAlert.remove();
                
                // Buat alert baru
                let alertDiv = document.createElement('div');
                alertDiv.className = 'alert alert-danger alert-dismissible fade show rounded-3 py-3 mb-4 custom-validation';
                alertDiv.innerHTML = `
                    <strong class="d-block mb-2 fs-5">⚠️ ADA KESALAHAN INPUT:</strong>
                    <ul class="mb-0 ps-3 fs-6">
                        ${errorMessages.map(msg => `<li class="mb-1">${msg}</li>`).join('')}
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                `;
                
                // Insert di atas form
                document.querySelector('.container-fluid').insertBefore(alertDiv, document.querySelector('.card'));
                
                // Scroll ke error pertama
                if (firstErrorField) {
                    firstErrorField.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    firstErrorField.focus();
                }
                
                // Scroll ke alert
                alertDiv.scrollIntoView({ behavior: 'smooth' });
                
                return false;
            }
            
            // Jika semua valid, lanjutkan submit
            return true;
        });

                // ✅ MANAGE MULTI-FILE UPLOAD SATU PER SATU
        let selectedFiles = [];

        function validateFile(file) {
            const maxSize = 2 * 1024 * 1024;
            const allowedExts = ['.jpg', '.jpeg', '.png'];
            if (file.size > maxSize) return 'Ukuran file "' + file.name + '" melebihi 2MB';
            let ext = '.' + file.name.split('.').pop().toLowerCase();
            if (!allowedExts.includes(ext)) return 'Format file "' + file.name + '" tidak didukung. Gunakan JPG/JPEG/PNG';
            return null;
        }

        function showFileError(inputElement, message) {
            let parent = inputElement.closest('.col-md-4') || inputElement.parentElement;
            parent.querySelectorAll('.file-error-msg').forEach(el => el.remove());
            inputElement.classList.add('is-invalid');
            let errorDiv = document.createElement('div');
            errorDiv.className = 'invalid-feedback file-error-msg d-block';
            errorDiv.style.fontSize = '0.8rem';
            errorDiv.style.marginTop = '4px';
            errorDiv.textContent = message;
            parent.appendChild(errorDiv);
        }

        // Handle file selection untuk foto nota
        document.getElementById('fotoNotaInput').addEventListener('change', function(e) {
            let newFiles = Array.from(e.target.files);
            
            // Hapus error sebelumnya
            let parent = this.closest('.col-md-4');
            parent.querySelectorAll('.file-error-msg').forEach(el => el.remove());
            this.classList.remove('is-invalid');
            
            for (let file of newFiles) {
                // Validasi file dulu
                let errorMsg = validateFile(file);
                if (errorMsg) {
                    showFileError(this, errorMsg);
                    this.value = '';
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

        // Update preview list
        function updateFotoNotaPreview() {
            let list = document.getElementById('fotoNotaList');
            
            // ✅ Sinkronkan input file dengan selectedFiles
            const dt = new DataTransfer();
            selectedFiles.forEach(file => dt.items.add(file));
            document.getElementById('fotoNotaInput').files = dt.files;
            
            if (selectedFiles.length === 0) {
                list.innerHTML = '<small class="text-muted">Belum ada foto dipilih</small>';
                document.getElementById('fotoNotaFiles').value = '';
                return;
            }
            
            let html = '<div style="display:flex; flex-direction:column; gap:8px;">';
            
            selectedFiles.forEach((file, index) => {
                html += `
                    <div style="display:flex; align-items:center; gap:10px; background:white; padding:8px; border-radius:6px;">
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
            
            // Update hidden input (untuk debug, actual files dikirim via FormData override)
            document.getElementById('fotoNotaFiles').value = selectedFiles.map(f => f.name).join(', ');
        }

        // Hapus foto dari list
        window.removeFotoNota = function(index) {
            selectedFiles.splice(index, 1);
            updateFotoNotaPreview();
        };

        // ✅ COMPLETE SUBMIT HANDLER - With File Validation
document.querySelector('form').addEventListener('submit', function(e) {
    let hasError = false;
    let firstErrorField = null;
    
    // Reset error styling
    document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
    document.querySelectorAll('.table-danger').forEach(el => el.classList.remove('table-danger'));
    document.querySelectorAll('.file-error-msg').forEach(el => el.remove());
    
    // ✅ VALIDASI FILE: Foto Nota
    let fotoNotaInput = document.getElementById('fotoNotaInput');
    if (fotoNotaInput && fotoNotaInput.files) {
        for (let file of fotoNotaInput.files) {
            let errorMsg = validateFile(file);
            if (errorMsg) {
                showFileError(fotoNotaInput, errorMsg);
                hasError = true;
                if (!firstErrorField) firstErrorField = fotoNotaInput;
            }
        }
    }
    
    // ✅ VALIDASI FILE: Detail foto (baik, rusak, timbangan)
    document.querySelectorAll('#tabel-penerimaan tbody tr').forEach(row => {
        ['foto_baik', 'foto_rusak', 'foto_timbangan'].forEach(fotoType => {
            let input = row.querySelector(`[name*="${fotoType}"]`);
            if (input && input.files && input.files.length > 0) {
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
    });
    
    // Validasi tabel
    document.querySelectorAll('#tabel-penerimaan tbody tr').forEach((row, rowIndex) => {
        let isFromRencana = row.dataset.fromRencana === 'true';
        let masterBahanId = row.querySelector('[name*="master_bahan_id"]')?.value;
        let jumlahDatang = parseFloat(row.querySelector('[name*="jumlah_datang"]')?.value) || 0;
        let jumlahBaik = row.querySelector('[name*="jumlah_baik"]')?.value;
        let hargaSatuan = row.querySelector('[name*="harga_satuan"]')?.value;
        
        if (!masterBahanId && !isFromRencana) {
            row.querySelector('.bahan-search')?.classList.add('is-invalid');
            hasError = true;
            if (!firstErrorField) firstErrorField = row.querySelector('.bahan-search');
        }
        if (jumlahDatang <= 0) {
            row.querySelector('[name*="jumlah_datang"]')?.classList.add('is-invalid');
            hasError = true;
            if (!firstErrorField) firstErrorField = row.querySelector('[name*="jumlah_datang"]');
        }
        if (!jumlahBaik && jumlahBaik !== '0') {
            row.querySelector('[name*="jumlah_baik"]')?.classList.add('is-invalid');
            hasError = true;
            if (!firstErrorField) firstErrorField = row.querySelector('[name*="jumlah_baik"]');
        }
        if (!hargaSatuan || hargaSatuan == '0') {
            row.querySelector('[name*="harga_satuan"]')?.classList.add('is-invalid');
            hasError = true;
            if (!firstErrorField) firstErrorField = row.querySelector('[name*="harga_satuan"]');
        }
        if (jumlahDatang > 0) {
            let baik = parseFloat(jumlahBaik) || 0;
            let rusak = parseFloat(row.querySelector('[name*="jumlah_rusak"]')?.value) || 0;
            if (Math.abs((baik + rusak) - jumlahDatang) > 0.01) {
                row.classList.add('table-danger');
                hasError = true;
                if (!firstErrorField) firstErrorField = row.querySelector('[name*="jumlah_baik"]');
            }
        }
    });
    
    if (hasError) {
        e.preventDefault();
        if (firstErrorField) {
            firstErrorField.scrollIntoView({ behavior: 'smooth', block: 'center' });
            firstErrorField.focus();
        }
        alert('⚠️ Harap perbaiki error di atas terlebih dahulu');
        return false;
    }
    
    return true;
});

// ✅ VALIDASI FILE LANGSUNG SAAT DIPILIH (onchange) untuk detail foto (baik, rusak, timbangan)
document.querySelectorAll('#tabel-penerimaan input[type="file"]').forEach(input => {
    input.addEventListener('change', function() {
        let container = this.closest('td') || this.parentElement;
        container.querySelectorAll('.file-error-msg').forEach(el => el.remove());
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
});
</script>
@endsection