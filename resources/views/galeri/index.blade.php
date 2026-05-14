<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri Kegiatan - SMP YPK Kotaraja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f8fafc; }
        .hero { background: linear-gradient(135deg, #1e3a8a, #3b82f6); color: white; padding: 80px 0; }
        .gallery-img { height: 250px; object-fit: cover; transition: transform 0.3s; }
        .gallery-card:hover .gallery-img { transform: scale(1.05); }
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
                <a class="nav-link" href="{{ route('pengumuman.indexPublic') }}">Pengumuman</a>
                <a class="nav-link active" href="#">Galeri</a>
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
            <h1 class="display-4 fw-bold mb-4">Galeri Kegiatan Sekolah</h1>
            <p class="lead mb-0">Momen-momen indah kegiatan belajar mengajar di SMP YPK Kotaraja</p>
        </div>
    </section>

    <div class="container py-5 mt-5">
        <div class="row g-4">
            @forelse ($galeris as $galeri)
                <div class="col-lg-4 col-md-6">
                    <div class="card gallery-card shadow-lg h-100 rounded-4 overflow-hidden">
                        @if ($galeri->gambar)
                            <img src="{{ Storage::url($galeri->gambar) }}" class="card-img-top gallery-img" alt="{{ $galeri->judul }}">
                        @else
                            <div class="gallery-img bg-secondary d-flex align-items-center justify-content-center">
                                <i class="fas fa-image fa-3x text-muted"></i>
                            </div>
                        @endif
                        <div class="card-body">
                            <h5 class="card-title fw-bold">{{ $galeri->judul }}</h5>
                            <p class="card-text text-muted">{{ Str::limit($galeri->deskripsi, 120) }}</p>
                            <small class="text-muted">{{ $galeri->created_at->format('d M Y') }}</small>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <i class="fas fa-images fa-5x text-muted mb-4"></i>
                    <h4>Belum ada galeri kegiatan</h4>
                    <p class="text-muted">Segera akan diupdate oleh admin</p>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="row mt-5">
            <div class="col-12">
                {{ $galeris->links() }}
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

