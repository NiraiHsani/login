@extends('layouts.app')

@section('page-title', 'Supplier')
@section('breadcrumb', 'Supplier')

@section('content')
<div class="container-fluid py-4">
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
            <h5 class="mb-0">🏪 Data Supplier</h5>
            <a href="{{ route('supplier.create') }}" class="btn btn-light btn-sm">➕ Tambah Supplier</a>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('warning'))
                <div class="alert alert-warning">{!! session('warning') !!}</div>
            @endif

            <form method="GET" class="row g-2 mb-3">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" placeholder="Cari supplier..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <select name="jenis" class="form-select">
                        <option value="">Semua Jenis</option>
                        <option value="Sayur & Bumbu" {{ request('jenis') == 'Sayur & Bumbu' ? 'selected' : '' }}>Sayur & Bumbu</option>
                        <option value="Sembako" {{ request('jenis') == 'Sembako' ? 'selected' : '' }}>Sembako</option>
                        <option value="Minyak & Beras" {{ request('jenis') == 'Minyak & Beras' ? 'selected' : '' }}>Minyak & Beras</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="nonaktif" {{ request('status') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button class="btn btn-primary" type="submit">🔍 Filter</button>
                    <a href="{{ route('supplier.index') }}" class="btn btn-outline-secondary">↻ Reset</a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-modern mb-0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Supplier</th>
                            <th>Jenis</th>
                            <th>Kontak</th>
                            <th>Alamat</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($suppliers as $s)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $s->nama_supplier }}</td>
                            <td>{{ $s->jenis_supplier ?? '-' }}</td>
                            <td>{{ $s->kontak ?? '-' }}</td>
                            <td>{{ $s->alamat ?? '-' }}</td>
                            <td>
                                @if($s->aktif)
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge bg-secondary">Nonaktif</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('supplier.edit', $s->supplier_id) }}" class="btn btn-sm btn-warning">✏️</a>
                                <form action="{{ route('supplier.destroy', $s->supplier_id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus supplier ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger">🗑️</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="7" class="text-center py-4">Belum ada supplier</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer">
            {{ $suppliers->links() }}
        </div>
    </div>
</div>
@endsection
