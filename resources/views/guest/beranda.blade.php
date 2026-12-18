@extends('layouts.guest')
@section('hero')
<header class="hero text-white text-center py-5">
    <h1 class="display-5 fw-bold">Selamat Datang di TK Santa Maria Tarutung</h1>
    <p class="lead mb-4">Tempat anak belajar, bermain, dan bertumbuh dalam kasih.</p>
    <a class="btn btn-warning" href="{{ route('profil') }}">Kenali Sekolah Kami</a>
</header>
@endsection
@section('content')
<h2 class="h4 mb-3">Pengumuman Berlaku</h2>
<div class="list-group mb-4">
    @forelse ($pengumuman as $p)
        <a class="list-group-item list-group-item-action" href="{{ route('pengumuman') }}">{{ $p->judul }} <span class="text-muted small">(s.d. {{ $p->tanggal_selesai->format('d-m-Y') }})</span></a>
    @empty
        <div class="list-group-item text-muted">Belum ada pengumuman.</div>
    @endforelse
</div>
<h2 class="h4 mb-3">Berita Terbaru</h2>
@include('guest.kartu-berita')
@endsection
