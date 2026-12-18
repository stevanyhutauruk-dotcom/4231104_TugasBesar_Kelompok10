@extends('layouts.guest')
@section('title', 'Profil')
@section('content')
@foreach ($profil as $p)
    <div class="card mb-3"><div class="card-body">
        <h2 class="h4">{{ $p->judul }}</h2>
        @if ($p->gambar) <img class="img-fluid rounded mb-3" style="max-width:480px" src="{{ asset($p->gambar) }}" alt="{{ $p->judul }}"> @endif
        <p class="mb-0">{!! nl2br(e($p->isi)) !!}</p>
    </div></div>
@endforeach
@endsection
