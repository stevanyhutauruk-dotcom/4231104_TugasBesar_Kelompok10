<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// Struktur basis data TK Santa Maria Tarutung (sama dengan skrip SQL PBD).
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admin', function (Blueprint $t) {
            $t->increments('id_admin');
            $t->string('nama',100);
            $t->string('username',50)->unique('uq_admin_username');
            $t->string('password');
            $t->timestamp('dibuat_pada')->useCurrent();
        });

        Schema::create('sekolah', function (Blueprint $t) {
            $t->increments('id_sekolah');
            $t->unsignedInteger('id_admin');
            $t->foreign('id_admin','fk_sekolah_admin')->references('id_admin')->on('admin')->restrictOnDelete()->cascadeOnUpdate();
            $t->char('npsn',8)->unique('uq_sekolah_npsn');
            $t->string('nama_sekolah',100);
            $t->string('status',10)->default('Swasta');
            $t->string('alamat');
            $t->string('sk_pendirian',60)->nullable();
            $t->date('tanggal_pendirian')->nullable();
            $t->string('sk_operasional',60)->nullable();
            $t->date('tanggal_operasional')->nullable();
            $t->string('akreditasi',5)->default('Belum');
            $t->string('sk_akreditasi',80)->nullable();
            $t->date('tanggal_akreditasi')->nullable();
            $t->string('kepala_sekolah',100);
            $t->string('telepon',20)->nullable();
            foreach (['siswa_laki','siswa_perempuan','jumlah_rombel','jumlah_guru','luas_tanah_m2','jumlah_perpustakaan','daya_listrik_watt'] as $kolom) {
                $t->integer($kolom)->default(0);
            }
            $t->string('sumber_data');
        });
        DB::statement("ALTER TABLE sekolah ADD CONSTRAINT chk_sekolah_status CHECK (status IN ('Negeri','Swasta'))");
        DB::statement("ALTER TABLE sekolah ADD CONSTRAINT chk_sekolah_akreditasi CHECK (akreditasi IN ('A','B','C','Belum'))");
        DB::statement("ALTER TABLE sekolah ADD CONSTRAINT chk_sekolah_jumlah CHECK (siswa_laki >= 0 AND siswa_perempuan >= 0 AND jumlah_rombel >= 0 AND jumlah_guru >= 0)");

        Schema::create('profil', function (Blueprint $t) {
            $t->increments('id_profil');
            $t->unsignedInteger('id_admin');
            $t->foreign('id_admin','fk_profil_admin')->references('id_admin')->on('admin')->restrictOnDelete()->cascadeOnUpdate();
            $t->string('jenis',20)->default('profil');
            $t->string('judul',150)->unique('uq_profil_judul');
            $t->text('isi');
            $t->string('gambar')->nullable();
        });
        DB::statement("ALTER TABLE profil ADD CONSTRAINT chk_profil_jenis CHECK (jenis IN ('profil','sejarah','visi_misi','struktur','tugas','lainnya'))");

        Schema::create('kategori_berita', function (Blueprint $t) {
            $t->increments('id_kategori');
            $t->string('nama_kategori',50)->unique('uq_kategori_nama');
        });

        Schema::create('berita', function (Blueprint $t) {
            $t->increments('id_berita');
            $t->unsignedInteger('id_kategori');
            $t->unsignedInteger('id_admin');
            $t->foreign('id_admin','fk_berita_admin')->references('id_admin')->on('admin')->restrictOnDelete()->cascadeOnUpdate();
            $t->foreign('id_kategori','fk_berita_kategori')->references('id_kategori')->on('kategori_berita')->restrictOnDelete()->cascadeOnUpdate();
            $t->string('judul',150);
            $t->text('isi');
            $t->string('gambar');
            $t->date('tanggal_terbit');
            $t->string('status',10)->default('terbit');
            $t->integer('jumlah_dibaca')->default(0);
        });
        DB::statement("ALTER TABLE berita ADD CONSTRAINT chk_berita_status CHECK (status IN ('draf','terbit'))");
        DB::statement("ALTER TABLE berita ADD CONSTRAINT chk_berita_dibaca CHECK (jumlah_dibaca >= 0)");

        Schema::create('pengumuman', function (Blueprint $t) {
            $t->increments('id_pengumuman');
            $t->unsignedInteger('id_admin');
            $t->foreign('id_admin','fk_pengumuman_admin')->references('id_admin')->on('admin')->restrictOnDelete()->cascadeOnUpdate();
            $t->string('judul',150);
            $t->text('isi');
            $t->string('file_lampiran');
            $t->integer('ukuran_file_kb');
            $t->date('tanggal_mulai');
            $t->date('tanggal_selesai');
        });
        DB::statement("ALTER TABLE pengumuman ADD CONSTRAINT chk_pengumuman_ukuran CHECK (ukuran_file_kb > 0)");
        DB::statement("ALTER TABLE pengumuman ADD CONSTRAINT chk_pengumuman_tanggal CHECK (tanggal_selesai >= tanggal_mulai)");

        Schema::create('kegiatan', function (Blueprint $t) {
            $t->increments('id_kegiatan');
            $t->unsignedInteger('id_admin');
            $t->foreign('id_admin','fk_kegiatan_admin')->references('id_admin')->on('admin')->restrictOnDelete()->cascadeOnUpdate();
            $t->string('nama_kegiatan',150);
            $t->text('deskripsi')->nullable();
            $t->date('tanggal_kegiatan');
            $t->string('lokasi',100)->default('TK Santa Maria Tarutung');
            $t->unique(['nama_kegiatan','tanggal_kegiatan'],'uq_kegiatan');
        });

        Schema::create('galeri', function (Blueprint $t) {
            $t->increments('id_galeri');
            $t->unsignedInteger('id_kegiatan');
            $t->foreign('id_kegiatan','fk_galeri_kegiatan')->references('id_kegiatan')->on('kegiatan')->cascadeOnDelete()->cascadeOnUpdate();
            $t->string('gambar');
            $t->string('keterangan',200)->default('-');
        });

        Schema::create('kontak', function (Blueprint $t) {
            $t->increments('id_kontak');
            $t->unsignedInteger('id_admin');
            $t->foreign('id_admin','fk_kontak_admin')->references('id_admin')->on('admin')->restrictOnDelete()->cascadeOnUpdate();
            $t->string('jenis',20);
            $t->string('label',50);
            $t->string('nilai',150);
            $t->integer('urutan')->default(1);
            $t->unique(['jenis','nilai'],'uq_kontak');
        });
        DB::statement("ALTER TABLE kontak ADD CONSTRAINT chk_kontak_jenis CHECK (jenis IN ('alamat','telepon','email','media_sosial'))");
        DB::statement("ALTER TABLE kontak ADD CONSTRAINT chk_kontak_urutan CHECK (urutan > 0)");

        Schema::create('guru', function (Blueprint $t) {
            $t->increments('id_guru');
            $t->string('kode_guru',10)->unique('uq_guru_kode');
            $t->string('nama_guru',100);
            $t->string('jabatan',50)->default('Guru Kelas');
            $t->date('tanggal_masuk');
        });

        Schema::create('kelas', function (Blueprint $t) {
            $t->increments('id_kelas');
            $t->string('nama_kelas',50)->unique('uq_kelas_nama');
            $t->char('kelompok',1);
            $t->integer('kapasitas')->default(20);
            $t->unsignedInteger('id_wali_kelas')->nullable();
            $t->foreign('id_wali_kelas','fk_kelas_guru')->references('id_guru')->on('guru')->nullOnDelete()->cascadeOnUpdate();
        });
        DB::statement("ALTER TABLE kelas ADD CONSTRAINT chk_kelas_kelompok CHECK (kelompok IN ('A','B'))");
        DB::statement("ALTER TABLE kelas ADD CONSTRAINT chk_kelas_kapasitas CHECK (kapasitas BETWEEN 5 AND 30)");
    }

    public function down(): void
    {
        foreach (['kelas', 'guru', 'kontak', 'galeri', 'kegiatan', 'pengumuman', 'berita', 'kategori_berita', 'profil', 'sekolah', 'admin'] as $tabel) {
            Schema::dropIfExists($tabel);
        }
    }
};
