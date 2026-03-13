@extends('layouts.main')

@section('content')
<div class="container mt-4">
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 20px; background: linear-gradient(135deg, #FFFDFB 0%, #F5F1EE 100%);">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-2">
                            <li class="breadcrumb-item"><a href="/album" class="text-decoration-none" style="color: #A1887F;">Koleksi Album</a></li>
                            <li class="breadcrumb-item active" style="color: #5D4037;">{{ $album->NamaAlbum }}</li>
                        </ol>
                    </nav>
                    <h2 class="fw-bold mb-1" style="color: #4E342E;">
                        <span style="color: #BCAAA4;">#</span> {{ $album->NamaAlbum }}
                    </h2>
                    <p class="mb-0" style="color: #8D6E63; font-style: italic; font-size: 0.95rem;">"{{ $album->Deskripsi }}"</p>
                </div>
                <a href="/album" class="btn shadow-sm rounded-pill px-4 text-white" style="background-color: #8D6E63; border: none;">
                    <i class="bi bi-arrow-left-short fs-5"></i> Kembali
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        @forelse($fotos as $foto)
            <div class="col-md-3 mb-4">
                <div class="card h-100 border-0 shadow-sm overflow-hidden hover-shadow" style="border-radius: 15px; transition: 0.3s; background-color: #ffffff;">
                    <div class="position-relative">
                        <img src="{{ asset('img/'.$foto->LokasiFile) }}" class="card-img-top" alt="{{ $foto->JudulFoto }}" style="height: 220px; object-fit: cover;">
                        
                        <div class="position-absolute top-0 end-0 p-2">
                            <a href="/foto/edit/{{ $foto->FotoID }}" class="btn btn-sm rounded-circle shadow-sm" style="background-color: #6D4C41; color: white; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; border: 2px solid #ffffff;">
                                <i class="bi bi-pencil-fill" style="font-size: 0.8rem;"></i>
                            </a>
                        </div>
                    </div>

                    <div class="card-body p-3">
                        <h6 class="fw-bold mb-1" style="color: #4E342E;">{{ $foto->JudulFoto }}</h6>
                        <p class="text-muted mb-0" style="font-size: 0.8rem;">{{ Str::limit($foto->DeskripsiFoto, 60) }}</p>
                    </div>

                    <button type="button" class="card-footer border-0 py-2 text-center w-100" 
                            style="background-color: #FAF9F7; cursor: pointer; outline: none;"
                            data-bs-toggle="modal" 
                            data-bs-target="#previewModal{{ $foto->FotoID }}">
                        <small style="color: #D7CCC8; letter-spacing: 2px; font-size: 0.6rem; font-weight: 800;">CLICK TO PREVIEW</small>
                    </button>
                </div>
            </div>

            <div class="modal fade" id="previewModal{{ $foto->FotoID }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content border-0 bg-transparent">
                        <div class="modal-body p-0 position-relative text-center">
                            <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" aria-label="Close" style="z-index: 1051;"></button>
                            <img src="{{ asset('img/'.$foto->LokasiFile) }}" class="img-fluid rounded shadow-lg" style="max-height: 85vh;">
                            <div class="mt-3 p-3 bg-white rounded-pill d-inline-block shadow">
                                <h5 class="mb-0 fw-bold" style="color: #4E342E;">{{ $foto->JudulFoto }}</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        @empty
            <div class="col-12 text-center py-5">
                <h5 style="color: #A1887F;">Belum ada foto.</h5>
            </div>
        @endforelse
    </div>
</div>

<style>
    .hover-shadow:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 24px rgba(141, 110, 99, 0.15) !important;
    }
    .card-footer:hover small {
        color: #8D6E63 !important;
        transition: 0.3s;
    }
</style>
@endsection