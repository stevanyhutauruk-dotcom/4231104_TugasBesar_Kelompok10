<?php

namespace App\Http\Controllers\Admin;

use App\Models\Pengumuman;
use Illuminate\Database\Eloquent\Model;

class PengumumanController extends CrudController
{
    protected string $model = Pengumuman::class;
    protected string $judul = 'Data Pengumuman';
    protected string $route = 'pengumuman';

    protected function fields(): array
    {
        return [
            'judul' => ['label' => 'Judul', 'type' => 'text'],
            'isi' => ['label' => 'Isi Pengumuman', 'type' => 'textarea'],
            'tanggal_mulai' => ['label' => 'Tanggal Mulai', 'type' => 'date'],
            'tanggal_selesai' => ['label' => 'Tanggal Selesai', 'type' => 'date'],
            'file_lampiran' => ['label' => 'File Lampiran (wajib: PDF, Word, atau Excel)', 'type' => 'file'],
        ];
    }

    protected function rules(?Model $item): array
    {
        return [
            'judul' => ['required', 'max:150'],
            'isi' => ['required'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'file_lampiran' => [$item ? 'nullable' : 'required', 'file', 'mimes:pdf,doc,docx,xls,xlsx', 'max:2048'],
        ];
    }

    protected function columns(): array
    {
        return [
            'Judul' => fn ($d) => $d->judul,
            'Berlaku' => fn ($d) => $d->tanggal_mulai->format('d-m-Y').' s.d. '.$d->tanggal_selesai->format('d-m-Y'),
            'Ukuran' => fn ($d) => $d->ukuran_file_kb.' KB',
        ];
    }

    protected function infoFile($file): array
    {
        return ['ukuran_file_kb' => max(1, (int) ceil($file->getSize() / 1024))];
    }
}
