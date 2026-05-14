<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengumuman Terbaru - SMP YPK Kotaraja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f8fafc; }
        .hero { background: linear-gradient(135deg, #1e3a8a, #3b82f6); color: white; padding: 80px 0; }
        .announcement-card { transition: all 0.3s; }
        .announcement-card:hover { transform: translateY(-5px); box-shadow: 0 20px 40px rgba(0,0,0,0.1); }
        .ann-img { height: 200px; object-fit: cover; }
        .navbar { background: rgba(30,58,138,0.95); backdrop-filter: blur(10px); }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('siswa.dashboard') }}">
                <i class="fas fa-home me-2"></i>SMP YPK Kotaraja
            </a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="{{ route('siswa.dashboard') }}">Dashboard</a>
                <a class="nav-link active" href="#">Pengumuman</a>
                <a class="nav-link" href="{{ route('galeri.indexPublic') }}">Galeri</a>
                <a class="nav-link" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </div>
        </div>
    </nav>

    <!-- Hero -->
    <section class="hero text-center">
        <div class="container">
            <h1 class="display-4 fw-bold mb-4"><i class="fas fa-bullhorn me-3"></i>Pengumuman Sekolah</h1>
            <p class="lead mb-0">Informasi terbaru dari SMP YPK Kotaraja</p>
        </div>
    </section>

    <div class="container py-5 mt-5">
        <div class="row g-4">
            @forelse ($pengumumans as $pengumuman)
                <div class="col-lg-6 col-xl-4">
                    <div class="card announcement-card shadow-lg h-100 border-0 overflow-hidden rounded-4">
                        @if ($pengumuman->gambar)
                            <img src="{{ Storage::url($pengumuman->gambar) }}" class="card-img-top ann-img" alt="{{ $pengumuman->judul }}">
                        @endif
                        <div class="card-body p-4">
                            <h5 class="card-title fw-bold text-primary mb-3">{{ $pengumuman->judul }}</h5>
                            <p class="card-text">{{ Str::limit($pengumuman->description, 150) }}</p>
                            <div class="d-flex justify-content-between align-items-center mt-auto">
                                <small class="text-muted">
                                    <i class="fas fa-calendar me-1"></i> {{ $pengumuman->created_at->format('d M Y') }}
                                </small>
                                <span class="badge bg-success">Aktif</span>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <i class="fas fa-bullhorn fa-5x text-muted mb-4"></i>
                    <h4>Belum ada pengumuman</h4>
                    <p class="text-muted">Silakan cek kembali nanti</p>
                </div>
            @endforelse
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

