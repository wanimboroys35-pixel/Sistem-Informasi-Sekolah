<!DOCTYPE html>
<html>
<head>
<title>Dashboard Admin PPDB SMP YPK Kotaraja Jayapura</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">Dashboard Admin PPDB</h1>
        <a href="{{ route('home') }}" class="btn btn-secondary mb-3">Kembali ke Admin</a>
        
        <div class="card">
            <div class="card-header">
                <h5>Data Pendaftar <span class="badge bg-primary">{{ $pendaftarans->total() }}</span></h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>NISN</th>
                                <th>Nama</th>
                                <th>Tanggal Daftar</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pendaftarans as $p)
                            <tr>
                                <td>{{ $p->calonSiswa->nisn }}</td>
                                <td>{{ $p->calonSiswa->nama_lengkap }}</td>
                                <td>{{ $p->tanggal_daftar->format('d/m/Y') }}</td>
                                <td>
                                    <span class="badge {{ $p->status == 'Lulus' ? 'bg-success' : ($p->status == 'Tidak Lulus' ? 'bg-danger' : 'bg-warning') }}">
                                        {{ $p->status }}
                                    </span>
                                </td>
                                <td>
                                    <form action="{{ route('ppdb.admin.status', $p) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" onchange="this.form.submit()" class="form-select form-select-sm">
                                            <option value="Pending" {{ $p->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                                            <option value="Lulus" {{ $p->status == 'Lulus' ? 'selected' : '' }}>Lulus</option>
                                            <option value="Tidak Lulus" {{ $p->status == 'Tidak Lulus' ? 'selected' : '' }}>Tidak Lulus</option>
                                        </select>
                                    </form>
                                    <a href="#" class="btn btn-sm btn-info">Detail</a>
                                    <a href="#" class="btn btn-sm btn-warning">Edit</a>
                                    <a href="#" class="btn btn-sm btn-danger" onclick="return confirm('Hapus?')">Hapus</a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center">Belum ada pendaftaran</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                {{ $pendaftarans->links() }}
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
