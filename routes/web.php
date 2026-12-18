<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GuestController;
use Illuminate\Support\Facades\Route;

// ---------- Guest ----------
Route::controller(GuestController::class)->group(function () {
    Route::get('/', 'beranda')->name('beranda');
    Route::get('/data-sekolah', 'sekolah')->name('sekolah');
    Route::get('/profil', 'profil')->name('profil');
    Route::get('/berita', 'berita')->name('berita');
    Route::get('/berita/{id}', 'detailBerita')->whereNumber('id')->name('berita.detail');
    Route::get('/pengumuman', 'pengumuman')->name('pengumuman');
    Route::get('/galeri', 'galeri')->name('galeri');
    Route::get('/guru-kelas', 'guru')->name('guru');
    Route::get('/kontak', 'kontak')->name('kontak');
});

// ---------- Login / Logout ----------
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'form'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ---------- Admin (Kelola Data) ----------
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::view('/', 'admin.dashboard')->name('dashboard');

    $modul = [
        'sekolah' => Admin\SekolahController::class,
        'profil' => Admin\ProfilController::class,
        'kategori' => Admin\KategoriController::class,
        'berita' => Admin\BeritaController::class,
        'pengumuman' => Admin\PengumumanController::class,
        'kegiatan' => Admin\KegiatanController::class,
        'galeri' => Admin\GaleriController::class,
        'kontak' => Admin\KontakController::class,
        'guru' => Admin\GuruController::class,
        'kelas' => Admin\KelasController::class,
    ];
    foreach ($modul as $nama => $controller) {
        Route::resource($nama, $controller)->except('show')->parameters([$nama => 'id'])->whereNumber('id');
    }
});
