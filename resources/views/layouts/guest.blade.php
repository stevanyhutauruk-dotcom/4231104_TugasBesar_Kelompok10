<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Beranda') - TK Santa Maria Tarutung</title>
    <link href="{{ asset('vendor/bootstrap.min.css') }}" rel="stylesheet">
    <style>
        body { background: #fffaf0; }
        .bg-tk { background: #1b5e8c; }
        .hero { background: linear-gradient(rgba(10,40,70,.55), rgba(10,40,70,.55)), url('{{ asset('images/gedung.jpg') }}') center / cover; min-height: 460px; display: flex; flex-direction: column; justify-content: center; align-items: center; text-shadow: 0 2px 8px rgba(0,0,0,.6); }
        .card { border: 0; box-shadow: 0 4px 16px rgba(0,0,0,.08); }
        .card-img-top { aspect-ratio: 8/5; object-fit: cover; }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">
<nav class="navbar navbar-expand-lg navbar-dark bg-tk">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('beranda') }}">TK Santa Maria Tarutung</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-label="Menu"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto">
                @foreach (['beranda' => 'Beranda', 'profil' => 'Profil', 'sekolah' => 'Data Sekolah', 'berita' => 'Berita', 'pengumuman' => 'Pengumuman', 'galeri' => 'Galeri', 'guru' => 'Guru & Kelas', 'kontak' => 'Kontak'] as $r => $t)
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs($r.'*') ? 'active' : '' }}" href="{{ route($r) }}">{{ $t }}</a></li>
                @endforeach
            </ul>
        </div>
    </div>
</nav>
@yield('hero')
<main class="container py-4 flex-grow-1">@yield('content')</main>
<footer class="bg-tk text-white text-center py-3 small">
    &copy; {{ date('Y') }} TK Santa Maria Tarutung &middot; <a class="link-light" href="{{ route('login') }}">Login Admin</a>
</footer>
<script src="{{ asset('vendor/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
