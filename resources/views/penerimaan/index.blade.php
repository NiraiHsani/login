@extends('layouts.app')

@section('content')
    <div class="card">
        <div style="text-align:center; margin-bottom:20px;">
            <h3>📦 Penerimaan Barang</h3>
            <small style="color:#777;">Monitoring barang masuk</small>
        </div>

        <form method="GET" class="filter-bar">
            <div class="filter-group">
                <input type="text" name="search" placeholder="Cari nomor nota atau status..."
                    value="{{ request('search') }}" class="filter-input">
            </div>
            <div class="filter-group">
                <select name="status" class="filter-input">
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

        <div style="overflow-x:auto;">
            <table class="table-modern">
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
                                    <span class="badge badge-info">{{ $suppliers->first() }}</span>
                                @else
                                    <span class="badge badge-info" title="{{ $suppliers->join(', ') }}">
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
                                    <span class="badge badge-warning">⏳ Menunggu</span>
                                @elseif($p->status == 'dicek')
                                    <span class="badge badge-info">✓ Dicek</span>
                                @elseif($p->status == 'selesai')
                                    <span class="badge badge-success">✅ Selesai</span>
                                @else
                                    <span class="badge badge-secondary">{{ ucfirst($p->status) }}</span>
                                @endif
                            </td>

                            <td>
                                @if($p->details->whereNotNull('keterangan')->count() > 0)
                                    <span class="badge badge-warning">📝 Ada Catatan</span>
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

        {{-- Pagination --}}
        @if($penerimaan->hasPages())
            <nav class="pagination">
                @if($penerimaan->onFirstPage())
                    <span class="disabled">← Prev</span>
                @else
                    <a href="{{ $penerimaan->previousPageUrl() }}">← Prev</a>
                @endif

                @foreach($penerimaan->getUrlRange(1, $penerimaan->lastPage()) as $page => $url)
                    @if($page == $penerimaan->currentPage())
                        <span class="active">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}">{{ $page }}</a>
                    @endif
                @endforeach

                @if($penerimaan->hasMorePages())
                    <a href="{{ $penerimaan->nextPageUrl() }}">Next →</a>
                @else
                    <span class="disabled">Next →</span>
                @endif
            </nav>
        @endif
    </div>
@endsection