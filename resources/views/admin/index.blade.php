@extends('layouts.main')

@section('content')
<div class="container mt-2">

    {{-- Header Panel --}}
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 20px; background-color: #8D6E63;">
        <div class="card-body p-4 text-white d-flex justify-content-between align-items-center">
            <div>
                <h2 class="fw-bold mb-1">
                    <i class="bi bi-speedometer2 me-2"></i>Panel Administrator
                </h2>
                <p class="mb-0 opacity-75">
                    Kelola koleksi foto dan album galeri secara efisien.
                </p>
            </div>

            <div class="d-none d-md-block">
                {{-- Tombol Album mengarah ke index album --}}
                <a href="{{ route('album.index') }}" class="btn btn-light btn-sm rounded-pill px-3 me-2">
                    <i class="bi bi-folder-plus me-1"></i> + Album
                </a>
                
                <a href="{{ route('foto.create') }}" class="btn btn-white btn-sm rounded-pill px-3 shadow-sm" style="background: white; color: #5D4037;">
                    <i class="bi bi-plus-lg me-1"></i> Unggah Foto
                </a>
            </div>
        </div>
    </div>

    {{-- Statistik Card --}}
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow-sm text-center p-3" style="border-radius: 15px; border-bottom: 5px solid #D7CCC8 !important;">
                <small class="text-muted fw-bold text-uppercase">Total Album</small>
                <h1 class="fw-bold mt-2" style="color: #4E342E;">
                    {{ $fotos->groupBy('AlbumID')->count() }}
                </h1>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow-sm text-center p-3" style="border-radius: 15px; border-bottom: 5px solid #D7CCC8 !important;">
                <small class="text-muted fw-bold text-uppercase">Total Foto</small>
                <h1 class="fw-bold mt-2" style="color: #4E342E;">
                    {{ $fotos->count() }}
                </h1>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow-sm text-center p-3" style="border-radius: 15px; border-bottom: 5px solid #D7CCC8 !important;">
                <small class="text-muted fw-bold text-uppercase">Total User</small>
                <h1 class="fw-bold mt-2" style="color: #4E342E;">1</h1>
            </div>
        </div>
    </div>

    {{-- Tabel Foto Terbaru --}}
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold" style="color: #5D4037;">Daftar Foto Terbaru</h5>
        </div>
        
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Preview</th>
                            <th>Info Foto</th>
                            <th>Album</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($fotos as $f)
                            <tr>
                                <td class="ps-4">
                                    {{-- Menggunakan path /uploads/ agar sinkron dengan file sistem --}}
                                    <img src="/uploads/{{ str_replace(' ', '%20', $f->LokasiFile) }}" 
                                         class="rounded shadow-sm" 
                                         style="width: 70px; height: 50px; object-fit: cover;"
                                         onerror="this.onerror=null;this.src='https://placehold.co/70x50?text=KOSONG';">
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $f->JudulFoto }}</div>
                                    <small class="text-muted">
                                        {{ \Carbon\Carbon::parse($f->TanggalUnggah)->format('d M Y') }}
                                    </small>
                                </td>
                                <td>
                                    <span class="badge rounded-pill px-3" style="background-color: #D7CCC8; color: #5D4037;">
                                        {{ $f->album->NamaAlbum ?? 'Tanpa Album' }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group shadow-sm" style="border-radius: 8px; overflow: hidden;">
                                        <a href="{{ route('foto.show', $f->FotoID) }}" class="btn btn-sm btn-light text-primary">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('foto.edit', $f->FotoID) }}" class="btn btn-sm btn-light text-warning">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <form action="{{ route('foto.destroy', $f->FotoID) }}" method="POST" class="d-inline">
                                            @csrf 
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-light text-danger" onclick="return confirm('Hapus foto ini?')">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted"> Belum ada data foto. </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Preview Galeri --}}
    <h5 class="fw-bold mb-3" style="color: #5D4037;">Preview Galeri</h5>
    <div class="row">
        @foreach($fotos->take(4) as $f)
            <div class="col-md-3 mb-4">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 15px; overflow: hidden;">
                    <img src="/uploads/{{ str_replace(' ', '%20', $f->LokasiFile) }}" 
                         class="card-img-top" 
                         style="height: 180px; object-fit: cover;"
                         onerror="this.onerror=null;this.src='https://placehold.co/400x200?text=Error+Path';">
                    
                    <div class="card-body text-center p-2">
                        <h6 class="fw-bold mb-1" style="font-size: 0.9rem;">{{ $f->JudulFoto }}</h6>
                        <p class="text-muted small mb-2" style="font-size: 0.75rem;">
                            {{ $f->album->NamaAlbum ?? 'Umum' }}
                        </p>
                        <a href="{{ route('foto.show', $f->FotoID) }}" class="btn btn-sm w-100 text-white" style="background-color: #8D6E63; border-radius: 10px;">
                            Detail
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

</div>
@endsection