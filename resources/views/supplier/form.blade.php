@extends('layouts.app')

@section('page-title', $supplier ? 'Edit Supplier' : 'Tambah Supplier')
@section('breadcrumb', 'Supplier')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                    <h5 class="mb-0">{{ $supplier ? '✏️ Edit Supplier' : '➕ Tambah Supplier' }}</h5>
                </div>
                <div class="card-body">
                    <form action="{{ $supplier ? route('supplier.update', $supplier->supplier_id) : route('supplier.store') }}" method="POST">
                        @csrf
                        @if($supplier) @method('PUT') @endif

                        <div class="mb-3">
                            <label class="form-label">Nama Supplier</label>
                            <input type="text" name="nama_supplier" class="form-control @error('nama_supplier') is-invalid @enderror"
                                value="{{ old('nama_supplier', $supplier->nama_supplier ?? '') }}" maxlength="50" required>
                            @error('nama_supplier') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Jenis Supplier</label>
                            <select name="jenis_supplier" class="form-select">
                                <option value="">-- Pilih Jenis --</option>
                                <option value="Sayur & Bumbu" {{ old('jenis_supplier', $supplier->jenis_supplier ?? '') == 'Sayur & Bumbu' ? 'selected' : '' }}>Sayur & Bumbu</option>
                                <option value="Sembako" {{ old('jenis_supplier', $supplier->jenis_supplier ?? '') == 'Sembako' ? 'selected' : '' }}>Sembako</option>
                                <option value="Minyak & Beras" {{ old('jenis_supplier', $supplier->jenis_supplier ?? '') == 'Minyak & Beras' ? 'selected' : '' }}>Minyak & Beras</option>
                                <option value="Lainnya" {{ old('jenis_supplier', $supplier->jenis_supplier ?? '') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Kontak</label>
                            <input type="text" name="kontak" class="form-control" value="{{ old('kontak', $supplier->kontak ?? '') }}" maxlength="30">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Alamat</label>
                            <textarea name="alamat" class="form-control" rows="2" maxlength="100">{{ old('alamat', $supplier->alamat ?? '') }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="aktif" class="form-select" required>
                                <option value="1" {{ old('aktif', $supplier->aktif ?? '1') == '1' ? 'selected' : '' }}>✅ Aktif</option>
                                <option value="0" {{ old('aktif', $supplier->aktif ?? '1') == '0' ? 'selected' : '' }}>❌ Nonaktif</option>
                            </select>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('supplier.index') }}" class="btn btn-outline-secondary">← Kembali</a>
                            <button type="submit" class="btn btn-success">{{ $supplier ? '💾 Simpan' : '➕ Tambah' }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
