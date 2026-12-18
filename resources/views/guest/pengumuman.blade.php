@extends('layouts.guest')
@section('title', 'Pengumuman')
@section('content')
<h1 class="h3 mb-3">Pengumuman</h1>
@forelse ($pengumuman as $p)
    <div class="card mb-3"><div class="card-body">
        <h2 class="h5">{{ $p->judul }}</h2>
        <div class="small text-muted mb-2">Berlaku {{ $p->tanggal_mulai->format('d-m-Y') }} s.d. {{ $p->tanggal_selesai->format('d-m-Y') }}</div>
        <p>{!! nl2br(e($p->isi)) !!}</p>
        <a class="btn btn-outline-primary btn-sm" href="{{ asset($p->file_lampiran) }}" download>Unduh lampiran ({{ $p->ukuran_file_kb }} KB)</a>
    </div></div>
@empty
    <p class="text-muted">Belum ada pengumuman.</p>
@endforelse
{{ $pengumuman->links() }}
@endsection
