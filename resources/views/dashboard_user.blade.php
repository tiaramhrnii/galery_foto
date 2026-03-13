@extends('layouts.main')

@section('content')
<div class="container mt-4 mb-5">
    {{-- Header Dashboard User yang Bersih & Estetik --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold" style="color: #4E342E;">Galeri Saya</h2>
            <p class="text-muted small">Kelola koleksi fotomu dan lihat inspirasi dari Admin.</p>
        </div>
        {{-- User tetap bisa menambah foto baru --}}
        <a href="{{ route('foto.create') }}" class="btn text-white rounded-pill px-4 shadow-sm" style="background-color: #8D6E63;">
            <i class="bi bi-plus-lg me-1"></i> Tambah Foto
        </a>
    </div>

    {{-- Alert Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3" role="alert">
            <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Grid Galeri User & Admin --}}
    <div class="row g-4">
        @forelse($fotos as $foto)
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm" style="border-radius: 20px; overflow: hidden; transition: transform 0.3s;">
                    {{-- Preview Foto Produk/Desain --}}
                    <div style="height: 220px; overflow: hidden; position: relative;">
                        <img src="/uploads/{{ $foto->LokasiFile }}" class="card-img-top w-100 h-100" style="object-fit: cover;" alt="{{ $foto->JudulFoto }}">
                        
                        {{-- Label jika foto ini milik Admin --}}
                        @if($foto->user->role === 'admin')
                            <span class="position-absolute top-0 end-0 m-3 badge rounded-pill bg-info text-dark shadow-sm">
                                <i class="bi bi-patch-check-fill me-1"></i> Admin Official
                            </span>
                        @endif
                    </div>
                    
                    <div class="card-body d-flex flex-column">
                        <div class="mb-2">
                            <div class="d-flex justify-content-between align-items-start">
                                <h6 class="fw-bold mb-1" style="color: #3E2723;">{{ $foto->JudulFoto }}</h6>
                            </div>
                            {{-- Label Album dari Admin --}}
                            <span class="badge rounded-pill bg-light text-dark border small">
                                <i class="bi bi-folder2-open me-1"></i> {{ $foto->album->NamaAlbum ?? 'Tanpa Album' }}
                            </span>
                        </div>
                        
                        <p class="text-muted small flex-grow-1">{{ Str::limit($foto->DeskripsiFoto, 60) }}</p>
                        
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <a href="{{ route('foto.show', $foto->FotoID) }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                                <i class="bi bi-eye"></i> Detail
                            </a>
                            
                            {{-- Tombol Edit HANYA muncul jika ini adalah foto milik user yang sedang login --}}
                            @if($foto->UserID === Auth::user()->UserID)
                                <a href="{{ route('foto.edit', $foto->FotoID) }}" class="btn btn-sm btn-warning rounded-pill px-3 shadow-sm text-dark">
                                    <i class="bi bi-pencil-square me-1"></i> Edit
                                </a>
                            @else
                                {{-- Jika foto admin, tampilkan info pemilik --}}
                                <small class="text-muted italic">Oleh: {{ $foto->user->Username }}</small>
                            @endif
                            
                            {{-- PENTING: Tombol Hapus tetap ditiadakan di dashboard user --}}
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5 bg-white rounded-4 shadow-sm">
                <i class="bi bi-images text-muted" style="font-size: 4rem; opacity: 0.3;"></i>
                <h5 class="mt-3 text-muted">Belum ada koleksi foto.</h5>
                <p class="text-muted small">Mulai unggah foto produkmu hari ini!</p>
            </div>
        @endforelse
    </div>
</div>

<style>
    .card:hover {
        transform: translateY(-5px);
    }
</style>
@endsection