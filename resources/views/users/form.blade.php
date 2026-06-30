@extends('layouts.app')

@section('page-title', $user ? 'Edit User' : 'Tambah User')
@section('breadcrumb', 'User')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                    <h5 class="mb-0">{{ $user ? '✏️ Edit User' : '➕ Tambah User' }}</h5>
                </div>
                <div class="card-body">
                    <form action="{{ $user ? route('users.update', $user->user_id) : route('users.store') }}" method="POST">
                        @csrf
                        @if($user) @method('PUT') @endif

                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
                                value="{{ old('nama', $user->nama ?? '') }}" maxlength="50" required>
                            @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control @error('username') is-invalid @enderror"
                                value="{{ old('username', $user->username ?? '') }}" maxlength="30" required>
                            @error('username') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password {{ $user ? '(kosongkan jika tidak diubah)' : '' }}</label>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                                {{ $user ? '' : 'required' }} minlength="3">
                            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Role</label>
                            <select name="role" class="form-select @error('role') is-invalid @enderror" required>
                                <option value="">-- Pilih Role --</option>
                                <option value="akuntansi" {{ old('role', $user->role ?? '') == 'akuntansi' ? 'selected' : '' }}>💼 Akuntansi</option>
                                <option value="logistik" {{ old('role', $user->role ?? '') == 'logistik' ? 'selected' : '' }}>📦 Logistik</option>
                                <option value="pimpinan" {{ old('role', $user->role ?? '') == 'pimpinan' ? 'selected' : '' }}>👔 Pimpinan</option>
                            </select>
                            @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="aktif" class="form-select" required>
                                <option value="1" {{ old('aktif', $user->aktif ?? '1') == '1' ? 'selected' : '' }}>✅ Aktif</option>
                                <option value="0" {{ old('aktif', $user->aktif ?? '1') == '0' ? 'selected' : '' }}>❌ Nonaktif</option>
                            </select>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">← Kembali</a>
                            <button type="submit" class="btn btn-success">{{ $user ? '💾 Simpan' : '➕ Buat User' }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
