<?php

namespace App\Http\Controllers\Admin;

use App\Models\Galeri;
use App\Models\Kegiatan;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\HtmlString;

class GaleriController extends CrudController
{
    protected string $model = Galeri::class;
    protected string $judul = 'Data Galeri';
    protected string $route = 'galeri';
    protected bool $catatAdmin = false;

    protected function fields(): array
    {
        return [
            'id_kegiatan' => ['label' => 'Kegiatan', 'type' => 'select', 'options' => Kegiatan::orderByDesc('tanggal_kegiatan')->pluck('nama_kegiatan', 'id_kegiatan')->all()],
            'keterangan' => ['label' => 'Keterangan', 'type' => 'text'],
            'gambar' => ['label' => 'Foto', 'type' => 'file'],
        ];
    }

    protected function rules(?Model $item): array
    {
        return [
            'id_kegiatan' => ['required', 'exists:kegiatan,id_kegiatan'],
            'keterangan' => ['required', 'max:200'],
            'gambar' => [$item ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    protected function columns(): array
    {
        return [
            'Foto' => fn ($d) => new HtmlString('<img src="'.e(asset($d->gambar)).'" width="90" alt="">'),
            'Kegiatan' => fn ($d) => $d->kegiatan->nama_kegiatan,
            'Keterangan' => fn ($d) => $d->keterangan,
        ];
    }
}
