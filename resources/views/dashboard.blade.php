@extends('layouts.app')

@section('content')
@php $role = session('role'); @endphp

<!-- WELCOME -->
<div class="welcome-section">
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:0.5rem;">
        <div>
            <h1>Selamat datang, {{ session('nama') }}! 👋</h1>
            <p>{{ $role === 'pimpinan' ? 'Pantau kinerja operasional dapur MBG hari ini' : ($role === 'logistik' ? 'Kelola penerimaan dan penggunaan bahan baku' : 'Kelola perencanaan dan referensi data master') }}</p>
        </div>
        <div class="welcome-date">{{ now()->translatedFormat('l, d F Y') }}</div>
    </div>
</div>

{{-- ======================== --}}
{{-- ROLE: PIMPINAN --}}
{{-- ======================== --}}
@if($role === 'pimpinan')
<div class="row g-3 mb-4">
    <div class="col-md-4 col-6">
        <div class="stat-card">
            <div class="stat-icon orange">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
            </div>
            <div class="stat-info">
                <div class="stat-label">Butuh Review</div>
                <div class="stat-value">{{ $rencanaMenunggu ?? 0 }}</div>
                <div class="stat-desc">Rencana menunggu persetujuan</div>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-6">
        <div class="stat-card">
            <div class="stat-icon green">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
            </div>
            <div class="stat-info">
                <div class="stat-label">Penggunaan Hari Ini</div>
                <div class="stat-value">{{ $penggunaanHariIni ?? 0 }}</div>
                <div class="stat-desc">Total aktivitas penggunaan</div>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-6">
        <div class="stat-card">
            <div class="stat-icon pink">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
            </div>
            <div class="stat-info">
                <div class="stat-label">Stok Menipis</div>
                <div class="stat-value">{{ $stokMenipis->count() }}</div>
                <div class="stat-desc">Bahan perlu dipesan</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-8">
        <div class="card-modern h-100">
            <div class="card-header">📈 Penggunaan 7 Hari Terakhir</div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="chartPenggunaan"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-modern h-100">
            <div class="card-header">📋 Rencana Butuh Review</div>
            <div class="card-body" style="padding:0.75rem 1.25rem;">
                @forelse($rencanaReview ?? [] as $r)
                <div class="activity-item">
                    <div class="activity-dot" style="background:var(--pink-500);"></div>
                    <div class="activity-content">
                        <div class="activity-text">{{ $r->no_nota }} — {{ $r->user->nama ?? '-' }}</div>
                        <div class="activity-time">{{ \Carbon\Carbon::parse($r->created_at)->diffForHumans() }}</div>
                    </div>
                    <a href="{{ route('rencana.approval-detail', $r->rencana_id) }}" class="btn-modern btn-pink" style="padding:0.25rem 0.6rem;font-size:0.72rem;">Review</a>
                </div>
                @empty
                <div class="empty-state"><div class="empty-icon">&#10003;</div><div class="empty-text">Semua rencana sudah direview</div></div>
                @endforelse
                @if(($rencanaMenunggu ?? 0) > 5)
                <a href="{{ route('rencana.approval-index') }}" class="d-block text-center mt-2" style="font-size:0.78rem;color:var(--pink-500);">Lihat semua ({{ $rencanaMenunggu }})</a>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-6">
        <div class="card-modern">
            <div class="card-header">⚠️ Stok Bahan Menipis</div>
            <div class="card-body" style="padding:0.75rem 1.25rem;">
                @forelse($stokMenipis as $s)
                <div class="stock-alert-item">
                    <span class="stock-name">{{ $s->nama_bahan }}</span>
                    <div class="stock-bar">
                        <div class="stock-bar-fill" style="width:{{ $s->total_masuk > 0 ? ($s->stok_akhir / $s->total_masuk) * 100 : 0 }}%;background:var(--pink-500);"></div>
                    </div>
                    <span class="stock-pct" style="color:var(--pink-500);">{{ number_format($s->stok_akhir, 1) }} {{ $s->nama_satuan }}</span>
                </div>
                @empty
                <div class="empty-state"><div class="empty-icon">&#10003;</div><div class="empty-text">Semua stok bahan aman</div></div>
                @endforelse
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card-modern">
            <div class="card-header">📊 Ringkasan Operasional</div>
            <div class="card-body">
                <div class="row g-2">
                    <div class="col-6">
                        <div style="background:var(--color-navy-50);border-radius:10px;padding:0.85rem;text-align:center;">
                            <div style="font-size:0.7rem;color:var(--color-text-secondary);text-transform:uppercase;font-weight:600;">Penerimaan</div>
                            <div style="font-size:1.35rem;font-weight:700;color:var(--color-navy-800);margin-top:2px;">{{ \App\Models\Penerimaan::whereDate('created_at', today())->count() }}</div>
                            <div style="font-size:0.65rem;color:var(--color-text-secondary);">hari ini</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div style="background:var(--pink-50);border-radius:10px;padding:0.85rem;text-align:center;">
                            <div style="font-size:0.7rem;color:var(--color-text-secondary);text-transform:uppercase;font-weight:600;">Penggunaan</div>
                            <div style="font-size:1.35rem;font-weight:700;color:var(--color-navy-800);margin-top:2px;">{{ \App\Models\Penggunaan::whereDate('created_at', today())->count() }}</div>
                            <div style="font-size:0.65rem;color:var(--color-text-secondary);">hari ini</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div style="background:#e6f7e6;border-radius:10px;padding:0.85rem;text-align:center;">
                            <div style="font-size:0.7rem;color:var(--color-text-secondary);text-transform:uppercase;font-weight:600;">Aktif</div>
                            <div style="font-size:1.35rem;font-weight:700;color:#2b8442;margin-top:2px;">{{ \App\Models\Penggunaan::where('status', 'proses')->count() }}</div>
                            <div style="font-size:0.65rem;color:var(--color-text-secondary);">penggunaan berjalan</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div style="background:#fef3e2;border-radius:10px;padding:0.85rem;text-align:center;">
                            <div style="font-size:0.7rem;color:var(--color-text-secondary);text-transform:uppercase;font-weight:600;">Total Rencana</div>
                            <div style="font-size:1.35rem;font-weight:700;color:#e67e22;margin-top:2px;">{{ \App\Models\Rencana::count() }}</div>
                            <div style="font-size:0.65rem;color:var(--color-text-secondary);">semua status</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

