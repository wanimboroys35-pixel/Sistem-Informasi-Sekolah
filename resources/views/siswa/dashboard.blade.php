<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa PPDB - SMP YPK Kotaraja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-blue: #1e3a8a;
            --secondary-gold: #d97706;
            --light-bg: #f8fafc;
            --shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        * { font-family: 'Inter', sans-serif; }
        body { background: var(--light-bg); }
        .dashboard-card { border-radius: 20px; box-shadow: var(--shadow); transition: all 0.3s ease; }
        .dashboard-card:hover { transform: translateY(-5px); }
        .form-section { background: white; border-radius: 20px; box-shadow: var(--shadow); padding: 2rem; margin-bottom: 2rem; }
        .timeline-item { position: relative; padding-left: 30px; margin-bottom: 2rem; }
        .timeline-number { position: absolute; left: -15px; top: 0; width: 30px; height: 30px; background: var(--primary-blue); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 0.9rem; }
        .status-badge { font-size: 1.2rem; padding: 1rem 2rem; }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark" style="background: linear-gradient(135deg, var(--primary-blue), #1e40af); box-shadow: 0 4px 20px rgba(30,58,138,0.3);">
        <div class="container">
            <a class="navbar-brand fw-bold fs-4" href="#">
                <i class="fas fa-graduation-cap me-2"></i>SMP YPK Kotaraja
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#status">Status</a></li>
                    <li class="nav-item"><a class="nav-link" href="#form">Form</a></li>
                    <li class="nav-item"><a class="nav-link" href="#jadwal">Jadwal</a></li>
                    <li class="nav-item"><a class="nav-link" href="/pengumuman">Pengumuman</a></li>
                    <li class="nav-item"><a class="nav-link" href="/galeri">Galeri</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle me-1"></i>{{ Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fas fa-sign-out-alt me-2"></i>Logout
                            </a></li>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid py-4">
        <!-- Status Overview -->
        <section id="status" class="mb-5">
            <h3 class="fw-bold mb-4"><i class="fas fa-chart-line text-primary me-2"></i>Status & Ringkasan</h3>
            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="dashboard-card text-center h-100 border-start border-primary border-5 p-4">
                        <i class="fas fa-clipboard-check fa-3x text-primary mb-3"></i>
                        <h4 class="fw-bold mb-1">Status Pendaftaran</h4>
                        <div class="status-badge bg-warning text-dark py-3 px-4 rounded-pill mb-2 d-inline-block">
                            Menunggu Verifikasi
                        </div>
                        <small class="text-muted">Admin akan review dalam 24 jam</small>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="dashboard-card text-center h-100 border-start border-success border-5 p-4 bg-light">
                        <i class="fas fa-file-upload fa-3x text-success mb-3"></i>
                        <h4 class="fw-bold mb-1">Berkas Upload</h4>
                        <div class="h2 fw-bold text-success mb-2">0/3</div>
                        <div class="progress mb-2" style="height: 8px;">
                            <div class="progress-bar" style="width: 0%"></div>
                        </div>
                        <small class="text-muted">Foto • KK • Ijazah</small>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="dashboard-card text-center h-100 border-start border-info border-5 p-4">
                        <i class="fas fa-calendar-alt fa-3x text-info mb-3"></i>
                        <h4 class="fw-bold mb-1">Pendaftaran Dibuka</h4>
                        <div class="h3 text-info mb-2">1 Juni 2026</div>
                        <small class="text-muted">s.d 30 Juni 2026</small>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="dashboard-card text-center h-100 border-start border-warning border-5 p-4">
                        <i class="fas fa-list fa-3x text-warning mb-3"></i>
                        <h4 class="fw-bold mb-1">Pengumuman</h4>
                        <a href="{{ route('ppdb.pengumuman') }}" class="btn btn-warning btn-lg w-100">
                            <i class="fas fa-eye me-1"></i>Lihat Hasil
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Jadwal Section -->
        <section id="jadwal" class="mb-5">
            <h3 class="fw-bold mb-4"><i class="fas fa-calendar-alt text-primary me-2"></i>Jadwal Lengkap PPDB 2026/2027</h3>
            <div class="row g-3">
                <div class="col-md-6 col-lg-3">
                    <div class="dashboard-card p-4 h-100">
                        <div class="timeline-number bg-primary text-white">1</div>
                        <h5 class="fw-bold">Pendaftaran Online</h5>
                        <p class="mb-2">1 Juni - 30 Juni 2026</p>
                        <small class="text-muted">Isi form melalui dashboard ini</small>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="dashboard-card p-4 h-100">
                        <div class="timeline-number bg-info text-white">2</div>
                        <h5 class="fw-bold">Seleksi Administrasi</h5>
                        <p class="mb-2">1 - 5 Juli 2026</p>
                        <small class="text-muted">Review berkas oleh panitia</small>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="dashboard-card p-4 h-100">
                        <div class="timeline-number bg-success text-white">3</div>
                        <h5 class="fw-bold">Pengumuman Hasil</h5>
                        <p class="mb-2">10 Juli 2026</p>
                        <small class="text-muted">Cek di halaman pengumuman</small>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="dashboard-card p-4 h-100">
                        <div class="timeline-number bg-warning text-white">4</div>
                        <h5 class="fw-bold">Daftar Ulang</h5>
                        <p class="mb-2">15 - 20 Juli 2026</p>
                        <small class="text-muted">Datang ke sekolah dengan berkas fisik</small>
                    </div>
                </div>
            </div>
        </section>

        <!-- PPDB Form -->
        <section id="form" class="mb-5">
            <div class="row">
                <div class="col-12">
                    <div class="form-section">
                        <div class="row align-items-center mb-4">
                            <div class="col">
                                <h3 class="fw-bold text-primary mb-0">
                                    <i class="fas fa-edit me-2"></i>Formulir Pendaftaran PPDB
                                </h3>
                            </div>
                            <div class="col-auto">
                                <span class="badge bg-success fs-6 px-3 py-2">Lengkapi Semua Field</span>
                            </div>
                        </div>

                        @if (session('info'))
                            <div class="alert alert-info mb-4">
                                <i class="fas fa-info-circle me-2"></i>{{ session('info') }}
                            </div>
                        @endif

                        <form action="{{ route('siswa.ppdb.store') }}" method="POST" enctype="multipart/form-data" id="ppdbForm" class="row g-4">
                            @csrf
                            <input type="hidden" name="user_id" value="{{ Auth::id() }}">

                            <!-- Data Calon Siswa -->
                            <div class="col-12">
                                <h5 class="fw-bold border-bottom border-primary pb-2 mb-4">
                                    <i class="fas fa-user-graduate me-2 text-primary"></i>Data Calon Siswa
                                </h5>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">NISN <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-lg @error('nisn') is-invalid @enderror" name="nisn" value="{{ old('nisn') }}" required maxlength="20">
                                @error('nisn') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-lg @error('nama_lengkap') is-invalid @enderror" name="nama_lengkap" value="{{ old('nama_lengkap') }}" required>
                                @error('nama_lengkap') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Tempat Lahir <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-lg @error('tempat_lahir') is-invalid @enderror" name="tempat_lahir" value="{{ old('tempat_lahir') }}" required>
                                @error('tempat_lahir') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Tanggal Lahir <span class="text-danger">*</span></label>
                                <input type="date" class="form-control form-control-lg @error('tanggal_lahir') is-invalid @enderror" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" required max="{{ date('Y-m-d') }}">
                                @error('tanggal_lahir') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Jenis Kelamin <span class="text-danger">*</span></label>
                                <select class="form-select form-control-lg @error('jenis_kelamin') is-invalid @enderror" name="jenis_kelamin" required>
                                    <option value="">Pilih...</option>
                                    <option value="Pria" {{ old('jenis_kelamin') == 'Pria' ? 'selected' : '' }}>Pria</option>
                                    <option value="Wanita" {{ old('jenis_kelamin') == 'Wanita' ? 'selected' : '' }}>Wanita</option>
                                </select>
                                @error('jenis_kelamin') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Agama <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-lg @error('agama') is-invalid @enderror" name="agama" value="{{ old('agama') }}" required list="agama-list">
                                <datalist id="agama-list">
                                    <option value="Islam">
                                    <option value="Kristen">
                                    <option value="Katolik">
                                    <option value="Protestan">
                                    <option value="Hindu">
                                    <option value="Buddha">
                                    <option value="Konghucu">
                                </datalist>
                                @error('agama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Alamat Lengkap <span class="text-danger">*</span></label>
                                <textarea class="form-control form-control-lg @error('alamat') is-invalid @enderror" name="alamat" rows="3" required>{{ old('alamat') }}</textarea>
                                @error('alamat') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Asal Sekolah <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-lg @error('asal_sekolah') is-invalid @enderror" name="asal_sekolah" value="{{ old('asal_sekolah') }}" required>
                                @error('asal_sekolah') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Tahun Lulus <span class="text-danger">*</span></label>
                                <input type="number" class="form-control form-control-lg @error('tahun_lulus') is-invalid @enderror" name="tahun_lulus" value="{{ old('tahun_lulus') }}" min="2025" max="2026" required>
                                @error('tahun_lulus') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-12">
                                <label class="form-label fw-semibold">No. HP Siswa <span class="text-danger">*</span></label>
                                <input type="tel" class="form-control form-control-lg @error('no_hp') is-invalid @enderror" name="no_hp" value="{{ old('no_hp') }}" required placeholder="08xxxxxxxxx">
                                @error('no_hp') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <!-- Data Orang Tua -->
                            <div class="col-12">
                                <h5 class="fw-bold border-bottom border-primary pb-2 mb-4 mt-4">
                                    <i class="fas fa-users me-2 text-primary"></i>Data Orang Tua/Wali
                                </h5>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Nama Ayah/Wali <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-lg @error('nama_ayah') is-invalid @enderror" name="nama_ayah" value="{{ old('nama_ayah') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Nama Ibu <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-lg @error('nama_ibu') is-invalid @enderror" name="nama_ibu" value="{{ old('nama_ibu') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Pekerjaan Ayah/Wali <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-lg @error('pekerjaan_ayah') is-invalid @enderror" name="pekerjaan_ayah" value="{{ old('pekerjaan_ayah') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Pekerjaan Ibu <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-lg @error('pekerjaan_ibu') is-invalid @enderror" name="pekerjaan_ibu" value="{{ old('pekerjaan_ibu') }}" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Alamat Orang Tua/Wali <span class="text-danger">*</span></label>
                                <textarea class="form-control form-control-lg @error('alamat_orangtua') is-invalid @enderror" name="alamat_orangtua" rows="3" required>{{ old('alamat_orangtua') }}</textarea>
                                @error('alamat_orangtua') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">No. HP Orang Tua/Wali <span class="text-danger">*</span></label>
                                <input type="tel" class="form-control form-control-lg @error('no_hp_orangtua') is-invalid @enderror" name="no_hp_orangtua" value="{{ old('no_hp_orangtua') }}" required placeholder="08xxxxxxxxx">
                                @error('no_hp_orangtua') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <!-- Berkas Upload -->
                            <div class="col-12">
                                <h5 class="fw-bold border-bottom border-success pb-2 mb-4 mt-4">
                                    <i class="fas fa-file-upload me-2 text-success"></i>Berkas Pendukung (Upload)
                                </h5>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Foto 3x4 Latar Merah <span class="text-danger">*</span></label>
                                <input type="file" class="form-control form-control-lg @error('berkas_foto') is-invalid @enderror" name="berkas_foto" accept="image/jpeg,image/png" required>
                                <div class="form-text small text-muted">Max 2MB, ukuran 3x4 cm</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Kartu Keluarga <span class="text-danger">*</span></label>
                                <input type="file" class="form-control form-control-lg @error('berkas_kk') is-invalid @enderror" name="berkas_kk" accept=".pdf,image/jpeg,image/png" required>
                                <div class="form-text small text-muted">Scan/PDF, max 5MB</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Ijazah/Surat Lulus SD <span class="text-danger">*</span></label>
                                <input type="file" class="form-control form-control-lg @error('berkas_ijazah') is-invalid @enderror" name="berkas_ijazah" accept=".pdf,image/jpeg,image/png" required>
                                <div class="form-text small text-muted">Scan/PDF, max 5MB</div>
                            </div>

                            @error('berkas_foto', 'berkas_kk', 'berkas_ijazah')
                                <div class="col-12 alert alert-danger">
                                    <i class="fas fa-exclamation-triangle me-2"></i>{{ $message }}
                                </div>
                            @enderror

                            <div class="col-12 text-center mt-5 pt-4 border-top">
                                <button type="submit" class="btn btn-primary btn-lg px-6 py-3 shadow-lg" id="submitBtn" style="font-size: 1.2rem;">
                                    <i class="fas fa-paper-plane me-2"></i>Kirim & Simpan Pendaftaran
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>

        <!-- Pengumuman & Galeri Previews -->
        <section class="mb-5">
            <h3 class="fw-bold mb-4"><i class="fas fa-bullhorn text-primary me-2"></i>Pengumuman Terbaru</h3>
            <div class="row g-3 mb-5">
                @php $latestPengumuman = \App\Models\PengumumanSekolah::latestActive()->take(3)->get(); @endphp
                @forelse ($latestPengumuman as $p)
                    <div class="col-md-4">
                        <div class="card h-100 shadow-sm">
                            @if ($p->gambar)
                                <img src="{{ Storage::url($p->gambar) }}" class="card-img-top" style="height: 150px; object-fit: cover;">
                            @endif
                            <div class="card-body">
                                <h6 class="card-title fw-bold">{{ Str::limit($p->judul, 40) }}</h6>
                                <p class="card-text small text-muted">{{ Str::limit($p->description, 80) }}</p>
                                <a href="/pengumuman" class="btn btn-primary btn-sm">Baca Selengkapnya</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-info text-center">
                            Belum ada pengumuman terbaru
                        </div>
                    </div>
                @endforelse
            </div>

            <h3 class="fw-bold mb-4"><i class="fas fa-images text-success me-2"></i>Galeri Kegiatan Terbaru</h3>
            <div class="row g-3">
                @php $latestGaleri = \App\Models\GaleriSekolah::active()->latest()->take(6)->get(); @endphp
                @forelse ($latestGaleri as $g)
                    <div class="col-md-2 col-sm-3 col-4">
                        <a href="/galeri">
                            <img src="{{ $g->gambar ? Storage::url($g->gambar) : asset('images/placeholder.jpg') }}" class="img-fluid rounded shadow-sm" style="height: 120px; object-fit: cover;" alt="{{ $g->judul }}">
                        </a>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-info text-center">
                            Belum ada galeri kegiatan
                        </div>
                    </div>
                @endforelse
            </div>
            <div class="text-center mt-4">
                <a href="/galeri" class="btn btn-success btn-lg">
                    <i class="fas fa-images me-2"></i>Lihat Semua Galeri
                </a>
            </div>
        </section>

        <!-- Pengumuman Quick Link -->
        <section class="text-center mb-5">
            <h4 class="fw-bold mb-4">Hasil Seleksi PPDB</h4>
            <a href="{{ route('ppdb.pengumuman') }}" class="btn btn-outline-primary btn-lg px-5">
                <i class="fas fa-list-alt me-2"></i>Lihat Pengumuman PPDB
            </a>
        </section>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Smooth scroll
        document.querySelectorAll('a[href^=\"#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });

        // Form submit loading
        document.getElementById('ppdbForm').addEventListener('submit', function() {
            const btn = document.getElementById('submitBtn');
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Mengirim Data...';
        });

        // Auto hide alerts
        setTimeout(() => {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => alert.style.transition = 'opacity 0.5s');
            alerts.forEach(alert => alert.style.opacity = '0');
            setTimeout(() => alerts.forEach(alert => alert.remove()), 500);
        }, 10000);
    </script>
</body>
</html>
