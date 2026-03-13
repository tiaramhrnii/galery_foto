@extends('layouts.main')

@section('content')
<div class="container mt-5 mb-5">
    <div class="card shadow-sm border-0" style="border-radius: 20px; overflow: hidden;">
        <div class="row g-0">

            {{-- Bagian Gambar --}}
            <div class="col-md-7 d-flex align-items-center justify-content-center" style="min-height: 500px; background-color: #2b1d19 !important;">
                @if($foto->LokasiFile)
                    <img src="/uploads/{{ str_replace(' ', '%20', $foto->LokasiFile) }}" 
                         class="img-fluid"
                         alt="{{ $foto->JudulFoto }}"
                         style="max-height: 500px; width: 100%; object-fit: contain;"
                         onerror="this.onerror=null;this.src='https://placehold.co/600x400?text=Gambar+Tidak+Tersedia';">
                @else
                    <div class="p-5 text-center text-white">
                        <i class="bi bi-image" style="font-size: 3rem;"></i>
                        <p>Gambar tidak ditemukan di folder uploads</p>
                    </div>
                @endif
            </div>

            {{-- Bagian Informasi Foto --}}
            <div class="col-md-5 d-flex flex-column">
                <div class="card-body p-4 d-flex flex-column h-100">

                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h2 class="card-title fw-bold mb-0" style="color: #4E342E;">{{ $foto->JudulFoto }}</h2>
                        <span class="badge rounded-pill px-3" style="background-color: #D7CCC8; color: #5D4037;">
                            {{ $foto->album->NamaAlbum ?? 'Umum' }}
                        </span>
                    </div>

                    <p class="text-muted small">
                        Diunggah oleh: <span class="fw-bold">{{ $foto->user->Username ?? 'Admin' }}</span> 
                        <span class="ms-2">|</span> 
                        <span class="ms-2">{{ \Carbon\Carbon::parse($foto->TanggalUnggah)->format('d M Y') }}</span>
                    </p>

                    <div class="mt-3 p-3 rounded" style="background-color: #FDF5E6; border-left: 5px solid #8D6E63;">
                        <p class="mb-0 text-dark" style="font-style: italic;">
                            "{{ $foto->DeskripsiFoto }}"
                        </p>
                    </div>

                    <hr class="my-4">

                    {{-- Statistik Like & Komentar --}}
                    <div class="d-flex gap-4 align-items-center mb-3">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-heart-fill text-danger me-2"></i>
                            <span><strong>{{ $foto->likes()->count() }}</strong> Suka</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="bi bi-chat-left-text-fill text-primary me-2"></i>
                            <span><strong>{{ $foto->komentars()->count() }}</strong> Komentar</span>
                        </div>
                    </div>

                    {{-- Area Komentar Dinamis (Nested Reply) --}}
                    <div class="komentar-scroll mb-4 flex-grow-1" style="max-height: 300px; overflow-y: auto; background: #fcfcfc; padding: 15px; border-radius: 10px;">
                        @forelse($foto->komentars->where('parent_id', null) as $kom)
                            {{-- Komentar Utama --}}
                            <div class="mb-3 border-bottom pb-2">
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="fw-bold text-dark">{{ $kom->user->Username }}</small>
                                    <small class="text-muted" style="font-size: 10px;">{{ $kom->TanggalKomentar->diffForHumans() }}</small>
                                </div>
                                <p class="small mb-1">{{ $kom->IsiKomentar }}</p>
                                <a href="javascript:void(0)" onclick="replyTo('{{ $kom->KomentarID }}', '{{ $kom->user->Username }}')" class="text-decoration-none small fw-bold" style="color: #8D6E63; font-size: 11px;">
                                    <i class="bi bi-reply-fill"></i> Balas
                                </a>

                                {{-- Menampilkan Balasan Admin/User (Nested) --}}
                                @foreach($foto->komentars->where('parent_id', $kom->KomentarID) as $reply)
                                    <div class="ms-4 mt-2 p-2 rounded shadow-sm" style="background-color: #f5f5f5; border-left: 3px solid #8D6E63;">
                                        <div class="d-flex justify-content-between">
                                            <small class="fw-bold {{ $reply->user->Username == 'adminfoto' ? 'text-primary' : '' }}">
                                                {{ $reply->user->Username }} 
                                                @if($reply->user->Username == 'adminfoto') 
                                                    <span class="badge bg-dark ms-1" style="font-size: 8px;">Admin</span> 
                                                @endif
                                            </small>
                                            <small class="text-muted" style="font-size: 9px;">{{ $reply->TanggalKomentar->diffForHumans() }}</small>
                                        </div>
                                        <p class="small mb-0">{{ $reply->IsiKomentar }}</p>
                                    </div>
                                @endforeach
                            </div>
                        @empty
                            <p class="text-muted small text-center my-3">Belum ada komentar.</p>
                        @endforelse
                    </div>

                    {{-- Label Indikator Sedang Membalas --}}
                    <div id="reply-label" class="mb-2 p-2 rounded d-none border" style="background-color: #EFEBE9;">
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">Membalas: <strong id="reply-username"></strong></small>
                            <button type="button" class="btn-close" style="font-size: 8px;" onclick="cancelReply()"></button>
                        </div>
                    </div>

                    {{-- Form Input Komentar --}}
                    <form action="{{ route('komentar.store') }}" method="POST" class="mb-3" id="comment-form">
                        @csrf
                        <input type="hidden" name="FotoID" value="{{ $foto->FotoID }}">
                        <input type="hidden" name="parent_id" id="parent_id"> {{-- Hidden ID untuk Reply --}}
                        
                        <div class="input-group shadow-sm">
                            <input type="text" name="IsiKomentar" id="IsiKomentar" class="form-control form-control-sm border-0 bg-light" placeholder="Tambah komentar..." required>
                            <button class="btn btn-sm text-white px-3" type="submit" style="background-color: #8D6E63;">
                                <i class="bi bi-send"></i>
                            </button>
                        </div>
                    </form>

                    {{-- Tombol Aksi --}}
                    <div class="d-grid gap-2 d-md-flex mt-auto">
                        <a href="{{ route('user.dashboard') }}" class="btn btn-outline-secondary px-4 rounded-pill">
                            <i class="bi bi-arrow-left me-1"></i> Kembali
                        </a>
                        
                        <form action="{{ route('like.store') }}" method="POST" class="flex-grow-1">
                            @csrf
                            <input type="hidden" name="FotoID" value="{{ $foto->FotoID }}">
                            <button type="submit" class="btn text-white px-4 rounded-pill w-100" style="background-color: #8D6E63;">
                                <i class="bi bi-heart-fill me-1"></i> Suka
                            </button>
                        </form>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

{{-- Script JavaScript untuk Logika Balas --}}
<script>
    function replyTo(id, username) {
        document.getElementById('parent_id').value = id;
        document.getElementById('reply-username').innerText = username;
        document.getElementById('reply-label').classList.remove('d-none');
        document.getElementById('IsiKomentar').placeholder = "Balas " + username + "...";
        document.getElementById('IsiKomentar').focus();
    }

    function cancelReply() {
        document.getElementById('parent_id').value = '';
        document.getElementById('reply-label').classList.add('d-none');
        document.getElementById('IsiKomentar').placeholder = "Tambah komentar...";
    }
</script>

@endsection