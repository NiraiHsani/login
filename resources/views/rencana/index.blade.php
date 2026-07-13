@extends('layouts.app')

@section('content')
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="m-0 fw-bold">📋 Data Rencana Kebutuhan</h3>
            <a href="{{ route('rencana.create') }}" class="btn btn-primary shadow-sm px-4">
                ➕ Tambah Rencana
            </a>
        </div>

        {{-- ALERT SUCCESS/ERROR --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- FILTER STATUS --}}
        <div class="card mb-4 shadow-sm rounded-4">
            <div class="card-body">
                <form method="GET" action="{{ route('rencana.index') }}" class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Filter Status</label>
                        <select name="status" class="form-select rounded-3" onchange="this.form.submit()">
                            <option value="">-- Semua Status --</option>
                            <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>📝 Draft</option>
                            <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>⏳ Menunggu
                                Approval</option>
                            <option value="disetujui" {{ request('status') == 'disetujui' ? 'selected' : '' }}>✅ Disetujui
                            </option>
                            <option value="revisi" {{ request('status') == 'revisi' ? 'selected' : '' }}>🔄 Revisi</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Cari No. Nota / Tanggal</label>
                        <input type="text" name="search" class="form-control rounded-3" value="{{ request('search') }}"
                            placeholder="Ketik no. nota atau tanggal...">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100 rounded-3">🔍 Cari</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- TABEL RENCANA --}}
        <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">No</th>
                                <th>No. Nota</th>
                                <th>Periode</th>
                                <th>Porsi</th>
                                <th>Status</th>
                                <th>Total</th>
                                <th class="text-center pe-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data as $r)
                                <tr>
                                    <td class="ps-4">{{ $data->firstItem() + $loop->index }}</td>

                                    {{-- No. Nota dengan Badge --}}
                                    <td>
                                        @if($r->no_nota)
                                            <span class="badge bg-primary rounded-pill px-3">{{ $r->no_nota }}</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>

                                    {{-- Periode Tanggal --}}
                                    <td>
                                        {{ \Carbon\Carbon::parse($r->tanggal_mulai)->translatedFormat('d M Y, H:i') }} WIB
                                        <br><small class="text-muted">s/d</small><br>
                                        {{ \Carbon\Carbon::parse($r->tanggal_selesai)->translatedFormat('d M Y, H:i') }} WIB
                                    </td>

                                    {{-- Jumlah Porsi --}}
                                    <td class="fw-bold">{{ number_format($r->jumlah_porsi) }} porsi</td>

                                    {{-- Status dengan Warna --}}
                                    <td>
                                        @if($r->status == 'disetujui')
                                            <span class="badge bg-success rounded-pill px-3">✅ Disetujui</span>
                                        @elseif($r->status == 'menunggu')
                                            <span class="badge bg-warning text-dark rounded-pill px-3">⏳ Menunggu</span>
                                        @elseif($r->status == 'revisi')
                                            <span class="badge bg-danger rounded-pill px-3">🔄 Revisi</span>
                                        @else
                                            <span class="badge bg-secondary rounded-pill px-3">📝 Draft</span>
                                        @endif
                                    </td>

                                    {{-- Total Harga --}}
                                    <td class="fw-bold">Rp {{ number_format($r->total ?? 0, 0, ',', '.') }}</td>

                                    {{-- Tombol Aksi --}}
                                    {{-- BAGIAN KOLOM AKSI (ganti kolom <td> aksi yang lama) --}}

                                    {{-- 🔹 KOLOM STATUS & AKSI (Final Version) --}}
                                    <td class="align-middle text-center" style="min-width: 220px;">
                                        
                                        {{-- TOMBOL AKSI --}}
                                        <div class="d-flex justify-content-center gap-2 flex-wrap">
                                            
                                            {{-- 👁 Detail --}}
                                            <button onclick="showDetail({{ $r->rencana_id }})"
                                                class="btn btn-sm btn-outline-info rounded-circle" title="Lihat detail"
                                                style="width: 40px; height: 40px;">👁</button>

                                            {{-- ✏️ Edit (hanya draft) --}}
                                            @if($r->status === 'draft')
                                                <a href="{{ route('rencana.edit', $r->rencana_id) }}"
                                                    class="btn btn-sm btn-outline-warning rounded-circle" title="Edit"
                                                    style="width: 40px; height: 40px;">✏️</a>
                                                
                                                {{-- 📤 Tombol Kirim ke Pimpinan --}}
                                                <form action="{{ route('rencana.submit-approval', $r->rencana_id) }}" method="POST" class="d-inline">
                                                    @csrf @method('PUT')
                                                    <button type="submit" class="btn btn-sm btn-success rounded-circle" 
                                                        title="Kirim ke Pimpinan" style="width: 40px; height: 40px;"
                                                        onclick="return confirm('📤 Kirim rencana ini ke pimpinan untuk approval?')">
                                                        📤
                                                    </button>
                                                </form>
                                            @endif

                                            {{-- 🔄 Edit & Kirim Ulang (hanya revisi) --}}
                                            @if($r->status === 'revisi')
                                                <a href="{{ route('rencana.edit', $r->rencana_id) }}"
                                                    class="btn btn-sm btn-outline-warning rounded-circle" title="Perbaiki & Kirim Ulang"
                                                    style="width: 40px; height: 40px;">✏️</a>
                                            @endif

                                            {{-- 🗑️ Hapus (hanya draft) --}}
                                            @if($r->status == 'draft')
                                                <form action="{{ route('rencana.destroy', $r->rencana_id) }}" method="POST" class="d-inline">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-circle"
                                                        title="Hapus" style="width: 40px; height: 40px;"
                                                        onclick="return confirm('⚠️ Yakin hapus?')">🗑️</button>
                                                </form>
                                            @endif
                                        </div>

                                        <!-- {{{-- CATATAN REVISI (Tampil di badge status) --}} -->
@if($r->status == 'revisi')
    <div class="mt-2">
        <button type="button" class="btn btn-sm btn-outline-danger w-100" 
                data-bs-toggle="collapse" data-bs-target="#catatan-{{ $r->rencana_id }}">
            📋 Lihat Catatan Revisi
        </button>
        <div id="catatan-{{ $r->rencana_id }}" class="collapse mt-2">
            <div class="p-2 bg-danger bg-opacity-10 rounded-3 border border-danger">
                <small class="text-danger fw-bold">📋 Catatan Pimpinan:</small>
                <br>
                <small class="text-dark">{{ $r->catatan_approval ?? 'Tidak ada catatan' }}</small>
            </div>
        </div>
    </div>
@endif
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-muted">
                                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                        Belum ada data rencana.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
        </div>

        @if($data->lastPage() > 1)
            <div class="mt-3 d-flex justify-content-center gap-2">
                @if($data->onFirstPage())
                    <span class="btn btn-sm btn-secondary" disabled>← Prev</span>
                @else
                    <a href="{{ $data->previousPageUrl() }}" class="btn btn-sm btn-primary">← Prev</a>
                @endif

                @for($i = 1; $i <= $data->lastPage(); $i++)
                    <a href="{{ $data->url($i) }}"
                        class="btn btn-sm {{ $data->currentPage() == $i ? 'btn-success' : 'btn-outline-primary' }}">
                        {{ $i }}
                    </a>
                @endfor

                @if($data->hasMorePages())
                    <a href="{{ $data->nextPageUrl() }}" class="btn btn-sm btn-primary">Next →</a>
                @else
                    <span class="btn btn-sm btn-secondary" disabled>Next →</span>
                @endif
            </div>
        @endif
    </div>
        </div>
    </div>


    {{-- MODAL DETAIL (sama seperti sebelumnya) --}}
    <div id="custom-modal-bg"
        style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:999;">
    </div>
    <div id="custom-modal-detail"
        style="display:none; position:fixed; top:50%; left:50%; transform:translate(-50%, -50%); width:60%; background:#fff; padding:20px; border-radius:12px; z-index:1000;">
        <h3>Detail Rencana</h3>
        <div id="detail-content"></div>
        <br>
        <button onclick="closeModal()" class="btn btn-secondary rounded-3">Tutup</button>
    </div>

    <script>
        function showDetail(id) {
            let data = @json($data->items());
            let rencana = data.find(r => r.rencana_id == id);

            let html = `
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Bahan</th>
                                        <th>Supplier</th>
                                        <th>Qty</th>
                                        <th>Satuan</th>
                                        <th>Harga</th>
                                        <th>Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                        `;

            rencana.details.forEach((d, idx) => {
                html += `
                                <tr>
                                    <td class="text-center fw-bold">${idx + 1}</td>
                                    <td>${d.bahan?.nama_bahan ?? '-'}</td>
                                    <td>${d.supplier?.nama_supplier ?? '-'}</td>
                                    <td>${d.jumlah_rencana}</td>
                                    <td>${d.satuan?.nama_satuan ?? '-'}</td>
                                    <td>${formatRupiah(d.harga)}</td>
                                    <td>${formatRupiah(d.subtotal)}</td>
                                </tr>
                            `;
            });

            html += `</tbody></table>`;
            document.getElementById('detail-content').innerHTML = html;
            document.getElementById('custom-modal-bg').style.display = 'block';
            document.getElementById('custom-modal-detail').style.display = 'block';
        }

        function closeModal() {
            document.getElementById('custom-modal-bg').style.display = 'none';
            document.getElementById('custom-modal-detail').style.display = 'none';
        }

        function formatRupiah(angka) {
            return 'Rp ' + new Intl.NumberFormat('id-ID').format(angka);
        }
    </script>
@endsection