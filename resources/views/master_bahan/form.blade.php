@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="m-0 fw-bold">
            @isset($isEdit)
                @if($isEdit) ✏️ Edit Bahan @else ➕ Tambah Bahan @endif
            @endisset
        </h3>
        <a href="{{ route('master-bahan.index') }}" class="btn btn-outline-secondary">⬅️ Kembali</a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body p-4">
                    @isset($isEdit)
                        @if($isEdit)
                            <form action="{{ route('master-bahan.update', $masterBahan->master_bahan_id) }}" method="POST">
                                @method('PUT')
                                @csrf
                            @else
                                <form action="{{ route('master-bahan.store') }}" method="POST">
                                    @csrf
                            @endif
                    @endisset

                        <!-- Nama Bahan -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Nama Bahan <span class="text-danger">*</span></label>
                            <input type="text" name="nama_bahan" class="form-control form-control-lg rounded-3" 
                                   value="{{ old('nama_bahan', $masterBahan->nama_bahan ?? '') }}" required autofocus>
                            @error('nama_bahan') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>

                        <div class="row">
                            <!-- Kategori -->
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-bold">Kategori <span class="text-danger">*</span></label>
                                <select name="kategori" class="form-select form-select-lg rounded-3" required>
                                    <option value="">-- Pilih Kategori --</option>
                                    <option value="berulang" {{ old('kategori', $masterBahan->kategori ?? '') == 'berulang' ? 'selected' : '' }}>Berulang (Perlu Stok Min)</option>
                                    <option value="sekali_pakai" {{ old('kategori', $masterBahan->kategori ?? '') == 'sekali_pakai' ? 'selected' : '' }}>Sekali Pakai (Habis Hari Itu)</option>
                                </select>
                                @error('kategori') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>

                            <!-- Jenis -->
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-bold">Jenis <span class="text-danger">*</span></label>
                                <select name="jenis" class="form-select form-select-lg rounded-3" required>
                                    <option value="">-- Pilih Jenis --</option>
                                    <option value="makanan" {{ old('jenis', $masterBahan->jenis ?? '') == 'makanan' ? 'selected' : '' }}>🍚 Makanan</option>
                                    <option value="operasional" {{ old('jenis', $masterBahan->jenis ?? '') == 'operasional' ? 'selected' : '' }}>🧼 Operasional</option>
                                </select>
                                @error('jenis') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="row">
                            <!-- Satuan -->
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-bold">Satuan <span class="text-danger">*</span></label>
                                <select name="satuan_id" class="form-select form-select-lg rounded-3" required>
                                    <option value="">-- Pilih Satuan --</option>
                                    @foreach($satuans as $satuan)
                                        <option value="{{ $satuan->satuan_id }}" 
                                                {{ old('satuan_id', $masterBahan->satuan_id ?? '') == $satuan->satuan_id ? 'selected' : '' }}>
                                            {{ $satuan->nama_satuan }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('satuan_id') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>

                            <!-- Lokasi -->
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-bold">Lokasi Simpan <span class="text-danger">*</span></label>
                                <select name="lokasi_simpan" class="form-select form-select-lg rounded-3" required>
                                    <option value="">-- Pilih Lokasi --</option>
                                    <option value="kering" {{ old('lokasi_simpan', $masterBahan->lokasi_simpan ?? '') == 'kering' ? 'selected' : '' }}>☀️ Kering (Rak/Pantry)</option>
                                    <option value="basah" {{ old('lokasi_simpan', $masterBahan->lokasi_simpan ?? '') == 'basah' ? 'selected' : '' }}>❄️ Basah (Kulkas/Cooler)</option>
                                </select>
                                @error('lokasi_simpan') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <!-- Stok Minimum -->
                        <div class="mb-4 p-3 bg-light rounded-3">
                            <label class="form-label fw-bold">Stok Minimum (%) <span class="text-danger">*</span></label>
                            <div class="input-group input-group-lg">
                                <input type="number" name="stok_min_persen" class="form-control rounded-start-3" 
                                       value="{{ old('stok_min_persen', $masterBahan->stok_min_persen ?? '10') }}" required min="0">
                                <span class="input-group-text bg-white rounded-end-3">%</span>
                            </div>
                            <small class="text-muted">Sistem akan memberi peringatan jika stok bahan berulang/operasional di bawah angka ini.</small>
                            @error('stok_min_persen') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>

                        <!-- Status Aktif/Non-Aktif -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Status <span class="text-danger">*</span></label>
                            <select name="is_active" class="form-select form-select-lg rounded-3" required>
                                <option value="1" {{ old('is_active', $masterBahan->is_active ?? '1') == '1' ? 'selected' : '' }}>✅ Aktif (Muncul di dropdown)</option>
                                <option value="0" {{ old('is_active', $masterBahan->is_active ?? '1') == '0' ? 'selected' : '' }}>⏸️ Non-Aktif (Tidak muncul di dropdown)</option>
                            </select>
                            <small class="text-muted">Bahan non-aktif tidak akan muncul saat input Rencana/Penerimaan, tapi history tetap ada.</small>
                            @error('is_active') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>

                        <!-- Tombol Submit -->
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg shadow-sm rounded-3">
                                💾 Simpan Data
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection