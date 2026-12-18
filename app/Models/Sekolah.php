<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sekolah extends Model
{
    protected $table = 'sekolah';
    protected $primaryKey = 'id_sekolah';
    public $timestamps = false;
    protected $fillable = ['id_admin', 'npsn', 'nama_sekolah', 'status', 'alamat', 'sk_pendirian', 'tanggal_pendirian', 'sk_operasional', 'tanggal_operasional', 'akreditasi', 'sk_akreditasi', 'tanggal_akreditasi', 'kepala_sekolah', 'telepon', 'siswa_laki', 'siswa_perempuan', 'jumlah_rombel', 'jumlah_guru', 'luas_tanah_m2', 'jumlah_perpustakaan', 'daya_listrik_watt', 'sumber_data'];
    protected $casts = ['tanggal_pendirian' => 'date', 'tanggal_operasional' => 'date', 'tanggal_akreditasi' => 'date'];
}
