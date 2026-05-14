@extends('layouts.main')
@section('title', 'Edit Pengumuman')

@section('content')
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
<h4>Edit Pengumuman Sekolah</h4>
                            <a href="{{ route('pengumuman-sekolah.index') }}" class="btn btn-primary">Kembali</a>
                        </div>
                        <div class="card-body">
                            @include('partials.alert')
                            <form method="POST" action="{{ route('pengumuman-sekolah.update', $pengumuman->id) }}">
                                @csrf
                                @method('PUT')
                                <div class="form-group">
                                    <label for="judul">Judul</label>
                                    <input type="text" id="judul" name="judul" class="form-control @error('judul') is-invalid @enderror" value="{{ old('judul', $pengumuman->judul) }}">
                                </div>
                                <div class="form-group">
                                    <label for="gambar">Gambar (optional)</label>
                                    <input type="file" id="gambar" name="gambar" class="form-control @error('gambar') is-invalid @enderror" accept="image/*">
                                    @if ($pengumuman->gambar)
                                        <img src="{{ Storage::url($pengumuman->gambar) }}" class="mt-2 rounded" width="200">
                                    @endif
                                </div>
                                <div class="form-group">
                                    <label for="description">Deskripsi</label>
                                    <textarea id="description" name="description" class="form-control @error('description') is-invalid @enderror" rows="4">{{ old('description', $pengumuman->description) }}</textarea>
                                </div>
                                <div class="form-group">
                                    <div class="form-check">
                                        <input type="checkbox" id="is_active" name="is_active" class="form-check-input" {{ $pengumuman->is_active ? 'checked' : '' }}>
                                        <label for="is_active" class="form-check-label">Aktif</label>
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <button type="submit" class="btn btn-primary"><i class="nav-icon fas fa-save"></i>
                                        &nbsp; Simpan Perubahan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
