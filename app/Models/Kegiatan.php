<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kegiatan extends Model
{
    protected $table = 'kegiatan';
    protected $primaryKey = 'id_kegiatan';
    public $timestamps = false;
    protected $fillable = ['id_admin', 'nama_kegiatan', 'deskripsi', 'tanggal_kegiatan', 'lokasi'];
    protected $casts = ['tanggal_kegiatan' => 'date'];

    public function foto()
    {
        return $this->hasMany(Galeri::class, 'id_kegiatan', $this->primaryKey);
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'id_admin', 'id_admin');
    }
}