{{-- ======================== --}}
{{-- ROLE: LOGISTIK --}}
{{-- ======================== --}}
@if($role === 'logistik')
<div class="row g-3 mb-4">
    <div class="col-md-3 col-6">
        <div class="stat-card">
            <div class="stat-icon green">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
            </div>
            <div class="stat-info">
                <div class="stat-label">Rencana Direview</div>
                <div class="stat-value">{{ $rencanaDireview ?? 0 }}</div>
                <div class="stat-desc">Hari ini</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stat-card">
            <div class="stat-icon navy">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
            </div>
            <div class="stat-info">
                <div class="stat-label">Penerimaan</div>
                <div class="stat-value">{{ $penerimaanHariIni ?? 0 }}</div>
                <div class="stat-desc">Hari ini</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stat-card">
            <div class="stat-icon orange">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8"/><path d="M12 18V6"/></svg>
            </div>
            <div class="stat-info">
                <div class="stat-label">Penggunaan Aktif</div>
                <div class="stat-value">{{ $penggunaanAktif ?? 0 }}</div>
                <div class="stat-desc">Belum selesai</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stat-card">
            <div class="stat-icon pink">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
            </div>
            <div class="stat-info">
                <div class="stat-label">Hari Ini</div>
                <div class="stat-value">{{ $penggunaanHariIni ?? 0 }}</div>
                <div class="stat-desc">Penggunaan tercatat</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-8">
        <div class="card-modern h-100">
            <div class="card-header">📈 Penggunaan 7 Hari Terakhir</div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="chartPenggunaan"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-modern h-100">
            <div class="card-header">🍳 Penggunaan Per Jenis</div>
            <div class="card-body">
                <div class="chart-container chart-container-sm">
                    <canvas id="chartJenis"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-6">
        <div class="card-modern">
            <div class="card-header">✅ Rencana Siap Ditindaklanjuti</div>
            <div class="card-body" style="padding:0.75rem 1.25rem;">
                @forelse($rencanaSiap ?? [] as $r)
                <div class="activity-item">
                    <div class="activity-dot" style="background:var(--color-green, #2b8442);"></div>
                    <div class="activity-content">
                        <div class="activity-text">{{ $r->no_nota }}</div>
                        <div class="activity-time">Disetujui {{ \Carbon\Carbon::parse($r->approved_at)->diffForHumans() }}</div>
                    </div>
                    <a href="{{ route('penerimaan.create', $r->rencana_id) }}" class="btn-modern btn-green" style="padding:0.25rem 0.6rem;font-size:0.72rem;">Terima</a>
                </div>
                @empty
                <div class="empty-state"><div class="empty-icon">&#8987;</div><div class="empty-text">Belum ada rencana baru yang direview</div></div>
                @endforelse
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card-modern">
            <div class="card-header">🏁 Penggunaan Selesai Hari Ini</div>
            <div class="card-body" style="padding:0.75rem 1.25rem;">
                @forelse($penggunaanSelesai ?? [] as $p)
                <div class="activity-item">
                    <div class="activity-dot" style="background:#2b8442;"></div>
                    <div class="activity-content">
                        <div class="activity-text">{{ ucfirst($p->jenis_penggunaan) }} — {{ $p->jumlah_porsi }} porsi</div>
                        <div class="activity-time">Selesai {{ \Carbon\Carbon::parse($p->completed_at)->diffForHumans() }}</div>
                    </div>
                </div>
                @empty
                <div class="empty-state"><div class="empty-icon">&#8987;</div><div class="empty-text">Belum ada penggunaan yang selesai hari ini</div></div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endif

