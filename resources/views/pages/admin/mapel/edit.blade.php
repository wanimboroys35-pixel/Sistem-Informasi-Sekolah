@extends('layouts.main')
@section('title', 'Edit Mapel')

@section('content')
<section class="section">
    <div class="section-body">
        <div class="row">
            <div class="col-12">
                @include('partials.alert')
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <h4>Edit Mata Pelajaran: {{ $mapel->nama_mapel }}</h4>
                        <a href="{{ route('mapel.index') }}" class="btn btn-primary">Kembali</a>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('mapel.update', $mapel->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            {{-- Preview Logo --}}
                            <div class="form-group text-center mb-3">
                                <img id="preview-logo" src="{{ $mapel->logo ? asset('img/mapel/'.$mapel->logo) : 'https://via.placeholder.com/120' }}" 
                                     style="width: 120px; height: 120px; object-fit: cover;" alt="Logo Mapel">
                            </div>

                            {{-- Upload Logo --}}
                            <div class="form-group">
                                <label for="logo">Logo / Foto Mapel</label>
                                <input id="logo" type="file" name="logo" class="form-control @error('logo') is-invalid @enderror" onchange="previewLogo(event)">
                                @error('logo')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- Nama Mapel --}}
                            <div class="form-group">
                                <label for="nama_mapel">Nama Mapel</label>
                                <input type="text" id="nama_mapel" name="nama_mapel" 
                                       class="form-control @error('nama_mapel') is-invalid @enderror" 
                                       placeholder="Nama Mapel" value="{{ old('nama_mapel', $mapel->nama_mapel) }}">
                                @error('nama_mapel')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- Pilih Jurusan --}}
                            <div class="form-group">
                                <label for="jurusan_id">Jurusan</label>
                                <select id="jurusan_id" name="jurusan_id" class="form-control select2bs4 @error('jurusan_id') is-invalid @enderror">
                                    <option value="">-- Pilih Jurusan --</option>
                                    @foreach($jurusan as $j)
                                        <option value="{{ $j->id }}" {{ $mapel->jurusan_id == $j->id ? 'selected' : '' }}>
                                            {{ $j->nama_jurusan }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('jurusan_id')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> &nbsp; Simpan Perubahan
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
    // Live preview logo/foto mapel sebelum upload
    function previewLogo(event) {
        var reader = new FileReader();
        reader.onload = function(){
            var output = document.getElementById('preview-logo');
            output.src = reader.result;
        };
        reader.readAsDataURL(event.target.files[0]);
    }

    // Initialize Select2 Bootstrap4
    $(document).ready(function() {
        $('.select2bs4').select2({
            theme: 'bootstrap4',
            placeholder: 'Pilih',
            allowClear: true
        });
    });
</script>
@endsection
