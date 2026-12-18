@extends('layouts.guest')
@section('title', 'Guru & Kelas')
@section('content')
<h1 class="h3">Guru</h1>
<table class="table bg-white">
    <thead><tr><th>Nama</th><th>Jabatan</th></tr></thead>
    <tbody>@foreach ($guru as $g) <tr><td>{{ $g->nama_guru }}</td><td>{{ $g->jabatan }}</td></tr> @endforeach</tbody>
</table>
<h2 class="h3 mt-4">Kelas</h2>
<table class="table bg-white">
    <thead><tr><th>Kelas</th><th>Kelompok</th><th>Kapasitas</th><th>Wali Kelas</th></tr></thead>
    <tbody>@foreach ($kelas as $k) <tr><td>{{ $k->nama_kelas }}</td><td>{{ $k->kelompok }}</td><td>{{ $k->kapasitas }}</td><td>{{ $k->wali?->nama_guru ?? '-' }}</td></tr> @endforeach</tbody>
</table>
@endsection
