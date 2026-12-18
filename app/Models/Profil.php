<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profil extends Model
{
    protected $table = 'profil';
    protected $primaryKey = 'id_profil';
    public $timestamps = false;
    protected $fillable = ['id_admin', 'jenis', 'judul', 'isi', 'gambar'];

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'id_admin', 'id_admin');
    }
}
