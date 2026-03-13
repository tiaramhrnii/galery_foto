@extends('layouts.main')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-dark">Galeri Foto</h3>
    <a href="/foto/tambah" class="btn btn-primary rounded-pill px-4">+ Tambah Foto Baru</a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="row">
    @forelse($fotos as $foto)
        <div class="col-md-4 col-sm-6 mb-4">
            <div class="card h-100 shadow-sm border-0 overflow-hidden">
                <a href="#" data-bs-toggle="modal" data-bs-target="#detailFoto{{ $foto->FotoID }}">
                    <img src="{{ asset('img/' . $foto->LokasiFile) }}" class="card-img-top" alt="{{ $foto->JudulFoto }}" style="height: 200px; object-fit: cover; cursor: pointer;">
                </a>
                
                <div class="card-body">
                    <h5 class="card-title fw-bold text-primary">{{ $foto->JudulFoto }}</h5>
                    <p class="card-text text-muted small">{{ Str::limit($foto->DeskripsiFoto, 80) }}</p>
                    
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <span class="badge bg-info text-dark">{{ $foto->album->NamaAlbum }}</span>
                        <small class="text-muted">{{ date('d M Y', strtotime($foto->TanggalUnggah)) }}</small>
                    </div>
                </div>

                <div class="card-footer bg-white border-top-0 d-flex justify-content-between pb-3">
                    <button class="btn btn-outline-secondary btn-sm rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#detailFoto{{ $foto->FotoID }}">Detail</button>
                    
                    <form action="{{ route('foto.delete', $foto->FotoID) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus foto ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3">Hapus</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal fade" id="detailFoto{{ $foto->FotoID }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">{{ $foto->JudulFoto }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-0">
                        <div class="row g-0">
                            <div class="col-md-7">
                                <img src="{{ asset('img/' . $foto->LokasiFile) }}" class="img-fluid w-100" style="object-fit: contain; background-color: #f8f9fa; max-height: 500px;">
                            </div>
                            <div class="col-md-5 p-4">
                                <span class="badge bg-info text-dark mb-2">{{ $foto->album->NamaAlbum }}</span>
                                <p class="text-muted small mb-3">Diunggah pada: {{ date('d M Y', strtotime($foto->TanggalUnggah)) }}</p>
                                
                                <h6 class="fw-bold">Deskripsi:</h6>
                                <p class="text-secondary">{{ $foto->DeskripsiFoto }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <img src="https://illustrations.popsy.co/amber/empty-states.svg" alt="Empty" style="width: 200px;">
            <p class="mt-3 text-muted">Belum ada foto yang diunggah.</p>
        </div>
    @endforelse
</div>
@endsection