<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPDB SMP YPK Kotaraja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { 
            font-family: 'Inter', sans-serif;
            text-decoration: none !important;
        }
        body { background: #f8fafc; color: #111827; }
        .navbar-simple { background: white; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .hero-section { background: linear-gradient(rgba(30,58,138,0.9), rgba(30,58,138,0.8)), url('{{ asset("images/ppdb-bg.jpg") }}'); background-size: cover; background-position: center; padding: 120px 0; color: white; }
        .logo-hero { width: 100px; height: 100px; border-radius: 50%; object-fit: cover; margin-bottom: 1.2rem; box-shadow: 0 8px 20px rgba(0,0,0,0.3); }
        .hero-title { font-size: 2.2rem; font-weight: 700; margin-bottom: 0.6rem; line-height: 1.2; }
        .hero-subtitle { font-size: 1.5rem; font-weight: 600; color: #fde047; margin-bottom: 1rem; }
        .hero-text { font-size: 1.1rem; opacity: 0.95; margin-bottom: 2rem; max-width: 600px; }
        .btn-pro { padding: 12px 30px; font-weight: 600; border-radius: 8px; transition: all 0.25s ease; font-size: 1rem; text-transform: uppercase; letter-spacing: 0.3px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); text-decoration: none !important; border-bottom: none !important; }
        .btn-gold { background: #f8b500; border: none; color: #111827; }
        .btn-gold:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(248,181,0,0.4); }
        .btn-clear { background: transparent; color: white; border: 2px solid rgba(255,255,255,0.9); }
        .btn-clear:hover { background: rgba(255,255,255,0.1); transform: translateY(-2px); }
        .footer-simple { background: #111827; color: white; }
        .chat-simple { position: fixed; bottom: 20px; right: 20px; width: 56px; height: 56px; background: #f8b500; color: #111827; border-radius: 50%; font-size: 1.4rem; box-shadow: 0 8px 20px rgba(248,181,0,0.4); transition: all 0.3s ease; z-index: 1000; display: flex; align-items: center; justify-content: center; text-decoration: none !important; }
        .chat-simple:hover { transform: translateY(-4px) scale(1.05); }
        @media (max-width: 768px) { .hero-title { font-size: 1.8rem; } .hero-subtitle { font-size: 1.3rem; } .hero-buttons { flex-direction: column; gap: 1rem !important; } .logo-hero { width: 85px; height: 85px; } }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-simple fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">
                <img src="{{ asset('images/logo smp ypk.jpg') }}" alt="SMP YPK Kotaraja" style="height: 38px; width: 38px; border-radius: 50%; object-fit: cover; margin-right: 8px;">
                SMP YPK Kotaraja
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link fw-medium px-3 py-2 rounded hover:bg-light" href="#home">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-medium px-3 py-2 rounded hover:bg-light" href="{{ route('ppdb.pengumuman') }}">Hasil Seleksi</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-warning px-4 py-2 fw-medium rounded ms-2" href="{{ route('login') }}">Login Siswa</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero -->
    <section id="home" class="hero-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-9 text-center">
                    <img src="{{ asset('images/logo smp ypk.jpg') }}" class="logo-hero img-fluid" alt="SMP YPK Kotaraja">
                    <h1 class="hero-title">Selamat Datang di Website</h1>
                    <h2 class="hero-subtitle">SMP YPK Kotaraja</h2>
                    <p class="hero-text text-center mx-auto">
                        Sistem Penerimaan Peserta Didik Baru (PPDB) Tahun Ajaran 2026/2027
                    </p>
                    <div class="hero-buttons d-flex flex-wrap justify-content-center gap-3">
                        <a href="{{ route('login') }}" class="btn-pro btn-gold">
                            <i class="fas fa-user-plus me-2"></i>Daftar
                        </a>
                        <a href="{{ route('ppdb.pengumuman') }}" class="btn-pro btn-clear">
                            <i class="fas fa-list me-2"></i>Hasil
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer-simple py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <img src="{{ asset('images/logo smp ypk.jpg') }}" alt="SMP YPK Kotaraja" style="height: 45px; border-radius: 50%; object-fit: cover;" class="mb-2">
                    <h6 class="fw-bold mb-2">SMP YPK Kotaraja</h6>
                    <p class="mb-3 opacity-75 small">Jl. Kotaraja No. 1, Jayapura</p>
                    <div class="d-flex gap-2 mb-3">
                        <a href="#" class="btn btn-light btn-sm rounded-circle p-2">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="btn btn-light btn-sm rounded-circle p-2">
                            <i class="fab fa-instagram"></i>
                        </a>
                    </div>
                </div>
                <div class="col-md-3">
                    <h6 class="fw-bold mb-3">Kontak</h6>
                    <p class="small mb-1 opacity-75 d-flex">
                        <i class="fas fa-phone me-2 mt-1"></i>(0967) 551234
                    </p>
                    <p class="small mb-1 opacity-75 d-flex">
                        <i class="fas fa-envelope me-2 mt-1"></i>ppdb@ypkkotaraja.sch.id
                    </p>
                </div>
                <div class="col-md-3">
                    <h6 class="fw-bold mb-3">Links</h6>
                    <p class="small mb-1 opacity-75 d-flex">
                        <i class="fas fa-list me-2 mt-1"></i>Hasil Seleksi
                    </p>
                    <p class="small opacity-75 d-flex">
                        <i class="fas fa-shield-alt me-2 mt-1"></i>Admin
                    </p>
                </div>
            </div>
            <hr class="opacity-25 my-3">
            <p class="text-center small opacity-75 mb-0">© 2026 SMP YPK Kotaraja. PPDB Online.</p>
        </div>
    </footer>

    <a href="https://wa.me/62967551234" class="chat-simple" target="_blank" rel="noopener">
        <i class="fab fa-whatsapp"></i>
    </a>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

