@extends('layouts.admin')
@section('content')
<h1 class="h3 mb-3">{{ $item->exists ? 'Ubah' : 'Tambah' }} {{ $judul }}</h1>
@if ($errors->any())
    <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach</ul></div>
@endif
<form method="post" enctype="multipart/form-data" class="bg-white p-4 rounded shadow-sm" style="max-width:720px"
      action="{{ $item->exists ? route("admin.$route.update", $item->getKey()) : route("admin.$route.store") }}">
    @csrf
    @if ($item->exists) @method('PUT') @endif
    @foreach ($fields as $nama => $f)
        @php($nilai = old($nama, $item->$nama instanceof \DateTimeInterface ? $item->$nama->format('Y-m-d') : $item->$nama))
        <div class="mb-3">
            <label class="form-label" for="{{ $nama }}">{{ $f['label'] }}</label>
            @if ($f['type'] === 'textarea')
                <textarea class="form-control" rows="6" id="{{ $nama }}" name="{{ $nama }}">{{ $nilai }}</textarea>
            @elseif ($f['type'] === 'select')
                <select class="form-select" id="{{ $nama }}" name="{{ $nama }}">
                    @foreach ($f['options'] as $k => $v) <option value="{{ $k }}" @selected((string) $nilai === (string) $k)>{{ $v }}</option> @endforeach
                </select>
            @elseif ($f['type'] === 'file')
                <input class="form-control" type="file" id="{{ $nama }}" name="{{ $nama }}">
                @if ($item->$nama) <div class="form-text"><a href="{{ asset($item->$nama) }}" target="_blank">Lihat file saat ini</a> (kosongkan jika tidak diganti)</div> @endif
            @else
                <input class="form-control" type="{{ $f['type'] }}" id="{{ $nama }}" name="{{ $nama }}" value="{{ $nilai }}">
            @endif
        </div>
    @endforeach
    <button class="btn btn-primary">Simpan</button>
    <a class="btn btn-secondary" href="{{ route("admin.$route.index") }}">Batal</a>
</form>
@endsection
