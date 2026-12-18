<?php

namespace App\Http\Controllers\Admin;

use App\Models\Berita;
use App\Models\KategoriBerita;
use Illuminate\Database\Eloquent\Model;

class BeritaController extends CrudController
{
    protected string $model = Berita::class;
    protected string $judul = 'Data Berita';
    protected string $route = 'berita';

    protected function fields(): array
    {
        return [
            'id_kategori' => ['label' => 'Kategori', 'type' => 'select', 'options' => KategoriBerita::orderBy('nama_kategori')->pluck('nama_kategori', 'id_kategori')->all()],
            'judul' => ['label' => 'Judul', 'type' => 'text'],
            'isi' => ['label' => 'Isi Berita', 'type' => 'textarea'],
            'tanggal_terbit' => ['label' => 'Tanggal Terbit', 'type' => 'date'],
            'status' => ['label' => 'Status', 'type' => 'select', 'options' => ['terbit' => 'Terbit', 'draf' => 'Draf']],
            'gambar' => ['label' => 'Gambar (wajib)', 'type' => 'file'],
        ];
    }

    protected function rules(?Model $item): array
    {
        return [
            'id_kategori' => ['required', 'exists:kategori_berita,id_kategori'],
            'judul' => ['required', 'max:150'],
            'isi' => ['required'],
            'tanggal_terbit' => ['required', 'date'],
            'status' => ['required', 'in:draf,terbit'],
            'gambar' => [$item ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    protected function columns(): array
    {
        return [
            'Judul' => fn ($d) => $d->judul,
            'Kategori' => fn ($d) => $d->kategori->nama_kategori,
            'Tanggal' => fn ($d) => $d->tanggal_terbit->format('d-m-Y'),
            'Status' => fn ($d) => $d->status,
            'Dibaca' => fn ($d) => $d->jumlah_dibaca,
        ];
    }
}