{{-- ======================== --}}
{{-- ROLE: AKUNTANSI --}}
{{-- ======================== --}}
@if($role === 'akuntansi')
<div class="row g-3 mb-4">
    <div class="col-md-4 col-6">
        <div class="stat-card">
            <div class="stat-icon green">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
            </div>
            <div class="stat-info">
                <div class="stat-label">Rencana Direview</div>
                <div class="stat-value">{{ $rencanaDireview ?? 0 }}</div>
                <div class="stat-desc">Total disetujui</div>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-6">
        <div class="stat-card">
            <div class="stat-icon navy">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8"/><path d="M12 18V6"/></svg>
            </div>
            <div class="stat-info">
                <div class="stat-label">Penggunaan Selesai</div>
                <div class="stat-value">{{ $penggunaanSelesai ?? 0 }}</div>
                <div class="stat-desc">Total completed</div>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-6">
        <div class="stat-card">
            <div class="stat-icon orange">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
            </div>
            <div class="stat-info">
                <div class="stat-label">Total Pengeluaran</div>
                <div class="stat-value" style="font-size:1.15rem;">Rp {{ number_format($totalPengeluaran ?? 0, 0, ',', '.') }}</div>
                <div class="stat-desc">Dari penerimaan selesai</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-5">
        <div class="card-modern h-100">
            <div class="card-header">📊 Status Rencana</div>
            <div class="card-body">
                <div class="chart-container chart-container-sm">
                    <canvas id="chartStatus"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-7">
        <div class="card-modern h-100">
            <div class="card-header">📈 Penggunaan 7 Hari Terakhir</div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="chartPenggunaan"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-6">
        <div class="card-modern">
            <div class="card-header">📋 Rencana Terbaru</div>
            <div class="card-body" style="padding:0.75rem 1.25rem;">
                @forelse($rencanaTerbaru ?? [] as $r)
                <div class="activity-item">
                    <div class="activity-dot" style="background:{{ $r->status === 'disetujui' ? '#2b8442' : ($r->status === 'menunggu' ? '#e67e22' : '#dc3545') }};"></div>
                    <div class="activity-content">
                        <div class="activity-text">{{ $r->no_nota }}
                            <span class="badge-modern {{ $r->status === 'disetujui' ? 'badge-green' : ($r->status === 'menunggu' ? 'badge-orange' : 'badge-red') }}" style="margin-left:0.4rem;">{{ $r->status }}</span>
                        </div>
                        <div class="activity-time">{{ $r->user->nama ?? '-' }} — {{ \Carbon\Carbon::parse($r->created_at)->diffForHumans() }}</div>
                    </div>
                </div>
                @empty
                <div class="empty-state"><div class="empty-text">Belum ada rencana</div></div>
                @endforelse
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card-modern">
            <div class="card-header">🏁 Penggunaan Selesai Terbaru</div>
            <div class="card-body" style="padding:0.75rem 1.25rem;">
                @forelse($penggunaanTerbaru ?? [] as $p)
                <div class="activity-item">
                    <div class="activity-dot" style="background:#2b8442;"></div>
                    <div class="activity-content">
                        <div class="activity-text">{{ ucfirst($p->jenis_penggunaan) }} — {{ $p->jumlah_porsi }} porsi</div>
                        <div class="activity-time">Selesai {{ \Carbon\Carbon::parse($p->completed_at)->diffForHumans() }} oleh {{ $p->user->nama ?? '-' }}</div>
                    </div>
                </div>
                @empty
                <div class="empty-state"><div class="empty-icon">&#8987;</div><div class="empty-text">Belum ada penggunaan yang selesai</div></div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endif

