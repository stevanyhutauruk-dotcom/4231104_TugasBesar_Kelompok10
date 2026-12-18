<div class="row g-4">
    @forelse ($berita as $b)
        <div class="col-md-4">
            <div class="card h-100">
                <img class="card-img-top" src="{{ asset($b->gambar) }}" alt="{{ $b->judul }}">
                <div class="card-body">
                    <div class="small text-muted">{{ $b->tanggal_terbit->format('d-m-Y') }}</div>
                    <h3 class="h5">{{ $b->judul }}</h3>
                    <p>{{ \Illuminate\Support\Str::limit($b->isi, 90) }}</p>
                    <a class="stretched-link" href="{{ route('berita.detail', $b->id_berita) }}">Baca selengkapnya</a>
                </div>
            </div>
        </div>
    @empty
        <p class="text-muted">Belum ada berita.</p>
    @endforelse
</div>
