@extends('layouts.main')
@section('title', 'Edit Mata Pelajaran')

@section('content')
<section class="section">
    <div class="section-body">
        <div class="row">
            <div class="col-12">
                @include('partials.alert')
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <h4>Edit Mata Pelajaran</h4>
                        <a href="{{ route('mapel.index') }}" class="btn btn-primary">Kembali</a>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('mapel.update', $mapel->id) }}" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            {{-- Foto/Logo Mapel --}}
                            <div class="form-group text-center mb-3">
                                <img id="preview-logo" src="{{ $mapel->logo ? asset('img/mapel/'.$mapel->logo) : 'https://via.placeholder.com/120' }}" 
                                     style="width: 120px; height: 120px; object-fit: cover;" alt="Logo Mapel">
                            </div>
                            <div class="form-group">
                                <label for="logo">Logo / Foto Mapel</label>
                                <input id="logo" type="file" name="logo" class="form-control @error('logo') is-invalid @enderror" onchange="previewLogo(event)">
                                @error('logo')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- Nama Mapel --}}
                            <div class="form-group">
                                <label for="nama_mapel">Nama Mata Pelajaran</label>
                                <input type="text" id="nama_mapel" name="nama_mapel" class="form-control @error('nama_mapel') is-invalid @enderror" 
                                       value="{{ old('nama_mapel', $mapel->nama_mapel) }}" required>
                                @error('nama_mapel')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- Pilih Kelas --}}
                            <div class="form-group">
                                <label for="kelas_id">Kelas</label>
                                <select id="kelas_id" name="kelas_id" class="form-control select2bs4 @error('kelas_id') is-invalid @enderror" required>
                                    <option value="">-- Pilih Kelas --</option>
                                    @foreach($kelas as $k)
                                        <option value="{{ $k->id }}" {{ old('kelas_id', $mapel->kelas_id) == $k->id ? 'selected' : '' }}>
                                            {{ $k->nama_kelas }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('kelas_id')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- Pilih Guru --}}
                            <div class="form-group">
                                <label for="guru_id">Guru Pengampu</label>
                                <select id="guru_id" name="guru_id" class="form-control select2bs4 @error('guru_id') is-invalid @enderror" required>
                                    <option value="">-- Pilih Guru --</option>
                                    @foreach($guru as $g)
                                        <option value="{{ $g->id }}" {{ old('guru_id', $mapel->guru_id) == $g->id ? 'selected' : '' }}>
                                            {{ $g->nama }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('guru_id')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- Submit --}}
                            <button type="submit" class="btn btn-primary">
                                <i class="nav-icon fas fa-save"></i> &nbsp; Simpan Perubahan
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('scripts')
<script>
    // Select2 Bootstrap 4
    $(document).ready(function() {
        $('#kelas_id').select2({
            theme: 'bootstrap4',
            placeholder: '-- Pilih Kelas --',
            allowClear: true
        });
        $('#guru_id').select2({
            theme: 'bootstrap4',
            placeholder: '-- Pilih Guru --',
            allowClear: true
        });
    });

    // Preview Logo Mapel sebelum upload
    function previewLogo(event) {
        var reader = new FileReader();
        reader.onload = function(){
            var output = document.getElementById('preview-logo');
            output.src = reader.result;
        };
        reader.readAsDataURL(event.target.files[0]);
    }
</script>
@endsection
