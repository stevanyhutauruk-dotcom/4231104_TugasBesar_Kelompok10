@extends('layouts.guest')
@section('title', 'Data Sekolah')
@section('content')
@if ($s)
<h1 class="h3 mb-3">Data {{ $s->nama_sekolah }}</h1>
<img class="img-fluid rounded shadow-sm mb-3" style="max-width:520px" src="{{ asset('images/gedung.jpg') }}" alt="Gedung sekolah">
<table class="table table-striped bg-white">
    <tr><th>NPSN</th><td>{{ $s->npsn }}</td></tr>
    <tr><th>Status</th><td>{{ $s->status }}</td></tr>
    <tr><th>Alamat</th><td>{{ $s->alamat }}</td></tr>
    <tr><th>Kepala Sekolah</th><td>{{ $s->kepala_sekolah }}</td></tr>
    <tr><th>Telepon</th><td>{{ $s->telepon }}</td></tr>
    <tr><th>Akreditasi</th><td>{{ $s->akreditasi }}</td></tr>
    <tr><th>SK Akreditasi</th><td>{{ $s->sk_akreditasi }}</td></tr>
    <tr><th>SK Pendirian</th><td>{{ $s->sk_pendirian }}</td></tr>
    <tr><th>Tanggal Pendirian</th><td>{{ $s->tanggal_pendirian?->format('d-m-Y') }}</td></tr>
    <tr><th>SK Operasional</th><td>{{ $s->sk_operasional }}</td></tr>
    <tr><th>Tanggal Operasional</th><td>{{ $s->tanggal_operasional?->format('d-m-Y') }}</td></tr>
    <tr><th>Peserta Didik</th><td>{{ ($s->siswa_laki + $s->siswa_perempuan).' anak ('.$s->siswa_laki.' laki-laki, '.$s->siswa_perempuan.' perempuan)' }}</td></tr>
    <tr><th>Rombongan Belajar</th><td>{{ $s->jumlah_rombel }}</td></tr>
    <tr><th>Guru</th><td>{{ $s->jumlah_guru }}</td></tr>
    <tr><th>Luas Tanah</th><td>{{ $s->luas_tanah_m2.' m2' }}</td></tr>
    <tr><th>Perpustakaan</th><td>{{ $s->jumlah_perpustakaan }}</td></tr>
    <tr><th>Daya Listrik</th><td>{{ $s->daya_listrik_watt.' watt' }}</td></tr>
</table>
<p class="small text-muted">Sumber: {{ $s->sumber_data }}</p>
@else
<p class="text-muted">Data sekolah belum diisi.</p>
@endif
@endsection
