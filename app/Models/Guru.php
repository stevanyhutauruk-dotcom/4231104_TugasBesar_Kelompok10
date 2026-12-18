<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    protected $table = 'guru';
    protected $primaryKey = 'id_guru';
    public $timestamps = false;
    protected $fillable = ['kode_guru', 'nama_guru', 'jabatan', 'tanggal_masuk'];
    protected $casts = ['tanggal_masuk' => 'date'];
}
