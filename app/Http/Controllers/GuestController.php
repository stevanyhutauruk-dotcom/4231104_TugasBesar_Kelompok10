<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Guru;
use App\Models\Kegiatan;
use App\Models\Kelas;
use App\Models\Kontak;
use App\Models\Pengumuman;
use App\Models\Profil;
use App\Models\Sekolah;

/** Fungsi View Informasi untuk Guest. */
class GuestController extends Controller
{
    public function beranda()
    {
        return view('guest.beranda', [
            'berita' => Berita::where('status', 'terbit')->latest('tanggal_terbit')->take(3)->get(),
            'pengumuman' => Pengumuman::whereDate('tanggal_mulai', '<=', today())
                ->whereDate('tanggal_selesai', '>=', today())->latest('tanggal_mulai')->take(5)->get(),
        ]);
    }

    public function sekolah()
    {
        return view('guest.sekolah', ['s' => Sekolah::first()]);
    }

    public function profil()
    {
        return view('guest.profil', ['profil' => Profil::orderBy('id_profil')->get()]);
    }

    public function berita()
    {
        return view('guest.berita', [
            'berita' => Berita::with('kategori')->where('status', 'terbit')->latest('tanggal_terbit')->paginate(6),
        ]);
    }

    public function detailBerita(int $id)
    {
        $berita = Berita::where('status', 'terbit')->findOrFail($id);
        $berita->increment('jumlah_dibaca');

        return view('guest.berita-detail', compact('berita'));
    }

    public function pengumuman()
    {
        return view('guest.pengumuman', ['pengumuman' => Pengumuman::latest('tanggal_mulai')->paginate(10)]);
    }

    public function galeri()
    {
        return view('guest.galeri', [
            'kegiatan' => Kegiatan::with('foto')->has('foto')->latest('tanggal_kegiatan')->get(),
        ]);
    }

    public function guru()
    {
        return view('guest.guru', [
            'guru' => Guru::orderBy('kode_guru')->get(),
            'kelas' => Kelas::with('wali')->orderBy('kelompok')->orderBy('nama_kelas')->get(),
        ]);
    }

    public function kontak()
    {
        return view('guest.kontak', ['kontak' => Kontak::orderBy('urutan')->get()]);
    }
}
