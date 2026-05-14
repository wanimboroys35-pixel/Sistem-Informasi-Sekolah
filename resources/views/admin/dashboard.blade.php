<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - PPDB SMP YPK Kotaraja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">Admin PPDB</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
            </div>
        </div>
    </nav>

    <div class="container-fluid mt-4">
        <div class="row">
            <div class="col-md-3">
                <div class="list-group">
                    <a href="/ppdb/admin" class="list-group-item list-group-item-action active">
                        <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                    </a>
                    <a href="/ppdb/admin/pendaftar" class="list-group-item list-group-item-action">
                        <i class="fas fa-users me-2"></i>Data Pendaftar
                    </a>
                    <a href="/ppdb/admin/verifikasi" class="list-group-item list-group-item-action">
                        <i class="fas fa-check-circle me-2"></i>Verifikasi
                    </a>
                    <a href="/ppdb/pengumuman" class="list-group-item list-group-item-action">
                        <i class="fas fa-bullhorn me-2"></i>Pengumuman
                    </a>
                    <a href="/ppdb/galeri" class="list-group-item list-group-item-action">
                        <i class="fas fa-images me-2"></i>Galeri
                    </a>
                </div>
            </div>
            <div class="col-md-9">
                <h2>Dashboard Admin</h2>
                <div class="row g-4">
                    <div class="col-md-3">
                        <div class="card border-0 shadow">
                            <div class="card-body text-center">
                                <i class="fas fa-user-graduate fa-3x text-primary mb-3"></i>
                                <h4>150</h4>
                                <p class="text-muted">Total Pendaftar</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-0 shadow">
                            <div class="card-body text-center">
                                <i class="fas fa-check fa-3x text-success mb-3"></i>
                                <h4>45</h4>
                                <p class="text-muted">Diterima</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-0 shadow">
                            <div class="card-body text-center">
                                <i class="fas fa-times fa-3x text-danger mb-3"></i>
                                <h4>12</h4>
                                <p class="text-muted">Ditolak</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-0 shadow">
                            <div class="card-body text-center">
                                <i class="fas fa-clock fa-3x text-warning mb-3"></i>
                                <h4>93</h4>
                                <p class="text-muted">Menunggu</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
