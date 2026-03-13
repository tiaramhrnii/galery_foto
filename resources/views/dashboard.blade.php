@extends('layouts.app')

@section('title','Dashboard')

@section('content')

<div class="container mt-4">

<!-- HEADER -->
<div class="row mb-4">
<div class="col-md-12">

<div class="p-4 text-white shadow-sm rounded-4 d-flex justify-content-between align-items-center" style="background-color:#8D6E63;">

<div>
<h2 class="fw-bold mb-0">
<i class="fa-solid fa-gauge-high me-2"></i>Panel Administrator
</h2>

<p class="mb-0 opacity-75">
Kelola koleksi foto dan album galeri secara efisien.
</p>
</div>

<div class="d-flex gap-2">

<button type="button"
class="btn text-white fw-bold rounded-pill px-4 shadow-sm"
style="background-color:#A1887F;"
data-bs-toggle="modal"
data-bs-target="#modalAlbum">

<i class="fa-solid fa-folder-plus me-1"></i> Album
</button>

<a href="{{ route('foto.create') }}"
class="btn btn-light fw-bold rounded-pill px-4 shadow-sm"
style="color:#5D4037;">

<i class="fa-solid fa-plus me-1"></i> Unggah Foto
</a>

</div>

</div>
</div>
</div>


<!-- ALERT -->
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4"
style="background-color:#D7CCC8;color:#4E342E;">

<strong>Berhasil!</strong> {{ session('success') }}

<button type="button" class="btn-close" data-bs-dismiss="alert"></button>

</div>
@endif


<!-- STATISTIK -->
<div class="row mb-4 text-center">

<div class="col-md-6 mb-3">

<div class="card shadow-sm border-0 border-bottom border-4"
style="border-color:#8D6E63;border-radius:15px;">

<div class="card-body">

<h6 class="text-muted text-uppercase small fw-bold">
Total Album
</h6>

<h2 class="fw-bold mb-0" style="color:#5D4037;">
{{ $albums->count() }}
</h2>

</div>
</div>
</div>


<div class="col-md-6 mb-3">

<div class="card shadow-sm border-0 border-bottom border-4"
style="border-color:#A1887F;border-radius:15px;">

<div class="card-body">

<h6 class="text-muted text-uppercase small fw-bold">
Total Foto
</h6>

<h2 class="fw-bold mb-0" style="color:#5D4037;">
{{ $fotos->count() }}
</h2>

</div>
</div>
</div>

</div>



<!-- TABEL FOTO -->
<div class="card shadow-sm border-0 mb-5" style="border-radius:15px;">

<div class="card-header bg-white py-3">
<h5 class="fw-bold mb-0" style="color:#5D4037;">
Daftar Foto Terbaru
</h5>
</div>

<div class="card-body p-0">

<div class="table-responsive">

<table class="table table-hover align-middle mb-0">

<thead style="background-color:#EFEBE9;">

<tr>
<th class="ps-4">Preview</th>
<th>Info Foto</th>
<th>Album</th>
<th class="text-center">Aksi</th>
</tr>

</thead>


<tbody>

@forelse($fotos as $foto)

<tr>

<td class="ps-4">

<img src="{{ asset('storage/'.$foto->LokasiFile) }}"
class="rounded shadow-sm"
style="width:70px;height:50px;object-fit:cover;"
onerror="this.src='https://placehold.co/70x50?text=No+Image'">

</td>

<td>

<div class="fw-bold" style="color:#5D4037;">
{{ $foto->JudulFoto }}
</div>

<small class="text-muted">
{{ date('d M Y', strtotime($foto->TanggalUnggah)) }}
</small>

</td>

<td>

<span class="badge fw-normal"
style="background-color:#D7CCC8;color:#5D4037;">

{{ $foto->album->NamaAlbum ?? 'Tanpa Album' }}

</span>

</td>

<td class="text-center">

<div class="btn-group">

<button class="btn btn-light btn-sm"
data-bs-toggle="modal"
data-bs-target="#modalDetail{{ $foto->FotoID }}">

