@extends('layouts.app')

@section('content')
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="m-0 fw-bold">📦 Master Bahan Baku</h3>
            <a href="{{ route('master-bahan.create') }}" class="btn btn-primary shadow-sm px-4">
                ➕ Tambah Bahan
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Filter Section -->
        <div class="card mb-4 shadow-sm rounded-4">
            <div class="card-body">
                <form method="GET" action="{{ route('master-bahan.index') }}" class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Status</label>
                        <select name="status" class="form-select rounded-3" onchange="this.form.submit()">
                            <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>✅ Aktif</option>
                            <option value="non-aktif" {{ request('status') == 'non-aktif' ? 'selected' : '' }}>⏸️ Non-Aktif
                            </option>
                            <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>🔄 Semua</option>
                        </select>
                    </div>
                    <!-- Tambah di form filter yang sudah ada -->
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Jenis</label>
                        <select name="jenis" class="form-select rounded-3" onchange="this.form.submit()">
                            <option value="">-- Semua Jenis --</option>
                            <option value="makanan" {{ request('jenis') == 'makanan' ? 'selected' : '' }}>🍚 Makanan</option>
                            <option value="operasional" {{ request('jenis') == 'operasional' ? 'selected' : '' }}>🧼
                                Operasional</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Cari Bahan</label>
                        <input type="text" name="search" class="form-control rounded-3" value="{{ request('search') }}"
                            placeholder="Ketik nama bahan...">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100 rounded-3">🔍 Cari</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">No</th>
                                <th>Nama Bahan</th>
                                <th>Status</th>
                                <th>Satuan</th>
                                <th>Kategori</th>
                                <th>Jenis</th>
                                <th>Lokasi</th>
                                <th class="text-center">Stok Min</th>
                                <th class="text-center pe-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($bahan as $index => $item)
                                <tr>
                                    <td class="ps-4">{{ $index + 1 }}</td>
                                    <td class="fw-bold">{{ $item->nama_bahan }}</td>
                                    <!-- Tambah kolom status di tabel -->
                                    <td>
                                        @if($item->is_active)
                                            <span class="badge bg-success rounded-pill px-3">✅ Aktif</span>
                                        @else
                                            <span class="badge bg-secondary rounded-pill px-3">⏸️ Non-Aktif</span>
                                        @endif
                                    </td>
                                    <td>{{ $item->satuan ? $item->satuan->nama_satuan : '-' }}</td>
                                    <td>
                                        <span
                                            class="badge rounded-pill bg-{{ $item->kategori == 'berulang' ? 'info' : 'secondary' }} px-3">
                                            {{ $item->kategori == 'berulang' ? '🔄 Berulang' : '🔹 Sekali Pakai' }}
                                        </span>
                                    </td>
                                    <td>
                                        <span
                                            class="badge rounded-pill bg-{{ $item->jenis == 'makanan' ? 'success' : 'warning' }} text-dark px-3">
                                            {{ ucfirst($item->jenis) }}
                                        </span>
                                    </td>
                                    <td>
                                        <i class="bi bi-geo-alt-fill text-danger me-1"></i>
                                        {{ ucfirst($item->lokasi_simpan) }}
                                    </td>
                                    <td class="text-center fw-bold">{{ $item->stok_min_persen }}%</td>
                                    <td class="text-center align-middle">
                                        <div class="d-flex align-items-center justify-content-center gap-3">
                                            <!-- Toggle Besar -->
                                            <div class="form-check form-switch mb-0">
                                                <input class="form-check-input toggle-status" type="checkbox" 
                                                    role="switch" 
                                                    data-id="{{ $item->master_bahan_id }}"
                                                    {{ $item->is_active ? 'checked' : '' }}
                                                    style="width: 3em; height: 1.5em; cursor: pointer;">
                                            </div>
                                            
                                            <!-- Tombol Aksi -->
                                            <a href="{{ route('master-bahan.edit', $item->master_bahan_id) }}" 
                                            class="btn btn-sm btn-outline-warning rounded-circle" title="Edit">✏️</a>
                                            <button class="btn btn-sm btn-outline-danger rounded-circle" title="Hapus"
                                                    onclick="confirmDelete('{{ route('master-bahan.destroy', $item->master_bahan_id) }}')">🗑️</button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-5 text-muted">
                                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                        Belum ada data bahan baku.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        function confirmDelete(url) {
            if (confirm('⚠️ Yakin ingin menghapus bahan ini? Data tidak bisa dikembalikan.')) {
                let form = document.createElement('form');
                form.method = 'POST';
                form.action = url;
                form.innerHTML = `{{ csrf_field() }} {{ method_field('DELETE') }}`;
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.querySelector('input[name="search"]');
    const tableRows = document.querySelectorAll('#tabel-bahan tbody tr');
    
    // Live search dengan debounce (tunggu 300ms setelah ketik)
    let timeout;
    searchInput.addEventListener('input', function(e) {
        clearTimeout(timeout);
        timeout = setTimeout(() => {
            const keyword = e.target.value.toLowerCase();
            tableRows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(keyword) ? '' : 'none';
            });
        }, 300);
    });
    
    // Reset filter saat input dikosongkan
    searchInput.addEventListener('search', function() {
        if (!this.value) {
            tableRows.forEach(row => row.style.display = '');
        }
    });

    // Toggle status dengan AJAX
    document.querySelectorAll('.toggle-status').forEach(toggle => {
        toggle.addEventListener('change', function() {
            const id = this.dataset.id;
            const isActive = this.checked ? 1 : 0;
            const originalState = !this.checked; // untuk rollback jika gagal
            
            // Optimistic update: ubah UI dulu
            this.closest('tr').style.opacity = '0.6';
            
            fetch(`/master-bahan/${id}/toggle-status`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ is_active: isActive })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    // Update badge status jika ada
                    const badge = this.closest('tr').querySelector('.badge');
                    if (badge) {
                        badge.className = `badge rounded-pill px-3 ${isActive ? 'bg-success' : 'bg-secondary'}`;
                        badge.textContent = isActive ? '✅ Aktif' : '⏸️ Non-Aktif';
                    }
                    showToast('✅ Status berhasil diperbarui', 'success');
                } else {
                    // Rollback jika gagal
                    this.checked = originalState;
                    showToast('❌ Gagal mengubah status', 'error');
                }
            })
            .catch(err => {
                console.error(err);
                this.checked = originalState;
                showToast('⚠️ Error koneksi', 'error');
            })
            .finally(() => {
                this.closest('tr').style.opacity = '1';
            });
        });
    });

    // Helper: Toast notification sederhana
    function showToast(message, type = 'info') {
        const toast = document.createElement('div');
        toast.className = `position-fixed bottom-0 end-0 m-3 p-3 rounded-3 shadow-sm bg-${type === 'success' ? 'success' : type === 'error' ? 'danger' : 'info'} text-white`;
        toast.style.zIndex = '9999';
        toast.textContent = message;
        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 3000);
    }
});
</script>
@endsection