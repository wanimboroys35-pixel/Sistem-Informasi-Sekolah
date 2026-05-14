@extends('layouts.main')
@section('title', 'Edit Galeri Kegiatan')

@section('content')
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <h4>Edit Galeri - {{ $galeri->judul }}</h4>
                            <a href="{{ route('galeri.index') }}" class="btn btn-secondary">Kembali</a>
                        </div>
                        <div class="card-body">
                            @include('partials.alert')
                            @if ($galeri->gambar)
                                <div class="mb-4 text-center">
                                    <img src="{{ Storage::url($galeri->gambar) }}" alt="{{ $galeri->judul }}" class="img-fluid rounded shadow" style="max-height: 300px;">
                                    <p class="mt-2 text-muted">Gambar saat ini</p>
                                </div>
                            @endif
                            <form method="POST" action="{{ route('galeri.update', $galeri->id) }}" enctype="multipart/form-data">
                                @csrf @method('PUT')
                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Judul <span class="text-danger">*</span></label>
                                            <input type="text" name="judul" class="form-control @error('judul') is-invalid @enderror" value="{{ old('judul', $galeri->judul) }}" required>
                                            @error('judul') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Deskripsi</label>
                                            <textarea name="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror" rows="5">{{ old('deskripsi', $galeri->deskripsi) }}</textarea>
                                            @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Gambar Baru (optional)</label>
                                            <input type="file" name="gambar" class="form-control @error('gambar') is-invalid @enderror" accept="image/*">
                                            <div class="form-text">Maks 5MB, format JPG/PNG</div>
                                            @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                        <div class="form-check mb-3">
                                            <input type="checkbox" name="is_active" class="form-check-input" id="is_active" {{ $galeri->is_active ? 'checked' : '' }}>
                                            <label class="form-check-label" for="is_active">Aktif (tampil di halaman siswa)</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save"></i> Update Galeri
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

