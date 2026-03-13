@extends('layouts.main')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold" style="color: #5D4037;"><i class="bi bi-folder2-open me-2"></i>Koleksi Album</h2>
        <button type="button" class="btn text-white rounded-pill px-4" style="background-color: #6D4C41;" data-bs-toggle="modal" data-bs-target="#modalAlbum">
            <i class="bi bi-plus-lg me-1"></i> Album Baru
        </button>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm mb-4" style="background-color: #D7CCC8; color: #4E342E;">
            {{ session('success') }}
        </div>
    @endif

    <div class="row">
        @forelse($albums as $album)
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm h-100 border-0 position-relative">
                    
                    <div class="position-absolute top-0 end-0 p-2" style="z-index: 2;">
                        <div class="dropdown">
                            <button class="btn btn-light btn-sm shadow-sm rounded-circle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-three-dots-vertical"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                                <li>
                                    <a class="dropdown-item" href="/album/edit/{{ $album->AlbumID }}">
                                        <i class="bi bi-pencil-square me-2 text-warning"></i> Edit Album
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="/album/delete/{{ $album->AlbumID }}" method="POST" onsubmit="return confirm('Hapus album ini? Semua foto di dalamnya juga akan terhapus secara permanen!')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="bi bi-trash me-2"></i> Hapus Album
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <a href="/album/{{ $album->AlbumID }}" class="text-decoration-none h-100">
                        <div class="card-body p-4 text-center">
                            <div class="mb-3 mt-2">
                                <i class="bi bi-folder-fill" style="font-size: 3.5rem; color: #D7CCC8;"></i>
                            </div>
                            <h5 class="fw-bold" style="color: #5D4037;">{{ $album->NamaAlbum }}</h5>
                            <p class="text-muted small">{{ Str::limit($album->Deskripsi, 80) }}</p>
                            <hr class="opacity-25">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge rounded-pill" style="background-color: #EFEBE9; color: #8D6E63;">
                                    {{ $album->fotos_count ?? $album->fotos->count() }} Foto
                                </span>
                                <small class="text-muted">{{ date('d M Y', strtotime($album->TanggalDibuat)) }}</small>
                            </div>
                        </div>
                    </a>

                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <i class="bi bi-folder-x fs-1 opacity-25"></i>
                <p class="mt-2 text-muted">Belum ada album. Yuk, buat satu lewat tombol di atas!</p>
            </div>
        @endforelse
    </div>
</div>

<div class="modal fade" id="modalAlbum" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header text-white" style="background-color: #6D4C41;">
                <h5 class="modal-title fw-bold"><i class="bi bi-folder-plus me-2"></i>Buat Album Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="/album/simpan" method="POST">
                @csrf
                <div class="modal-body p-4" style="background-color: #FDF5E6;">
                    <div class="mb-3">
                        <label class="form-label fw-bold" style="color: #5D4037;">Nama Album</label>
                        <input type="text" name="NamaAlbum" class="form-control" placeholder="Misal: Koleksi Cheesecuit" required>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-bold" style="color: #5D4037;">Deskripsi</label>
                        <textarea name="Deskripsi" class="form-control" rows="3" placeholder="Jelaskan isi dari album ini..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn text-white px-4 fw-bold" style="background-color: #6D4C41;">Simpan Album</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection