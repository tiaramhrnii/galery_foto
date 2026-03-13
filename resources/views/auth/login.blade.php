@extends('layouts.main')

@section('content')
<div class="row justify-content-center align-items-center" style="min-height: 70vh;">
    <div class="col-md-4">
        
        {{-- Pesan Sukses --}}
        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm rounded-pill px-4 mb-4" style="background-color: #EFEBE9; color: #5D4037;">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            </div>
        @endif

        {{-- Pesan Error Login --}}
        @if($errors->any())
            <div class="alert alert-danger border-0 shadow-sm rounded-pill px-4 mb-4" style="background-color: #FFEBEE; color: #C62828;">
                <i class="bi bi-exclamation-circle-fill me-2"></i> {{ $errors->first() }}
            </div>
        @endif

        <div class="card shadow border-0" style="border-radius: 20px;">
            <div class="card-header bg-white text-center py-4" style="border-radius: 20px 20px 0 0; border-bottom: 1px solid #F5F1EE;">
                <h4 class="mb-0 fw-bold" style="color: #4E342E; letter-spacing: 1px;">
                    <i class="bi bi-lock-fill me-2"></i>Login Gallery
                </h4>
                <p class="text-muted small mb-0 mt-1">Silakan masuk ke akun GalleryKu Anda</p>
            </div>
            
            <div class="card-body p-4">
                {{-- SOLUSI: Menggunakan url('/login') secara eksplisit agar tidak lari ke halaman utama '/' --}}
                <form action="{{ url('/login') }}" method="POST">
                    @csrf {{-- Proteksi CSRF --}}
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold" style="color: #5D4037;">Username</label>
                        <div class="input-group">
                            <span class="input-group-text border-0" style="background-color: #FAF9F7; border-radius: 10px 0 0 10px;">
                                <i class="bi bi-person text-muted"></i>
                            </span>
                            <input type="text" name="Username" class="form-control border-0 shadow-sm custom-input" 
                                   style="background-color: #FAF9F7; border-radius: 0 10px 10px 0;" 
                                   placeholder="Masukkan username" required autofocus>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold" style="color: #5D4037;">Password</label>
                        <div class="input-group">
                            <span class="input-group-text border-0" style="background-color: #FAF9F7; border-radius: 10px 0 0 10px;">
                                <i class="bi bi-key text-muted"></i>
                            </span>
                            <input type="password" name="Password" class="form-control border-0 shadow-sm custom-input" 
                                   style="background-color: #FAF9F7; border-radius: 0 10px 10px 0;" 
                                   placeholder="Masukkan password" required>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn w-100 py-2 fw-bold text-white mt-3" 
                            style="background-color: #6D4C41; border-radius: 10px; transition: 0.3s; border: none;">
                        <i class="bi bi-box-arrow-in-right me-2"></i> Masuk
                    </button>
                    
                    <div class="text-center mt-4">
                        <p class="mb-0 text-muted small">Belum punya akun?</p>
                        <a href="{{ route('register') }}" class="text-decoration-none fw-bold" style="color: #8D6E63;">
                            Daftar di sini
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <div class="text-center mt-4">
            <a href="{{ route('user.dashboard') }}" class="text-muted text-decoration-none small">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda
            </a>
        </div>
    </div>
</div>

<style>
    /* Styling Fokus Estetik Brown Palette */
    .custom-input:focus {
        background-color: #FFFDFB !important;
        border: 1px solid #D7CCC8 !important;
        box-shadow: 0 0 0 0.25rem rgba(141, 110, 99, 0.1) !important;
        outline: none;
    }
    
    .btn:hover {
        background-color: #5D4037 !important;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    .input-group-text {
        font-size: 1.1rem;
    }
</style>
@endsection