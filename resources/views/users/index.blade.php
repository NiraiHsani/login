@extends('layouts.app')

@section('page-title', 'Kelola User')
@section('breadcrumb', 'User')

@section('content')
<div class="container-fluid py-4">
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
            <h5 class="mb-0">👥 Data User</h5>
            <a href="{{ route('users.create') }}" class="btn btn-light btn-sm">➕ Tambah User</a>
        </div>
        <div class="card-body p-0">
            @if(session('success'))
                <div class="alert alert-success m-3">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger m-3">{{ session('error') }}</div>
            @endif
            <form method="GET" class="filter-bar" style="margin:12px 12px 0 12px;">
                <div class="filter-group">
                    <input type="text" name="search" placeholder="Cari nama, username, atau role..."
                        value="{{ request('search') }}" class="filter-input" style="min-width:250px;">
                    <button type="submit" class="btn btn-primary btn-sm">Cari</button>
                    @if(request()->filled('search'))
                        <a href="{{ route('users.index') }}" class="btn btn-secondary btn-sm">Reset</a>
                    @endif
                </div>
            </form>
            <div class="table-responsive">
                <table class="table table-modern mb-0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Username</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $u)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $u->nama }}</td>
                            <td>{{ $u->username }}</td>
                            <td>
                                @php
                                    $roleBadges = ['akuntansi' => 'warning', 'logistik' => 'info', 'pimpinan' => 'danger'];
                                @endphp
                                <span class="badge bg-{{ $roleBadges[$u->role] ?? 'secondary' }}">
                                    {{ ucfirst($u->role) }}
                                </span>
                            </td>
                            <td>
                                @if($u->aktif)
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge bg-secondary">Nonaktif</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('users.edit', $u->user_id) }}" class="btn btn-sm btn-warning">✏️ Edit</a>
                                @if($u->user_id != session('user_id'))
                                <form action="{{ route('users.destroy', $u->user_id) }}" method="POST" class="d-inline" onsubmit="return confirm('Nonaktifkan user ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger">🚫 Nonaktifkan</button>
                                </form>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="text-center py-4">Belum ada user</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer">
            {{ $users->links() }}
        </div>
    </div>
</div>
@endsection
