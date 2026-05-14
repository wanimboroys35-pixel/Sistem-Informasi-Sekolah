@extends('layouts.main')
@section('title', 'Admin Dashboard - Modern')

@section('style')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.min.js" rel="stylesheet">
<style>
:root {
    --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    --glass-bg: rgba(255,255,255,0.1);
    --glass-border: rgba(255,255,255,0.2);
    --shadow-lg: 0 25px 50px -12px rgba(0,0,0,0.25);
}
* { font-family: 'Inter', sans-serif; }
.section { background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%); min-height: 100vh; }
.glass-card {
    backdrop-filter: blur(20px);
    background: var(--glass-bg);
    border: 1px solid var(--glass-border);
    border-radius: 24px;
    box-shadow: var(--shadow-lg);
    animation: floatIn 1s ease-out;
    position: relative; overflow: hidden;
    transition: all 0.3s ease;
}
.glass-card:hover { transform: translateY(-10px); box-shadow: 0 35px 60px -12px rgba(0,0,0,0.3); }
@keyframes floatIn { from { transform: translateY(30px) scale(0.95); opacity: 0; } to { transform: translateY(0) scale(1); opacity: 1; } }
.glass-card::before {
    content: ''; position: absolute; top: 0; left: 0; right: 0; height: 4px;
    background: var(--primary-gradient);
}
.card-title { color: white; font-weight: 700; font-size: 1.3rem; margin-bottom: 0.5rem; }
.card-number { color: white; font-size: 2.5rem; font-weight: 800; }
.icon-large { font-size: 3rem; opacity: 0.8; }
.chart-container { height: 300px; position: relative; }
.table-modern th { color: white; font-weight: 600; border: none; }
.table-modern td { color: rgba(255,255,255,0.9); border-color: rgba(255,255,255,0.1); }
.floating-shapes { position: fixed; top: 0; left: 0; width: 100%; height: 100%; pointer-events: none; z-index: -1; }
.shape { position: absolute; border-radius: 50%; background: rgba(255,255,255,0.05); animation: float 20s infinite linear; }
.shape:nth-child(1) { width: 80px; height: 80px; top: 20%; left: 10%; animation-delay: 0s; }
.shape:nth-child(2) { width: 120px; height: 120px; top: 60%; right: 20%; animation-delay: -10s; }
@keyframes float { 0%, 100% { transform: translateY(0) rotate(0deg); } 50% { transform: translateY(-20px) rotate(180deg); } }
</style>
@endsection

@section('content')
<div class="floating-shapes">
    <div class="shape"></div>
    <div class="shape"></div>
    <div class="shape"></div>
</div>
<div class="section-body">
    <div class="row mb-5">
        <div class="col-12">
            <div class="hero-section text-center p-5 glass-card">
                <h1 class="display-4 fw-bold text-white mb-3" style="background: var(--primary-gradient); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Welcome Back, Admin!</h1>
                <p class="lead opacity-90">Kelola sistem informasi sekolah dengan mudah dan modern.</p>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-5">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card h-100 glass-card p-4">
                <div class="d-flex align-items-center">
                    <div class="icon-large text-primary me-3">
                        <i class="fas fa-users"></i>
                    </div>
                    <div>
                        <h5 class="card-title">Total Siswa</h5>
                        <div class="card-number">{{ number_format($siswa) }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card h-100 glass-card p-4">
                <div class="d-flex align-items-center">
                    <div class="icon-large text-success me-3">
                        <i class="fas fa-book-open"></i>
                    </div>
                    <div>
                        <h5 class="card-title">Mata Pelajaran</h5>
                        <div class="card-number">{{ number_format($mapel) }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card h-100 glass-card p-4">
                <div class="d-flex align-items-center">
                    <div class="icon-large text-warning me-3">
                        <i class="fas fa-chalkboard-teacher"></i>
                    </div>
                    <div>
                        <h5 class="card-title">Guru</h5>
                        <div class="card-number">{{ number_format($guru) }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card h-100 glass-card p-4">
                <div class="d-flex align-items-center">
                    <div class="icon-large text-info me-3">
                        <i class="fas fa-layer-group"></i>
                    </div>
                    <div>
                        <h5 class="card-title">Kelas</h5>
                        <div class="card-number">{{ number_format($kelas) }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card h-100 glass-card p-4">
                <div class="d-flex align-items-center">
                    <div class="icon-large text-success me-3">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div>
                        <h5 class="card-title">Siswa Bulan Ini</h5>
                        <div class="card-number">{{ number_format($siswaBulanIni) }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card h-100 glass-card p-4">
                <div class="d-flex align-items-center">
                    <div class="icon-large text-primary me-3">
                        <i class="fas fa-bullhorn"></i>
                    </div>
                    <div>
                        <h5 class="card-title">Pengumuman Aktif</h5>
                        <div class="card-number">{{ number_format($pengumumanCount) }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-6 col-md-6 mb-4">
            <div class="card glass-card p-4">
                <h5 class="card-title mb-4">Distribusi Data (Pie Chart)</h5>
                <div class="chart-container">
                    <canvas id="pieChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Siswa & Pengumuman -->
    <div class="row">
        <div class="col-lg-8 mb-4">
            <div class="card glass-card p-4">
                <h5 class="card-title mb-4">Siswa Terbaru</h5>
                <div class="table-responsive">
                    <table class="table table-modern table-hover">
                        <thead>
                            <tr>
                                <th>NIS</th>
                                <th>Nama</th>
                                <th>Kelas</th>
                                <th>Tgl Daftar</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($siswaBaru as $s)
                            <tr>
                                <td>{{ $s->nis }}</td>
                                <td>{{ $s->nama }}</td>
                                <td>{{ $s->kelas->nama_kelas ?? 'N/A' }}</td>
                                <td>{{ $s->created_at->format('d M Y') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-white-50">Belum ada siswa</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-4 mb-4">
            <div class="card glass-card p-4 h-100">
                <h5 class="card-title mb-4">Quick Stats Trend</h5>
                <div class="chart-container">
                    <canvas id="lineChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Pie Chart
    const pieCtx = document.getElementById('pieChart').getContext('2d');
    new Chart(pieCtx, {
        type: 'pie',
        data: {
            labels: ['Siswa', 'Guru', 'Kelas', 'Mapel'],
            datasets: [{
                data: [{{ $siswa }}, {{ $guru }}, {{ $kelas }}, {{ $mapel }}],
                backgroundColor: ['#3b82f6', '#10b981', '#f59e0b', '#ef4444']
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'bottom', labels: { color: 'white' } } }
        }
    });

    // Line Chart (dummy trend)
    const lineCtx = document.getElementById('lineChart').getContext('2d');
    new Chart(lineCtx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei'],
            datasets: [{
                label: 'Siswa Baru',
                data: [12, 19, 3, 5, {{ $siswaBulanIni }}],
                borderColor: '#667eea',
                backgroundColor: 'rgba(102, 126, 234, 0.1)',
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { labels: { color: 'white' } } },
            scales: { y: { beginAtZero: true, ticks: { color: 'white' }, grid: { color: 'rgba(255,255,255,0.1)' } }, x: { ticks: { color: 'white' }, grid: { color: 'rgba(255,255,255,0.1)' } } }
        }
    });
});
</script>
@endsection
