<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Auth | SMP YPK Kotaraja')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #2563eb;
            --secondary: #1e40af;
            --glass-bg: rgba(255,255,255,0.1);
            --glass-border: rgba(255,255,255,0.2);
        }
        * { font-family: 'Nunito', sans-serif; }
        body {
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSNznjmULrRlqmzahKBSHxdZMFWOSSwjTiFbQ&s') center/cover fixed;
            min-height: 100vh;
        }
        .glass { background: var(--glass-bg); backdrop-filter: blur(20px); border: 1px solid var(--glass-border); border-radius: 20px; box-shadow: 0 25px 50px rgba(0,0,0,0.2); color: white; }
        .navbar { backdrop-filter: blur(20px); background: rgba(37,99,235,0.95) !important; box-shadow: 0 10px 30px rgba(37,99,235,0.3); }
        .btn-primary { background: var(--primary); border: none; border-radius: 10px; }
        .form-control { background: rgba(255,255,255,0.9); border: 1px solid rgba(255,255,255,0.3); border-radius: 10px; color: #333; }
        .form-control:focus { background: rgba(255,255,255,1); border-color: var(--primary); box-shadow: 0 0 0 0.2rem rgba(37,99,235,0.25); }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand fw-bold fs-3" href="/">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSNznjmULrRlqmzahKBSHxdZMFWOSSwjTiFbQ&s" alt="Logo SMP YPK Kotaraja" style="height: 40px; width: auto; border-radius: 8px;">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto gap-3">
                    <li class="nav-item"><a class="nav-link fw-medium" href="/">Home</a></li>
                    <li class="nav-item"><a class="nav-link fw-medium" href="/pengumuman">Pengumuman</a></li>
                    <li class="nav-item"><a class="nav-link fw-medium" href="/galeri">Galeri</a></li>
                    <li class="nav-item"><a class="nav-link fw-medium" href="/ppdb">PPDB</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="d-flex align-items-center min-vh-100">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
