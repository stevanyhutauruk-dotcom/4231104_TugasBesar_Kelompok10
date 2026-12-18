@extends('layouts.guest')
@section('title', 'Kontak')
@section('content')
<h1 class="h3 mb-3">Hubungi Kami</h1>
<dl class="row card card-body flex-row">
    @foreach ($kontak as $k)
        <dt class="col-sm-3">{{ $k->label }}</dt><dd class="col-sm-9">{{ $k->nilai }}</dd>
    @endforeach
</dl>
@endsection