<i class="fa-solid fa-eye text-primary"></i>

</button>


<a href="{{ route('foto.edit',$foto->FotoID) }}"
class="btn btn-light btn-sm">

<i class="fa-solid fa-pen-to-square text-warning"></i>

</a>


<form action="{{ route('foto.destroy',$foto->FotoID) }}"
method="POST"
class="d-inline">

@csrf
@method('DELETE')

<button type="submit"
class="btn btn-light btn-sm"
onclick="return confirm('Hapus?')">

<i class="fa-solid fa-trash text-danger"></i>

</button>

</form>

</div>

</td>

</tr>

@empty

<tr>
<td colspan="4" class="text-center py-4">
Belum ada data.
</td>
</tr>

@endforelse

</tbody>

</table>

</div>
</div>
</div>



<!-- PREVIEW GALERI -->
<h5 class="fw-bold mb-3" style="color:#5D4037;">
Preview Galeri
</h5>

<div class="row">

@foreach($fotos as $foto)

<div class="col-md-3 col-sm-6 mb-4">

<div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden gallery-hover">

<img src="{{ asset('storage/'.$foto->LokasiFile) }}"
class="card-img-top"
style="height:180px;object-fit:cover;">

<div class="card-body p-3">

<h6 class="fw-bold mb-1 text-truncate" style="color:#5D4037;">
{{ $foto->JudulFoto }}
</h6>

<small class="text-muted d-block mb-2">
{{ $foto->album->NamaAlbum ?? 'Umum' }}
</small>

<button class="btn btn-sm w-100 rounded-pill text-white"
style="background-color:#8D6E63;"
data-bs-toggle="modal"
data-bs-target="#modalDetail{{ $foto->FotoID }}">

Detail

</button>

</div>
</div>
</div>

@endforeach

</div>



<!-- MODAL ALBUM -->
<div class="modal fade" id="modalAlbum">

<div class="modal-dialog modal-dialog-centered">

<div class="modal-content">

<form action="{{ route('album.store') }}" method="POST">

@csrf

<div class="modal-header text-white" style="background:#6D4C41;">
<h5 class="modal-title">Buat Album</h5>
<button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">

<label class="fw-bold">Nama Album</label>
<input type="text" name="NamaAlbum" class="form-control mb-3" required>

<label class="fw-bold">Deskripsi</label>
<textarea name="Deskripsi" class="form-control" required></textarea>

</div>

<div class="modal-footer">

<button class="btn btn-secondary" data-bs-dismiss="modal">
Batal
</button>

<button class="btn text-white" style="background:#6D4C41;">
Simpan
</button>

</div>

</form>

</div>
</div>
</div>



<!-- MODAL DETAIL FOTO -->
@foreach($fotos as $foto)

<div class="modal fade" id="modalDetail{{ $foto->FotoID }}">

<div class="modal-dialog modal-lg modal-dialog-centered">

<div class="modal-content">

<div class="row g-0">

<div class="col-md-7 bg-dark d-flex align-items-center justify-content-center">

<img src="{{ asset('storage/'.$foto->LokasiFile) }}"
style="max-width:100%;max-height:400px;object-fit:cover;">

</div>

<div class="col-md-5 p-4">

<h4 class="fw-bold">{{ $foto->JudulFoto }}</h4>

<span class="badge mb-3"
style="background:#D7CCC8;color:#5D4037;">

{{ $foto->album->NamaAlbum ?? 'Tanpa Album' }}

</span>

<p class="text-muted small">
{{ date('d F Y', strtotime($foto->TanggalUnggah)) }}
</p>

<hr>

<p>{{ $foto->DeskripsiFoto }}</p>

<div class="text-danger fw-bold">
<i class="fa-solid fa-heart me-2"></i>
{{ $foto->likes->count() }} Suka
</div>

</div>

</div>

<div class="modal-footer border-0">
<button class="btn btn-secondary" data-bs-dismiss="modal">
Tutup
</button>
</div>

</div>
</div>
</div>

@endforeach

</div>

@endsection