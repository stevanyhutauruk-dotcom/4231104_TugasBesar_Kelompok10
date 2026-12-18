@extends('layouts.admin')
@section('content')
<h1 class="h3 mb-3">Dashboard</h1>
<div class="row g-3">
    @foreach (['Berita' => \App\Models\Berita::count(), 'Pengumuman' => \App\Models\Pengumuman::count(), 'Foto Galeri' => \App\Models\Galeri::count(), 'Guru' => \App\Models\Guru::count(), 'Kelas' => \App\Models\Kelas::count()] as $label => $jumlah)
        <div class="col-6 col-lg-3"><div class="card"><div class="card-body"><div class="text-muted">{{ $label }}</div><div class="display-6">{{ $jumlah }}</div></div></div></div>
    @endforeach
</div>
@endsection
