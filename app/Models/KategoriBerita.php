<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriBerita extends Model
{
    protected $table = 'kategori_berita';
    protected $primaryKey = 'id_kategori';
    public $timestamps = false;
    protected $fillable = ['nama_kategori'];

    public function berita()
    {
        return $this->hasMany(Berita::class, 'id_kategori', $this->primaryKey);
    }
}
