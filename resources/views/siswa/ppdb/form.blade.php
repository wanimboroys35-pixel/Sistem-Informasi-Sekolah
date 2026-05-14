<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form PPDB - Dashboard Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-blue: #1e3a8a;
            --shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        * { font-family: 'Inter', sans-serif; }
        body { background: #f8fafc; }
        .form-card { background: white; border-radius: 20px; box-shadow: var(--shadow); }
        .btn-official { background: var(--primary-blue); border: none; color: white; padding: 12px 30px; border-radius: 12px; font-weight: 600; }
        .btn-official:hover { background: #1e40af; transform: translateY(-2px); }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('siswa.dashboard') }}">
                <i class="fas fa-columns me-2"></i>Dashboard Siswa
            </a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="form-card p-5">
                    <div class="text-center mb-5">
                        <h1 class="display-5 fw-bold text-primary mb-3">Formulir PPDB Online</h1>
                        <p class="lead">Selamat {{ Auth::user()->name }}, isi data pendaftaran SMP YPK Kotaraja</p>
                    </div>

                    @if (session('success'))
                        <div class="alert alert-success border-0 rounded-3">
                            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger border-0 rounded-3">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li><i class="fas fa-exclamation-triangle me-1"></i>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('siswa.ppdb.store') }}" method="POST" enctype="multipart/form-data" class="row g-4" id="ppdbForm">
                        @csrf
                        <input type="hidden" name="user_id" value="{{ Auth::id() }}">

                        <div class="col-12">
                            <h4 class="text-primary mb-4"><i class="fas fa-user me-2"></i>Data Diri Calon Siswa</h4>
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
                            <input type="date" class="form-control form-control-lg @error('tanggal_lahir') is-invalid @enderror" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" required>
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
                            <input type="text" class="form-control form-control-lg @error('agama') is-invalid @enderror" name="agama" value="{{ old('agama') }}" required>
                            @error('agama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Alamat <span class="text-danger">*</span></label>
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
                            <input type="number" class="form-control form-control-lg @error('tahun_lulus') is-invalid @enderror" name="tahun_lulus" value="{{ old('tahun_lulus') }}" min="2000" max="2030" required>
                            @error('tahun_lulus') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">No. HP Siswa <span class="text-danger">*</span></label>
                            <input type="tel" class="form-control form-control-lg @error('no_hp') is-invalid @enderror" name="no_hp" value="{{ old('no_hp') }}" required>
                            @error('no_hp') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <h4 class="text-primary mb-4 mt-5"><i class="fas fa-users me-2"></i>Data Orang Tua/Wali</h4>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nama Ayah/Wali <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-lg @error('nama_ayah') is-invalid @enderror" name="nama_ayah" value="{{ old('nama_ayah') }}" required>
                            @error('nama_ayah') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nama Ibu <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-lg @error('nama_ibu') is-invalid @enderror" name="nama_ibu" value="{{ old('nama_ibu') }}" required>
                            @error('nama_ibu') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Pekerjaan Ayah/Wali <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-lg @error('pekerjaan_ayah') is-invalid @enderror" name="pekerjaan_ayah" value="{{ old('pekerjaan_ayah') }}" required>
                            @error('pekerjaan_ayah') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Pekerjaan Ibu <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-lg @error('pekerjaan_ibu') is-invalid @enderror" name="pekerjaan_ibu" value="{{ old('pekerjaan_ibu') }}" required>
                            @error('pekerjaan_ibu') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Alamat Orang Tua/Wali <span class="text-danger">*</span></label>
                            <textarea class="form-control form-control-lg @error('alamat_orangtua') is-invalid @enderror" name="alamat_orangtua" rows="3" required>{{ old('alamat_orangtua') }}</textarea>
                            @error('alamat_orangtua') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">No. HP Orang Tua/Wali <span class="text-danger">*</span></label>
                            <input type="tel" class="form-control form-control-lg @error('no_hp_orangtua') is-invalid @enderror" name="no_hp_orangtua" value="{{ old('no_hp_orangtua') }}" required>
                            @error('no_hp_orangtua') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <h4 class="text-primary mb-4 mt-5"><i class="fas fa-file-upload me-2"></i>Berkas Pendukung</h4>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Foto 3x4 (latar merah) <span class="text-danger">*</span></label>
                                    <input type="file" class="form-control form-control-lg @error('berkas_foto') is-invalid @enderror" name="berkas_foto" accept="image/jpeg,image/png,image/jpg" required>
                                    <div class="form-text">Max 2MB</div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Kartu Keluarga <span class="text-danger">*</span></label>
                                    <input type="file" class="form-control form-control-lg @error('berkas_kk') is-invalid @enderror" name="berkas_kk" accept=".pdf,image/jpeg,image/png,image/jpg" required>
                                    <div class="form-text">Scan PDF/JPG, max 5MB</div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Ijazah/Surat Lulus SD <span class="text-danger">*</span></label>
                                    <input type="file" class="form-control form-control-lg @error('berkas_ijazah') is-invalid @enderror" name="berkas_ijazah" accept=".pdf,image/jpeg,image/png,image/jpg" required>
                                    <div class="form-text">Scan PDF/JPG, max 5MB</div>
                                </div>
                            </div>
                        </div>
                        @error('berkas_foto', 'berkas_kk', 'berkas_ijazah') 
                            <div class="col-12">
                                <div class="alert alert-danger">
                                    <i class="fas fa-exclamation-triangle me-2"></i>{{ $message }}
                                </div>
                            </div>
                        @enderror

                        <div class="col-12 text-center mt-5">
                            <button type="submit" class="btn btn-official btn-lg px-6">
                                <i class="fas fa-paper-plane me-2"></i>Kirim Pendaftaran
                            </button>
                            <a href="{{ route('siswa.dashboard') }}" class="btn btn-secondary btn-lg px-6 ms-3">
                                <i class="fas fa-arrow-left me-2"></i>Kembali Dashboard
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('ppdbForm').addEventListener('submit', function() {
            const btn = this.querySelector('button[type=\"submit\"]');
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Sedang Mengirim...';
            btn.disabled = true;
        });
    </script>
</body>
</html>

