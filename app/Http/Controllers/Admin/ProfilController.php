<?php

namespace App\Http\Controllers\Admin;

use App\Models\Profil;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class ProfilController extends CrudController
{
    protected string $model = Profil::class;
    protected string $judul = 'Data Profil';
    protected string $route = 'profil';

    protected function fields(): array
    {
        return [
            'jenis' => ['label' => 'Jenis', 'type' => 'select', 'options' => ['profil' => 'Profil', 'sejarah' => 'Sejarah', 'visi_misi' => 'Visi & Misi', 'struktur' => 'Struktur Organisasi', 'tugas' => 'Tugas & Tanggung Jawab', 'lainnya' => 'Lainnya']],
            'judul' => ['label' => 'Judul', 'type' => 'text'],
            'isi' => ['label' => 'Isi', 'type' => 'textarea'],
            'gambar' => ['label' => 'Gambar (opsional)', 'type' => 'file'],
        ];
    }

    protected function rules(?Model $item): array
    {
        return [
            'jenis' => ['required', 'in:profil,sejarah,visi_misi,struktur,tugas,lainnya'],
            'judul' => ['required', 'max:150', Rule::unique('profil', 'judul')->ignore($item)],
            'isi' => ['required'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    protected function columns(): array
    {
        return [
            'Judul' => fn ($d) => $d->judul,
            'Jenis' => fn ($d) => $d->jenis,
        ];
    }
}
