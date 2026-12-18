<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin - TK Santa Maria Tarutung</title>
    <link href="{{ asset('vendor/bootstrap.min.css') }}" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark px-3">
    <a class="navbar-brand" href="{{ route('admin.dashboard') }}">Panel Admin TK Santa Maria</a>
    <form method="post" action="{{ route('logout') }}" class="d-flex align-items-center gap-2">
        @csrf
        <span class="text-white-50 small">{{ auth()->user()->nama }}</span>
        <button class="btn btn-outline-light btn-sm">Logout</button>
    </form>
</nav>
<div class="container-fluid">
    <div class="row">
        <aside class="col-md-2 bg-white border-end py-3">
            <div class="nav nav-pills flex-md-column">
                @foreach (['dashboard' => 'Dashboard', 'sekolah' => 'Data Sekolah', 'profil' => 'Profil', 'kategori' => 'Kategori Berita', 'berita' => 'Berita', 'pengumuman' => 'Pengumuman', 'kegiatan' => 'Kegiatan', 'galeri' => 'Galeri', 'kontak' => 'Kontak', 'guru' => 'Guru', 'kelas' => 'Kelas'] as $r => $t)
                    @php($nama = $r === 'dashboard' ? 'admin.dashboard' : "admin.$r.index")
                    <a class="nav-link {{ request()->routeIs($r === 'dashboard' ? $nama : "admin.$r.*") ? 'active' : '' }}" href="{{ route($nama) }}">{{ $t }}</a>
                @endforeach
                <a class="nav-link" href="{{ route('beranda') }}" target="_blank">Lihat Website</a>
            </div>
        </aside>
        <main class="col-md-10 py-4">
            @if (session('sukses')) <div class="alert alert-success">{{ session('sukses') }}</div> @endif
            @if (session('gagal')) <div class="alert alert-danger">{{ session('gagal') }}</div> @endif
            @yield('content')
        </main>
    </div>
</div>
</body>
</html>
