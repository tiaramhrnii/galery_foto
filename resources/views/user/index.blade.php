@extends('layouts.main')

@section('content')
<div class="container mt-4">
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 20px; background-color: #8D6E63;">
        <div class="card-body p-4 text-white d-flex justify-content-between align-items-center">
            <div>
                <h2 class="fw-bold mb-1"><i class="bi bi-compass me-2"></i>Jelajahi Galeri</h2>
                <p class="mb-0 opacity-75">Halo {{ Auth::user()->Username }}! Jelajahi karya dan berikan apresiasimu.</p>
            </div>
            <a href="/foto/create" class="btn btn-light rounded-pill px-4 fw-bold shadow-sm" style="color: #8D6E63;">
                <i class="bi bi-plus-lg me-1"></i> Tambah Foto Baru
            </a>
        </div>
    </div>

    <div class="row">
        @forelse($fotos as $f)
        <div class="col-md-4 mb-4">
            <div class="card h-100 border-0 shadow-sm" style="border-radius: 15px; overflow: hidden; background-color: #ffffff;">
                <div style="position: relative;">
                    <img src="{{ asset('storage/' . $f->LokasiFile) }}" class="card-img-top" style="height: 250px; object-fit: cover;">
                    <span class="badge bg-dark bg-opacity-50 mt-2 me-2" style="position: absolute; top: 0; right: 0; backdrop-filter: blur(4px);">
                        <i class="bi bi-folder2-open me-1"></i> {{ $f->album->NamaAlbum ?? 'Tanpa Album' }}
                    </span>
                </div>
                
                <div class="card-body">
                    <h5 class="fw-bold" style="color: #4E342E;">{{ $f->JudulFoto }}</h5>
                    <p class="text-muted small mb-3">{{ Str::limit($f->DeskripsiFoto, 80) }}</p>
                    
                    <div class="d-flex justify-content-between align-items-center border-top pt-3">
                        <div class="d-flex gap-3">
                            <form action="/like" method="POST" class="d-inline">
                                @csrf
                                <input type="hidden" name="FotoID" value="{{ $f->FotoID }}">
                                <button type="submit" class="border-0 bg-transparent p-0 text-danger d-flex align-items-center gap-1">
                                    <i class="bi bi-heart-fill"></i> 
                                    <small class="text-muted">{{ $f->likes->count() }}</small>
                                </button>
                            </form>
                            
                            <a href="/foto/{{ $f->FotoID }}" class="text-decoration-none text-secondary d-flex align-items-center gap-1">
                                <i class="bi bi-chat-left-text-fill"></i> 
                                <small class="text-muted">{{ $f->komentars->count() }}</small>
                            </a>
                        </div>
                        
                        <div class="d-flex gap-2">
                            <a href="/foto/{{ $f->FotoID }}" class="btn btn-sm text-white rounded-pill px-3 shadow-sm" style="background-color: #6D4C41;">Detail</a>
                            
                            @if($f->UserID == Auth::user()->UserID)
                                <a href="/foto/{{ $f->FotoID }}/edit" class="btn btn-sm btn-outline-warning rounded-pill px-3 shadow-sm">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
                
                <div class="card-footer bg-transparent border-0 pb-3">
                    <hr class="mt-0">
                    <small class="text-muted d-flex justify-content-between align-items-center">
                        <span><i class="bi bi-person-circle me-1"></i> {{ $f->user->Username }}</span>
                        <span><i class="bi bi-clock me-1"></i> {{ \Carbon\Carbon::parse($f->TanggalUnggah)->diffForHumans() }}</span>
                    </small>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <div class="card border-0 shadow-sm p-5" style="border-radius: 15px; background-color: #fcfaf9;">
                <i class="bi bi-images text-muted opacity-50" style="font-size: 3rem;"></i>
                <p class="mt-3 text-muted fw-bold">Belum ada koleksi foto saat ini.</p>
                <a href="/foto/create" class="text-decoration-none" style="color: #8D6E63;">Mulai unggah foto pertamamu!</a>
            </div>
        </div>
        @endforelse
    </div>
</div>
@endsection