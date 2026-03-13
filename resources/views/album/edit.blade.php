@extends('layouts.main')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-header text-white py-3" style="background-color: #8D6E63;">
                    <h5 class="fw-bold mb-0"><i class="bi bi-folder-fill me-2"></i>Edit Detail Album</h5>
                </div>
                <div class="card-body p-4" style="background-color: #FDF5E6;">
                    <form action="/album/update/{{ $album->AlbumID }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label fw-bold" style="color: #5D4037;">Nama Album</label>
                            <input type="text" name="NamaAlbum" class="form-control" value="{{ $album->NamaAlbum }}" required style="border-color: #D7CCC8;">
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold" style="color: #5D4037;">Deskripsi Album</label>
                            <textarea name="Deskripsi" class="form-control" rows="4" required style="border-color: #D7CCC8;">{{ $album->Deskripsi }}</textarea>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="/album" class="btn btn-secondary px-4 rounded-pill">Batal</a>
                            <button type="submit" class="btn text-white px-4 fw-bold rounded-pill" style="background-color: #6D4C41;">
                                Update Album
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection