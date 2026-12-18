<?php

namespace App\Http\Controllers\Admin;

use App\Models\Kontak;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class KontakController extends CrudController
{
    protected string $model = Kontak::class;
    protected string $judul = 'Data Kontak';
    protected string $route = 'kontak';

    protected function fields(): array
    {
        return [
            'jenis' => ['label' => 'Jenis', 'type' => 'select', 'options' => ['alamat' => 'Alamat', 'telepon' => 'Telepon', 'email' => 'Email', 'media_sosial' => 'Media Sosial']],
            'label' => ['label' => 'Label', 'type' => 'text'],
            'nilai' => ['label' => 'Isi Kontak', 'type' => 'text'],
            'urutan' => ['label' => 'Urutan Tampil', 'type' => 'number'],
        ];
    }

    protected function rules(?Model $item): array
    {
        return [
            'jenis' => ['required', 'in:alamat,telepon,email,media_sosial'],
            'label' => ['required', 'max:50'],
            'nilai' => ['required', 'max:150', Rule::unique('kontak')->where('jenis', request('jenis'))->ignore($item)],
            'urutan' => ['required', 'integer', 'min:1', 'max:1000'],
        ];
    }

    protected function columns(): array
    {
        return [
            'Label' => fn ($d) => $d->label,
            'Jenis' => fn ($d) => $d->jenis,
            'Isi' => fn ($d) => $d->nilai,
        ];
    }
}
