@extends('layouts.main')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header text-white" style="background-color: #8D6E63;">
                    <h5 class="mb-0"><i class="bi bi-pencil-square me-2"></i>Edit Foto</h5>
                </div>
                <div class="card-body p-4" style="background-color: #FDF5E6;">
                    
                    <form action="/foto/update/{{ $foto->FotoID }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Judul Foto</label>
                            <input type="text" name="JudulFoto" class="form-control" value="{{ $foto->JudulFoto }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Deskripsi</label>
                            <textarea name="DeskripsiFoto" class="form-control" rows="4" required>{{ $foto->DeskripsiFoto }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Album</label>
                            <select name="AlbumID" class="form-select">
                                @foreach($albums as $album)
                                    <option value="{{ $album->AlbumID }}" {{ $foto->AlbumID == $album->AlbumID ? 'selected' : '' }}>
                                        {{ $album->NamaAlbum }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Ganti Foto (Opsional)</label>
                            <div class="d-flex align-items-center gap-3 mb-2">
                                <img src="{{ asset('uploads/'.$foto->LokasiFile) }}" width="100" class="img-thumbnail rounded shadow-sm">
                                <small class="text-muted">Foto saat ini</small>
                            </div>
                            <input type="file" name="image" class="form-control">
                            <small class="text-muted italic">*Kosongkan jika tidak ingin mengganti file gambar.</small>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="/admin/dashboard" class="btn btn-secondary px-4 rounded-pill">Batal</a>
                            <button type="submit" class="btn text-white px-4 rounded-pill" style="background-color: #8D6E63;">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection