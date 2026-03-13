@extends('layouts.main')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-0" style="border-radius: 15px; overflow: hidden;">
                {{-- Header Card dengan warna Cokelat Estetik --}}
                <div class="card-header py-3 text-white border-0" style="background-color: #8D6E63;">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-plus-circle me-2"></i>Tambah Foto Baru</h5>
                </div>
                
                <div class="card-body p-4">
                    @if(session('success'))
                        <div class="alert alert-success border-0 shadow-sm">
                            {{ session('success') }}
                        </div>
                    @endif

                    {{-- Form Unggah Foto --}}
                    <form action="{{ route('foto.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold" style="color: #5D4037;">Judul Foto</label>
                            <input type="text" name="JudulFoto" class="form-control @error('JudulFoto') is-invalid @enderror" 
                                   placeholder="Masukkan judul foto..." value="{{ old('JudulFoto') }}">
                            @error('JudulFoto')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold" style="color: #5D4037;">Deskripsi Foto</label>
                            <textarea name="DeskripsiFoto" class="form-control @error('DeskripsiFoto') is-invalid @enderror" 
                                      rows="4" placeholder="Ceritakan tentang foto ini...">{{ old('DeskripsiFoto') }}</textarea>
                            @error('DeskripsiFoto')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold" style="color: #5D4037;">Pilih Album</label>
                            <select name="AlbumID" class="form-select @error('AlbumID') is-invalid @enderror">
                                <option value="" selected disabled>-- Pilih Album --</option>
                                @forelse($albums as $album)
                                    <option value="{{ $album->AlbumID }}" {{ old('AlbumID') == $album->AlbumID ? 'selected' : '' }}>
                                        {{ $album->NamaAlbum }}
                                    </option>
                                @empty
                                    <option value="" disabled>Tidak ada album tersedia</option>
                                @endforelse
                            </select>
                            <div class="form-text text-muted small">
                                Belum ada album? Hubungi Admin untuk membuat album baru.
                            </div>
                            @error('AlbumID')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold" style="color: #5D4037;">File Foto</label>
                            <input type="file" name="image" class="form-control @error('image') is-invalid @enderror">
                            <div class="form-text text-muted small">Format: JPG, PNG, JPEG (Max 2MB)</div>
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- PERBAIKAN NAVIGASI: Menggunakan url() agar tidak error RouteNotFound --}}
                        <div class="d-flex justify-content-between pt-2">
                            <a href="{{ url('/dashboard') }}" class="btn btn-secondary px-4 shadow-sm rounded-pill">
                                <i class="bi bi-arrow-left me-1"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-primary px-4 shadow-sm fw-bold rounded-pill" style="background-color: #6D4C41; border: none;">
                                <i class="bi bi-cloud-arrow-up me-1"></i> Unggah Foto
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection