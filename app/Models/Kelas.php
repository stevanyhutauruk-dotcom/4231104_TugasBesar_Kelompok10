<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    protected $table = 'kelas';
    protected $primaryKey = 'id_kelas';
    public $timestamps = false;
    protected $fillable = ['nama_kelas', 'kelompok', 'kapasitas', 'id_wali_kelas'];

    public function wali()
    {
        return $this->belongsTo(Guru::class, 'id_wali_kelas', 'id_guru');
    }
}
