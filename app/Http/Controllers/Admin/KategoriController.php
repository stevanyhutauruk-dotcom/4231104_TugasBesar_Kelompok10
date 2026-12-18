<?php

namespace App\Http\Controllers\Admin;

use App\Models\KategoriBerita;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class KategoriController extends CrudController
{
    protected string $model = KategoriBerita::class;
    protected string $judul = 'Kategori Berita';
    protected string $route = 'kategori';
    protected bool $catatAdmin = false;

    protected function fields(): array
    {
        return [
            'nama_kategori' => ['label' => 'Nama Kategori', 'type' => 'text'],
        ];
    }

    protected function rules(?Model $item): array
    {
        return [
            'nama_kategori' => ['required', 'max:50', Rule::unique('kategori_berita', 'nama_kategori')->ignore($item)],
        ];
    }

    protected function columns(): array
    {
        return [
            'Nama Kategori' => fn ($d) => $d->nama_kategori,
            'Jumlah Berita' => fn ($d) => $d->berita()->count(),
        ];
    }
}
