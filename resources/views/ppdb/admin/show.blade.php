<!DOCTYPE html>
<html>
<head>
    <title>Detail Pendaftaran - Admin PPDB</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="d-flex justify-content-between mb-4">
            <h2>Detail Pendaftaran #{{ $pendaftaran->id }}</h2>
            <a href="{{ route('ppdb.admin.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
        
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h5>Data Calon Siswa</h5>
                    </div>
                    <div class="card-body">
                        <table class="table">
                            <tr><th>Nama Lengkap</th><td>{{ $pendaftaran->calonSiswa->nama_lengkap }}</td></tr>
                            <tr><th>NISN</th><td>{{ $pendaftaran->calonSiswa->nisn }}</td></tr>
                            <tr><th>Tempat/Tgl Lahir</th><td>{{ $pendaftaran->calonSiswa->tempat_lahir }}, {{ $pendaftaran->calonSiswa->tanggal_lahir->format('d/m/Y') }}</td></tr>
                            <tr><th>Jenis Kelamin</th><td>{{ $pendaftaran->calonSiswa->jenis_kelamin }}</td></tr>
                            <tr><th>Agama</th><td>{{ $pendaftaran->calonSiswa->agama }}</td></tr>
                            <tr><th>Alamat</th><td>{{ $pendaftaran->calonSiswa->alamat }}</td></tr>
                            <tr><th>Asal Sekolah</th><td>{{ $pendaftaran->calonSiswa->asal_sekolah }} ({{ $pendaftaran->calonSiswa->tahun_lulus }})</td></tr>
                        </table>
                    </div>
                </div>
                
                <div class="card mt-4">
                    <div class="card-header">
                        <h5>Data Orang Tua</h5>
                    </div>
                    <div class="card-body">
                        @if($pendaftaran->calonSiswa->orangtua)
                        <table class="table">
                            <tr><th>Ayah</th><td>{{ $pendaftaran->calonSiswa->orangtua->nama_ayah }} - {{ $pendaftaran->calonSiswa->orangtua->pekerjaan_ayah }}</td></tr>
                            <tr><th>Ibu</th><td>{{ $pendaftaran->calonSiswa->orangtua->nama_ibu }} - {{ $pendaftaran->calonSiswa->orangtua->pekerjaan_ibu }}</td></tr>
                            <tr><th>No HP</th><td>{{ $pendaftaran->calonSiswa->orangtua->no_hp }}</td></tr>
                            <tr><th>Alamat</th><td>{{ $pendaftaran->calonSiswa->orangtua->alamat }}</td></tr>
                        </table>
                        @endif
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5>Status & Berkas</h5>
                    </div>
                    <div class="card-body">
                        <p><strong>Tanggal Daftar:</strong> {{ $pendaftaran->tanggal_daftar->format('d/m/Y H:i') }}</p>
                        <p><strong>Status:</strong> 
                            <span class="badge {{ $pendaftaran->status == 'Lulus' ? 'bg-success' : ($pendaftaran->status == 'Tidak Lulus' ? 'bg-danger' : 'bg-warning') }}">
                                {{ $pendaftaran->status ?? 'Pending' }}
                            </span>
                        </p>
                        <hr>
                        <h6>Berkas:</h6>
                        @if($pendaftaran->berkas_foto)
                            <p><a href="{{ Storage::url($pendaftaran->berkas_foto) }}" target="_blank" class="btn btn-sm btn-outline-primary">📷 Foto</a></p>
                        @endif
                        @if($pendaftaran->berkas_kk)
                            <p><a href="{{ Storage::url($pendaftaran->berkas_kk) }}" target="_blank" class="btn btn-sm btn-outline-info">📄 KK</a></p>
                        @endif
                        @if($pendaftaran->berkas_ijazah)
                            <p><a href="{{ Storage::url($pendaftaran->berkas_ijazah) }}" target="_blank" class="btn btn-sm btn-outline-success">📜 Ijazah</a></p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
