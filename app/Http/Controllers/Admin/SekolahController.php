<?php

namespace App\Http\Controllers\Admin;

use App\Models\Sekolah;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class SekolahController extends CrudController
{
    protected string $model = Sekolah::class;
    protected string $judul = 'Data Sekolah';
    protected string $route = 'sekolah';

    protected function fields(): array
    {
        return [
            'npsn' => ['label' => 'NPSN', 'type' => 'text'],
            'nama_sekolah' => ['label' => 'Nama Sekolah', 'type' => 'text'],
            'status' => ['label' => 'Status', 'type' => 'select', 'options' => ['Swasta' => 'Swasta', 'Negeri' => 'Negeri']],
            'alamat' => ['label' => 'Alamat', 'type' => 'text'],
            'sk_pendirian' => ['label' => 'SK Pendirian', 'type' => 'text'],
            'tanggal_pendirian' => ['label' => 'Tanggal Pendirian', 'type' => 'date'],
            'sk_operasional' => ['label' => 'SK Operasional', 'type' => 'text'],
            'tanggal_operasional' => ['label' => 'Tanggal Operasional', 'type' => 'date'],
            'akreditasi' => ['label' => 'Akreditasi', 'type' => 'select', 'options' => ['A' => 'A', 'B' => 'B', 'C' => 'C', 'Belum' => 'Belum']],
            'sk_akreditasi' => ['label' => 'SK Akreditasi', 'type' => 'text'],
            'tanggal_akreditasi' => ['label' => 'Tanggal Akreditasi', 'type' => 'date'],
            'kepala_sekolah' => ['label' => 'Kepala Sekolah', 'type' => 'text'],
            'telepon' => ['label' => 'Telepon', 'type' => 'text'],
            'siswa_laki' => ['label' => 'Siswa Laki-laki', 'type' => 'number'],
            'siswa_perempuan' => ['label' => 'Siswa Perempuan', 'type' => 'number'],
            'jumlah_rombel' => ['label' => 'Jumlah Rombel', 'type' => 'number'],
            'jumlah_guru' => ['label' => 'Jumlah Guru', 'type' => 'number'],
            'luas_tanah_m2' => ['label' => 'Luas Tanah (m2)', 'type' => 'number'],
            'jumlah_perpustakaan' => ['label' => 'Jumlah Perpustakaan', 'type' => 'number'],
            'daya_listrik_watt' => ['label' => 'Daya Listrik (watt)', 'type' => 'number'],
            'sumber_data' => ['label' => 'Sumber Data', 'type' => 'text'],
        ];
    }

    protected function rules(?Model $item): array
    {
        return [
            'npsn' => ['required', 'digits:8', Rule::unique('sekolah', 'npsn')->ignore($item)],
            'nama_sekolah' => ['required', 'max:100'],
            'status' => ['required', 'in:Negeri,Swasta'],
            'alamat' => ['required', 'max:255'],
            'sk_pendirian' => ['nullable', 'max:60'],
            'tanggal_pendirian' => ['nullable', 'date'],
            'sk_operasional' => ['nullable', 'max:60'],
            'tanggal_operasional' => ['nullable', 'date'],
            'akreditasi' => ['required', 'in:A,B,C,Belum'],
            'sk_akreditasi' => ['nullable', 'max:80'],
            'tanggal_akreditasi' => ['nullable', 'date'],
            'kepala_sekolah' => ['required', 'max:100'],
            'telepon' => ['nullable', 'max:20'],
            'siswa_laki' => ['required', 'integer', 'min:0', 'max:1000000'],
            'siswa_perempuan' => ['required', 'integer', 'min:0', 'max:1000000'],
            'jumlah_rombel' => ['required', 'integer', 'min:0', 'max:1000000'],
            'jumlah_guru' => ['required', 'integer', 'min:0', 'max:1000000'],
            'luas_tanah_m2' => ['required', 'integer', 'min:0', 'max:1000000'],
            'jumlah_perpustakaan' => ['required', 'integer', 'min:0', 'max:1000000'],
            'daya_listrik_watt' => ['required', 'integer', 'min:0', 'max:1000000'],
            'sumber_data' => ['required', 'max:255'],
        ];
    }

    protected function columns(): array
    {
        return [
            'NPSN' => fn ($d) => $d->npsn,
            'Nama' => fn ($d) => $d->nama_sekolah,
            'Akreditasi' => fn ($d) => $d->akreditasi,
            'Kepala Sekolah' => fn ($d) => $d->kepala_sekolah,
        ];
    }
}
