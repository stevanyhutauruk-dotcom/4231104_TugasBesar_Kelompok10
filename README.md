# Website TK Santa Maria Tarutung

Laravel 12 + MySQL + Bootstrap 5. Dua template: Guest (`layouts/guest`) dan Admin (`layouts/admin`).

## Cara cepat (Windows + XAMPP)
1. Ekstrak zip.
2. Buka XAMPP, nyalakan **MySQL**.
3. Klik dua kali `jalankan.bat`. Browser terbuka di http://127.0.0.1:8000 .

Folder `vendor` sudah disertakan, jadi tidak perlu `composer install`.

## Cara manual
Butuh PHP 8.2+, Composer, dan MySQL (XAMPP atau Laragon).

1. Buat database kosong bernama `tk_santamaria` di phpMyAdmin.
2. Di folder proyek:

```
composer install
copy .env.example .env      (Linux/Mac: cp .env.example .env)
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

3. Buka http://127.0.0.1:8000 . Login admin: `admin` / `admin123` (ganti untuk pemakaian nyata).

Jika database sudah diisi lewat skrip SQL, lewati `migrate --seed`, atau jalankan `php artisan db:wipe` lalu `php artisan migrate --seed` (menghapus isi lama).

## PBD
`pbd/TK_Santa_Maria_Tarutung.sql` berisi DDL, data dummy, dan 20 query. Perhatian: skrip menghapus database `tk_santamaria` lama.

```
mysql -u root -p < pbd/TK_Santa_Maria_Tarutung.sql
```

Laporan ada di `docs/Laporan_PBD_TK_Santa_Maria.docx`.

## Keterlacakan proses dan fungsi
| Proses | Fungsi di kode |
|---|---|
| Login / Logout | `AuthController` |
| Data Sekolah (identitas, akreditasi, jumlah siswa) | `Admin/SekolahController`, halaman `/data-sekolah` |
| Kelola Profil | `Admin/ProfilController` |
| Kelola Berita (gambar wajib) | `Admin/BeritaController`, `Admin/KategoriController` |
| Kelola Pengumuman (file wajib) | `Admin/PengumumanController` |
| Kelola Galeri | `Admin/KegiatanController`, `Admin/GaleriController` |
| Kelola Kontak | `Admin/KontakController` |
| Kelola Guru dan Kelas (bonus) | `Admin/GuruController`, `Admin/KelasController` |
| Tambah, lihat, ubah, hapus | `Admin/CrudController` |
| View Informasi (Guest) | `GuestController` |

Data Produk tidak dibuat karena khusus untuk UMKM.

## Sebelum dikumpulkan
- Cocokkan data sekolah (sumber: skulmu.com) dengan pihak sekolah. Ganti nama guru, kelas, berita, email, dan foto contoh dengan data asli.
- Unggah ke GitHub: `git init`, `git add .`, `git commit`, lalu `git push` ke repository kelompok.
