@extends('layouts.app')

@section('content')
    <div class="card card-modern">
        <div class="card-header">📦 Penerimaan Barang <small style="color:var(--text-secondary);font-weight:400;">Monitoring barang masuk</small></div>
        <div class="card-body">

        <form method="GET" class="mb-3 d-flex gap-2 align-items-end flex-wrap">
            <div class="d-flex gap-2 align-items-center flex-wrap">
                <input type="text" name="search" placeholder="Cari nomor nota atau status..."
                    value="{{ request('search') }}" class="form-modern" style="width:220px;">
                <select name="status" class="form-modern" style="width:150px;">
                    <option value="">Semua Status</option>
                    <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="approve" {{ request('status') == 'approve' ? 'selected' : '' }}>Approve</option>
                    <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                </select>
                <button type="submit" class="btn btn-primary btn-sm">Filter</button>
                @if(request()->anyFilled(['search', 'status']))
                    <a href="{{ route('penerimaan.index') }}" class="btn btn-secondary btn-sm">Reset</a>
                @endif
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-modern">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>No. Nota Rencana</th>
                        <th>Supplier</th>
                        <th>Jumlah Item</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                        <th>Catatan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($penerimaan as $i => $p)
                        <tr>
                            <td>{{ $penerimaan->firstItem() + $i }}</td>
                            <td>{{ date('d/m/Y', strtotime($p->tanggal_penerimaan)) }}</td>
                            <td>
                                <b>{{ $p->rencana->no_nota ?? '-' }}</b><br>
                                <small style="color:#888;">
                                    {{ \Carbon\Carbon::parse($p->rencana->tanggal_mulai)->format('d M Y') }}
                                </small>
                            </td>

                            {{-- Supplier --}}
                            <td>
                                @php
                                    $suppliers = $p->details->pluck('supplier.nama_supplier')->unique()->filter();
                                @endphp

                                @if($suppliers->count() == 0)
                                    <span style="color:#ccc;">-</span>
                                @elseif($suppliers->count() == 1)
                                    <span class="badge bg-info text-dark">{{ $suppliers->first() }}</span>
                                @else
                                    <span class="badge bg-info text-dark" title="{{ $suppliers->join(', ') }}">
                                        {{ $suppliers->count() }} Supplier
                                    </span>
                                @endif
                            </td>

                            {{-- ✅ JUMLAH JENIS BAHAN (bukan total qty) --}}
                            <td>
                                <strong>{{ $p->details->count() }}</strong> item
                            </td>

                            {{-- Total Harga --}}
                            <td class="fw-bold text-success">
                                @php
                                    $totalHarga = 0;
                                    foreach ($p->details as $detail) {
                                        $totalHarga += $detail->harga_satuan * $detail->jumlah_datang;
                                    }
                                @endphp
                                Rp {{ number_format($totalHarga, 0, ',', '.') }}
                            </td>

                            <td>
                                @if($p->status == 'menunggu')
                                    <span class="badge bg-warning text-dark">⏳ Menunggu</span>
                                @elseif($p->status == 'dicek')
                                    <span class="badge bg-info text-dark">✓ Dicek</span>
                                @elseif($p->status == 'selesai')
                                    <span class="badge bg-success">✅ Selesai</span>
                                @else
                                    <span class="badge bg-secondary">{{ ucfirst($p->status) }}</span>
                                @endif
                            </td>

                            <td>
                                @if($p->details->whereNotNull('keterangan')->count() > 0)
                                    <span class="badge bg-warning text-dark">📝 Ada Catatan</span>
                                @else
                                    <span style="color:#ccc;">-</span>
                                @endif
                            </td>

                            <td>
                                {{-- Tombol Detail --}}
                                <a href="{{ route('penerimaan.show', $p->penerimaan_id) }}" class="btn btn-sm btn-info mb-1">
                                    👁 Detail
                                </a>

                                @if(session('role') === 'logistik')
                                {{-- Tombol Cek (hanya jika status menunggu) --}}
                                @if($p->status == 'menunggu')
                                    <form action="{{ route('penerimaan.cek', $p->penerimaan_id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-warning mb-1">
                                            ✓ Cek
                                        </button>
                                    </form>
                                @endif

                                {{-- Tombol Selesai (hanya jika status dicek) --}}
                                @if($p->status == 'dicek')
                                    <form action="{{ route('penerimaan.selesai', $p->penerimaan_id) }}" method="POST"
                                        class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-success mb-1">
                                            ✓ Selesai
                                        </button>
                                    </form>
                                @endif
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" style="text-align:center; padding:40px;">
                                <div style="font-size:48px; margin-bottom:10px;">📭</div>
                                <div style="color:#888;">Belum ada data penerimaan</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($penerimaan->lastPage() > 1)
            <div class="mt-3 d-flex justify-content-center gap-2">
                @if($penerimaan->onFirstPage())
                    <span class="btn btn-sm btn-secondary" disabled>← Prev</span>
                @else
                    <a href="{{ $penerimaan->previousPageUrl() }}" class="btn btn-sm btn-primary">← Prev</a>
                @endif

                @for($i = 1; $i <= $penerimaan->lastPage(); $i++)
                    <a href="{{ $penerimaan->url($i) }}"
                        class="btn btn-sm {{ $penerimaan->currentPage() == $i ? 'btn-success' : 'btn-outline-primary' }}">
                        {{ $i }}
                    </a>
                @endfor

                @if($penerimaan->hasMorePages())
                    <a href="{{ $penerimaan->nextPageUrl() }}" class="btn btn-sm btn-primary">Next →</a>
                @else
                    <span class="btn btn-sm btn-secondary" disabled>Next →</span>
                @endif
            </div>
        @endif
        </div>
    </div>
@endsection