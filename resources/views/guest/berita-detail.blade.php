@extends('layouts.guest')
@section('title', $berita->judul)
@section('content')
<article class="mx-auto" style="max-width:800px">
    <h1>{{ $berita->judul }}</h1>
    <p class="text-muted">{{ $berita->kategori->nama_kategori }} &middot; {{ $berita->tanggal_terbit->format('d-m-Y') }} &middot; {{ $berita->jumlah_dibaca }} kali dibaca</p>
    <img class="img-fluid rounded mb-3" src="{{ asset($berita->gambar) }}" alt="{{ $berita->judul }}">
    <p>{!! nl2br(e($berita->isi)) !!}</p>
    <a href="{{ route('berita') }}">&larr; Kembali</a>
</article>
@endsection