<!-- STOK MENIPIS (for logistik & akuntansi too) -->
@if(in_array($role, ['logistik', 'akuntansi']))
<div class="row g-3 mt-2">
    <div class="col-12">
        <div class="card-modern">
            <div class="card-header">⚠️ Stok Bahan Menipis</div>
            <div class="card-body" style="padding:0.75rem 1.25rem;">
                @forelse($stokMenipis as $s)
                <div class="stock-alert-item">
                    <span class="stock-name">{{ $s->nama_bahan }}</span>
                    <div class="stock-bar">
                        <div class="stock-bar-fill" style="width:{{ $s->total_masuk > 0 ? ($s->stok_akhir / $s->total_masuk) * 100 : 0 }}%;background:var(--pink-500);"></div>
                    </div>
                    <span class="stock-pct" style="color:var(--pink-500);">{{ number_format($s->stok_akhir, 1) }} {{ $s->nama_satuan }}</span>
                </div>
                @empty
                <div class="empty-state"><div class="empty-icon">&#10003;</div><div class="empty-text">Semua stok bahan aman</div></div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    @if(isset($chartLabels) && count($chartLabels) > 0)
    new Chart(document.getElementById('chartPenggunaan'), {
        type: 'line',
        data: {
            labels: @json($chartLabels),
            datasets: [{
                label: 'Penggunaan',
                data: @json($chartData),
                borderColor: '#d63384',
                backgroundColor: 'rgba(214, 51, 132, 0.1)',
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#d63384',
                pointRadius: 4,
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { stepSize: 1, font: { size: 11 } }, grid: { color: 'rgba(0,0,0,0.05)' } },
                x: { ticks: { font: { size: 11 } }, grid: { display: false } }
            }
        }
    });
    @endif

    @if(isset($jenisLabels) && count($jenisLabels) > 0)
    new Chart(document.getElementById('chartJenis'), {
        type: 'doughnut',
        data: {
            labels: @json($jenisLabels),
            datasets: [{
                data: @json($jenisData),
                backgroundColor: ['#0d2137', '#d63384', '#2b8442', '#e67e22'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom', labels: { padding: 12, font: { size: 11 }, usePointStyle: true } }
            },
            cutout: '65%'
        }
    });
    @endif

    @if(isset($statusLabels) && count($statusLabels) > 0)
    new Chart(document.getElementById('chartStatus'), {
        type: 'pie',
        data: {
            labels: @json($statusLabels),
            datasets: [{
                data: @json($statusData),
                backgroundColor: ['#2b8442', '#e67e22', '#dc3545', '#17a2b8'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom', labels: { padding: 12, font: { size: 11 }, usePointStyle: true } }
            }
        }
    });
    @endif
});
</script>
@endsection
