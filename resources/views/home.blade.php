@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Dashboard user') }}</div>

                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif
                     {{-- Sambutan --}}
                    <div class="text-center mb-8">
                        <h3 class="fw-semibold text-dark">Selamat Datang, {{ Auth::user()->name }} 👋</h3>
                        <p class="text-muted mt-2">
                            Anda telah berhasil masuk ke <span class="fw-bold text-primary">Sistem Informasi Sekolah</span>.
                            Gunakan menu di sisi kiri untuk mengelola data dan melihat informasi terbaru.
                        </p>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
