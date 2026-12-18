@extends('layouts.guest')
@section('title', 'Galeri')
@section('content')
@forelse ($kegiatan as $k)
    <h2 class="h4">{{ $k->nama_kegiatan }}</h2>
    <p class="text-muted">{{ $k->tanggal_kegiatan->format('d-m-Y') }} &middot; {{ $k->lokasi }}</p>
    <div class="row g-3 mb-4">
        @foreach ($k->foto as $f)
            <div class="col-6 col-md-3"><div class="card">
                <a href="{{ asset($f->gambar) }}" target="_blank"><img class="card-img-top" src="{{ asset($f->gambar) }}" alt="{{ $f->keterangan }}"></a>
                <div class="card-body py-2 small">{{ $f->keterangan }}</div>
            </div></div>
        @endforeach
    </div>
@empty
    <p class="text-muted">Belum ada foto.</p>
@endforelse
@endsection
