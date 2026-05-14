<!DOCTYPE html>
<html>
<head>
<title>Pengumuman Hasil Seleksi PPDB SMP YPK Kotaraja Jayapura</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="text-center mb-5">
            <h1 class="display-4 text-success"><i class="fas fa-trophy"></i> PENGUMUMAN HASIL SELEKSI</h1>
            <p class="lead">Selamat kepada yang lulus! Daftar ulang 15 Juli 2026</p>
        </div>
        
        @if($lulus->count() > 0)
            <div class="row">
                @foreach($lulus as $p)
                <div class="col-md-4 mb-4">
                    <div class="card border-success shadow">
                        <div class="card-body">
                            <h5 class="card-title text-success">{{ $p->calonSiswa->nama_lengkap }}</h5>
                            <p class="card-text">NISN: {{ $p->calonSiswa->nisn }}</p>
                            <p class="card-text small">Tanggal Daftar: {{ $p->tanggal_daftar->format('d/m/Y') }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="alert alert-info text-center">
                <h4>Pengumuman belum diumumkan</h4>
                <p>Silakan tunggu pengumuman resmi dari panitia PPDB.</p>
            </div>
        @endif
    </div>
</body>
</html>
