@extends('layouts.guest')
@section('title', 'Berita')
@section('content')
<h1 class="h3 mb-3">Berita & Kegiatan</h1>
@include('guest.kartu-berita')
<div class="mt-4">{{ $berita->links() }}</div>
@endsection
