@extends('layouts.app')

@section('page-title', 'Satuan')
@section('breadcrumb', 'Satuan')

@section('content')
    <div class="container-fluid py-4">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center"
                style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                <h5 class="mb-0">⚖️ Data Satuan</h5>
                <button class="btn btn-light btn-sm" onclick="openModal()">➕ Tambah Satuan</button>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <div class="table-responsive">
                    <table class="table table-modern mb-0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Satuan</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($satuans as $s)
                                <tr id="row-{{ $s->satuan_id }}">
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $s->nama_satuan }}</td>
                                    <td>
                                        @if($s->is_active)
                                            <span class="badge bg-success">Aktif</span>
                                        @else
                                            <span class="badge bg-secondary">Nonaktif</span>
                                        @endif
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-warning" onclick='editSatuan(@json($s))'>✏️</button>
                                        <button class="btn btn-sm btn-danger"
                                            onclick='hapusSatuan({{ $s->satuan_id }}, "{{ $s->nama_satuan }}")'>🗑️</button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4">Belum ada satuan</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer">
                {{ $satuans->links() }}
            </div>
        </div>
    </div>

    {{-- ========== MODAL TAMBAH/EDIT ========== --}}
    <div class="modal fade" id="modalSatuan" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header"
                    style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                    <h5 class="modal-title" id="modalTitle">➕ Tambah Satuan</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form id="formSatuan">
                    <input type="hidden" id="satuan_id" name="satuan_id">
                    <input type="hidden" id="formMethod" value="store">

                    <div class="modal-body">
                        <div id="modalAlert" class="alert d-none"></div>
                        <div class="mb-3">
                            <label class="form-label">Nama Satuan <span class="text-danger">*</span></label>
                            <input type="text" id="nama_satuan" name="nama_satuan" class="form-control"
                                placeholder="contoh: kg, pcs, liter" maxlength="50" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select id="is_active" name="is_active" class="form-select">
                                <option value="1">✅ Aktif</option>
                                <option value="0">❌ Nonaktif</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success" id="btnSimpan">💾 Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ========== MODAL HAPUS ========== --}}
    <div class="modal fade" id="modalHapus" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">🗑️ Hapus Satuan</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center py-4">
                    <p class="mb-0">Yakin ingin menghapus <strong id="hapusNama"></strong>?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-danger" id="btnHapus">🗑️ Hapus</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        // Ambil CSRF token dari meta tag
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

        // ==============================
        // BUKA MODAL TAMBAH
        // ==============================
        function openModal() {
            document.getElementById('formSatuan').reset();
            document.getElementById('satuan_id').value = '';
            document.getElementById('formMethod').value = 'store';
            document.getElementById('modalTitle').textContent = '➕ Tambah Satuan';
            document.getElementById('btnSimpan').textContent = '💾 Simpan';
            document.getElementById('is_active').value = '1';

            const alert = document.getElementById('modalAlert');
            alert.classList.add('d-none');

            const modal = new bootstrap.Modal(document.getElementById('modalSatuan'));
            modal.show();
        }

        // ==============================
        // BUKA MODAL EDIT
        // ==============================
        function editSatuan(data) {
            document.getElementById('formSatuan').reset();
            document.getElementById('satuan_id').value = data.satuan_id;
            document.getElementById('nama_satuan').value = data.nama_satuan;
            document.getElementById('is_active').value = data.is_active;
            document.getElementById('formMethod').value = 'update';
            document.getElementById('modalTitle').textContent = '✏️ Edit Satuan';
            document.getElementById('btnSimpan').textContent = '💾 Update';

            const alert = document.getElementById('modalAlert');
            alert.classList.add('d-none');

            const modal = new bootstrap.Modal(document.getElementById('modalSatuan'));
            modal.show();
        }

        // ==============================
        // SUBMIT FORM (Tambah / Edit)
        // ==============================
        document.getElementById('formSatuan').addEventListener('submit', function (e) {
            e.preventDefault();

            const id = document.getElementById('satuan_id').value;
            const isUpdate = id !== '';
            const url = isUpdate ? `/satuan/${id}/update` : '/satuan';
            const method = 'POST';

            const formData = new FormData();
            formData.append('nama_satuan', document.getElementById('nama_satuan').value);
            formData.append('is_active', document.getElementById('is_active').value);
            formData.append('_token', csrfToken);

            document.getElementById('btnSimpan').disabled = true;
            document.getElementById('btnSimpan').textContent = '⏳ Menyimpan...';

            fetch(url, {
                method: method,
                headers: { 'X-CSRF-TOKEN': csrfToken },
                body: new URLSearchParams(Object.fromEntries(formData))
            })
                .then(res => res.json())
                .then(result => {
                    if (result.success) {
                        location.reload();
                    } else {
                        showFormError(result.message || 'Gagal menyimpan data');
                    }
                })
                .catch(err => {
                    showFormError('Terjadi kesalahan koneksi');
                })
                .finally(() => {
                    document.getElementById('btnSimpan').disabled = false;
                    document.getElementById('btnSimpan').textContent = id ? '💾 Update' : '💾 Simpan';
                });
        });

        function showFormError(msg) {
            const alert = document.getElementById('modalAlert');
            alert.textContent = msg;
            alert.className = 'alert alert-danger';
            alert.classList.remove('d-none');
        }

        // ==============================
        // HAPUS SATUAN
        // ==============================
        let hapusId = null;

        function hapusSatuan(id, nama) {
            hapusId = id;
            document.getElementById('hapusNama').textContent = nama;
            const modal = new bootstrap.Modal(document.getElementById('modalHapus'));
            modal.show();
        }

        document.getElementById('btnHapus').addEventListener('click', function () {
            if (!hapusId) return;

            this.disabled = true;
            this.textContent = '⏳ Menghapus...';

            fetch(`/satuan/${hapusId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Content-Type': 'application/json'
                }
            })
                .then(res => res.json())
                .then(result => {
                    if (result.success) {
                        location.reload();
                    } else {
                        alert(result.message || 'Gagal menghapus');
                        if (result.deactivated) {
                            location.reload();
                        }
                    }
                })
                .catch(err => {
                    alert('Terjadi kesalahan koneksi');
                })
                .finally(() => {
                    this.disabled = false;
                    this.textContent = '🗑️ Hapus';
                    hapusId = null;
                });
        });
    </script>
@endsection