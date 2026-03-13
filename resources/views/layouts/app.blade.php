<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GalleryKu</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #Fdf6f0; 
            color: #5D4037;
        }

        .navbar {
            background-color: #8D6E63 !important; 
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .navbar-brand, .nav-link {
            color: #ffffff !important;
            font-weight: 600;
        }

        .nav-link:hover {
            color: #D7CCC8 !important;
        .header-section {
            background-color: #A1887F; 
            color: white;
            padding: 40px 0;
            border-bottom-left-radius: 50px;
            border-bottom-right-radius: 50px;
            margin-bottom: 30px;
        }

        .card-aesthetic {
            border: none;
            border-radius: 20px;
            background-color: #ffffff;
            transition: transform 0.3s ease;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        .card-aesthetic:hover {
            transform: translateY(-10px);
        }

        .btn-primary-aesthetic {
            background-color: #8D6E63;
            border: none;
            border-radius: 10px;
            color: white;
            padding: 8px 20px;
        }

        .btn-primary-aesthetic:hover {
            background-color: #6D4C41;
            color: #D7CCC8;
        }

        footer {
            margin-top: 50px;
            padding: 20px 0;
            text-align: center;
            font-size: 0.9rem;
            color: #8D6E63;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('dashboard') }}">📸 GalleryKu</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    @auth
                        <li class="nav-link text-white-50">Halo, {{ Auth::user()->Username }}</li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Beranda</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('album.index') }}">Album</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('foto.create') }}">Upload</a></li>
                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="nav-link btn btn-link" style="text-decoration: none;">Keluar</button>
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

    <main>
        @yield('content')
    </main>

    <footer>
        <p>&copy; 2026 GalleryKu</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>