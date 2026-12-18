<?php

namespace App\Http\Controllers\Admin;

use App\Models\Guru;
use App\Models\Kelas;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class KelasController extends CrudController
{
    protected string $model = Kelas::class;
    protected string $judul = 'Data Kelas';
    protected string $route = 'kelas';
    protected bool $catatAdmin = false;

    protected function fields(): array
    {
        return [
            'nama_kelas' => ['label' => 'Nama Kelas', 'type' => 'text'],
            'kelompok' => ['label' => 'Kelompok', 'type' => 'select', 'options' => ['A' => 'A', 'B' => 'B']],
            'kapasitas' => ['label' => 'Kapasitas', 'type' => 'number'],
            'id_wali_kelas' => ['label' => 'Wali Kelas', 'type' => 'select', 'options' => ['' => '(belum ada)'] + Guru::orderBy('nama_guru')->pluck('nama_guru', 'id_guru')->all()],
        ];
    }

    protected function rules(?Model $item): array
    {
        return [
            'nama_kelas' => ['required', 'max:50', Rule::unique('kelas', 'nama_kelas')->ignore($item)],
            'kelompok' => ['required', 'in:A,B'],
            'kapasitas' => ['required', 'integer', 'between:5,30'],
            'id_wali_kelas' => ['nullable', 'exists:guru,id_guru'],
        ];
    }

    protected function columns(): array
    {
        return [
            'Kelas' => fn ($d) => $d->nama_kelas,
            'Kelompok' => fn ($d) => $d->kelompok,
            'Kapasitas' => fn ($d) => $d->kapasitas,
            'Wali Kelas' => fn ($d) => $d->wali?->nama_guru ?? '(belum ada)',
        ];
    }
}
