@extends('layouts.admin')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">{{ $judul }}</h1>
    <a class="btn btn-primary" href="{{ route("admin.$route.create") }}">+ Tambah</a>
</div>
<div class="table-responsive bg-white rounded shadow-sm">
    <table class="table table-hover align-middle mb-0">
        <thead><tr>
            @foreach ($columns as $label => $fn) <th>{{ $label }}</th> @endforeach
            <th class="text-end">Aksi</th>
        </tr></thead>
        <tbody>
        @forelse ($data as $d)
            <tr>
                @foreach ($columns as $fn) <td>{{ $fn($d) }}</td> @endforeach
                <td class="text-end text-nowrap">
                    <a class="btn btn-sm btn-warning" href="{{ route("admin.$route.edit", $d->getKey()) }}">Ubah</a>
                    <form class="d-inline" method="post" action="{{ route("admin.$route.destroy", $d->getKey()) }}" onsubmit="return confirm('Hapus data ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="{{ count($columns) + 1 }}" class="text-center text-muted">Belum ada data.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $data->links() }}</div>
@endsection
