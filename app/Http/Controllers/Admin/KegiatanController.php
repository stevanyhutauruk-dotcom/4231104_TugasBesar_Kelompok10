<?php

namespace App\Http\Controllers\Admin;

use App\Models\Kegiatan;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class KegiatanController extends CrudController
{
    protected string $model = Kegiatan::class;
    protected string $judul = 'Kegiatan (Album Galeri)';
    protected string $route = 'kegiatan';

    protected function fields(): array
    {
        return [
            'nama_kegiatan' => ['label' => 'Nama Kegiatan', 'type' => 'text'],
            'deskripsi' => ['label' => 'Deskripsi', 'type' => 'textarea'],
            'tanggal_kegiatan' => ['label' => 'Tanggal', 'type' => 'date'],
            'lokasi' => ['label' => 'Lokasi', 'type' => 'text'],
        ];
    }

    protected function rules(?Model $item): array
    {
        return [
            'nama_kegiatan' => ['required', 'max:150', Rule::unique('kegiatan')->where('tanggal_kegiatan', request('tanggal_kegiatan'))->ignore($item)],
            'deskripsi' => ['nullable'],
            'tanggal_kegiatan' => ['required', 'date'],
            'lokasi' => ['required', 'max:100'],
        ];
    }

    protected function columns(): array
    {
        return [
            'Kegiatan' => fn ($d) => $d->nama_kegiatan,
            'Tanggal' => fn ($d) => $d->tanggal_kegiatan->format('d-m-Y'),
            'Jumlah Foto' => fn ($d) => $d->foto()->count(),
        ];
    }

    // Baris galeri terhapus otomatis (ON DELETE CASCADE), file fotonya dihapus di sini.
    protected function filesMilik(Model $item): array
    {
        return $item->foto->pluck('gambar')->all();
    }
}
