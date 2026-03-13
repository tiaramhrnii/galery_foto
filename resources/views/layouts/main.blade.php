<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GalleryKu | Estetik & Minimalis</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        body { 
            background-color: #FDF5E6; 
            color: #5D4037; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
        }

        /* Navbar Custom */
        .navbar {
            background-color: #8D6E63 !important;
            padding: 15px 0;
        }

        .navbar-brand {
            font-size: 1.5rem;
            letter-spacing: 1px;
        }

        .nav-link { 
            cursor: pointer; 
            color: rgba(255, 255, 255, 0.8) !important;
            transition: 0.3s;
            margin: 0 5px;
        }

        .nav-link:hover, .nav-link.active {
            color: #FFFFFF !important;
            font-weight: bold;
            transform: translateY(-1px);
        }

        /* Card & UI Styling */
        .card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            background-color: #ffffff;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        .btn-primary {
            background-color: #6D4C41;
            border-color: #5D4037;
            transition: 0.3s;
        }

        .btn-primary:hover {
            background-color: #5D4037;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }

        .alert {
            border-radius: 12px;
            border: none;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm mb-4">
        <div class="container">
            {{-- Perbaikan: Logo mengarah ke user.dashboard sesuai Gambar 2 --}}
            <a class="navbar-brand fw-bold" href="{{ route('user.dashboard') }}">
                <i class="bi bi-camera-reels-fill me-2"></i>GalleryKu
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    @auth
                        {{-- Menu untuk Admin --}}
                        @if(Auth::user()->role == 'admin')
                            <li class="nav-item">
                                <a class="nav-link {{ Request::is('admin/dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                                    <i class="bi bi-grid-1x2-fill me-1"></i> Panel Admin
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ Request::is('album*') ? 'active' : '' }}" href="{{ route('album.index') }}">
                                    <i class="bi bi-folder-fill me-1"></i> Album
                                </a>
                            </li>
                        @endif

                        {{-- Menu Dashboard Personal (Galeri Saya) --}}
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('dashboard') ? 'active' : '' }}" href="{{ route('user.dashboard') }}">
                                <i class="bi bi-images me-1"></i> Galeri Saya
                            </a>
                        </li>

                        {{-- Menu Unggah --}}
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('foto/create') ? 'active' : '' }}" href="{{ route('foto.create') }}">
                                <i class="bi bi-plus-circle-fill me-1"></i> Unggah
                            </a>
                        </li>

                        {{-- Tombol Keluar (Sesuai rute POST agar tidak error 419) --}}
                        <li class="nav-item ms-lg-3">
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf {{-- WAJIB: Kunci keamanan agar tidak Page Expired --}}
                                <button type="submit" class="btn btn-outline-light btn-sm rounded-pill px-3 fw-bold">
                                    <i class="bi bi-door-open me-1"></i> Keluar ({{ Auth::user()->Username }})
                                </button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Masuk</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Daftar</a></li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-2 mb-5">
        {{-- Flash Message jika ada sukses/error --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>