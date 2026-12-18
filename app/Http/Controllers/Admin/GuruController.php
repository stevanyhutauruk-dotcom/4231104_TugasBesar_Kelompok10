<?php

namespace App\Http\Controllers\Admin;

use App\Models\Guru;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class GuruController extends CrudController
{
    protected string $model = Guru::class;
    protected string $judul = 'Data Guru';
    protected string $route = 'guru';
    protected bool $catatAdmin = false;

    protected function fields(): array
    {
        return [
            'kode_guru' => ['label' => 'Kode Guru', 'type' => 'text'],
            'nama_guru' => ['label' => 'Nama Guru', 'type' => 'text'],
            'jabatan' => ['label' => 'Jabatan', 'type' => 'text'],
            'tanggal_masuk' => ['label' => 'Tanggal Masuk', 'type' => 'date'],
        ];
    }

    protected function rules(?Model $item): array
    {
        return [
            'kode_guru' => ['required', 'max:10', Rule::unique('guru', 'kode_guru')->ignore($item)],
            'nama_guru' => ['required', 'max:100'],
            'jabatan' => ['required', 'max:50'],
            'tanggal_masuk' => ['required', 'date'],
        ];
    }

    protected function columns(): array
    {
        return [
            'Kode' => fn ($d) => $d->kode_guru,
            'Nama' => fn ($d) => $d->nama_guru,
            'Jabatan' => fn ($d) => $d->jabatan,
        ];
    }
}
