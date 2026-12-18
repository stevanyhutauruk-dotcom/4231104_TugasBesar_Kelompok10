<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Berita extends Model
{
    protected $table = 'berita';
    protected $primaryKey = 'id_berita';
    public $timestamps = false;
    protected $fillable = ['id_kategori', 'id_admin', 'judul', 'isi', 'gambar', 'tanggal_terbit', 'status'];
    protected $casts = ['tanggal_terbit' => 'date'];

    public function kategori()
    {
        return $this->belongsTo(KategoriBerita::class, 'id_kategori', 'id_kategori');
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'id_admin', 'id_admin');
    }
}
