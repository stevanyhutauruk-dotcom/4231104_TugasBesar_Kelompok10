-- =====================================================================
--  PROYEK PENGENALAN BASIS DATA
--  SISTEM INFORMASI TK SANTA MARIA TARUTUNG
--  DBMS : MySQL 8 / MariaDB 10.4+
-- =====================================================================
-- BAGIAN 1: DATA DEFINITION LANGUAGE (DDL)
-- PERHATIAN: baris DROP di bawah menghapus database tk_santamaria yang lama.
DROP DATABASE IF EXISTS tk_santamaria;
CREATE DATABASE tk_santamaria CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tk_santamaria;

CREATE TABLE admin (
    id_admin    INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama        VARCHAR(100) NOT NULL,
    username    VARCHAR(50)  NOT NULL,
    password    VARCHAR(255) NOT NULL,
    dibuat_pada TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT uq_admin_username UNIQUE (username)
);

CREATE TABLE sekolah (
    id_sekolah         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_admin           INT UNSIGNED NOT NULL,
    npsn               CHAR(8)      NOT NULL,
    nama_sekolah       VARCHAR(100) NOT NULL,
    status             VARCHAR(10)  NOT NULL DEFAULT 'Swasta',
    alamat             VARCHAR(255) NOT NULL,
    sk_pendirian       VARCHAR(60)  NULL,
    tanggal_pendirian  DATE         NULL,
    sk_operasional     VARCHAR(60)  NULL,
    tanggal_operasional DATE        NULL,
    akreditasi         VARCHAR(5)   NOT NULL DEFAULT 'Belum',
    sk_akreditasi      VARCHAR(80)  NULL,
    tanggal_akreditasi DATE         NULL,
    kepala_sekolah     VARCHAR(100) NOT NULL,
    telepon            VARCHAR(20)  NULL,
    siswa_laki         INT          NOT NULL DEFAULT 0,
    siswa_perempuan    INT          NOT NULL DEFAULT 0,
    jumlah_rombel      INT          NOT NULL DEFAULT 0,
    jumlah_guru        INT          NOT NULL DEFAULT 0,
    luas_tanah_m2      INT          NOT NULL DEFAULT 0,
    jumlah_perpustakaan INT         NOT NULL DEFAULT 0,
    daya_listrik_watt  INT          NOT NULL DEFAULT 0,
    sumber_data        VARCHAR(255) NOT NULL,
    CONSTRAINT uq_sekolah_npsn UNIQUE (npsn),
    CONSTRAINT chk_sekolah_status CHECK (status IN ('Negeri','Swasta')),
    CONSTRAINT chk_sekolah_akreditasi CHECK (akreditasi IN ('A','B','C','Belum')),
    CONSTRAINT chk_sekolah_jumlah CHECK (siswa_laki >= 0 AND siswa_perempuan >= 0 AND jumlah_rombel >= 0 AND jumlah_guru >= 0),
    CONSTRAINT fk_sekolah_admin FOREIGN KEY (id_admin) REFERENCES admin(id_admin)
        ON DELETE RESTRICT ON UPDATE CASCADE
);

CREATE TABLE profil (
    id_profil INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_admin  INT UNSIGNED NOT NULL,
    jenis     VARCHAR(20)  NOT NULL DEFAULT 'profil',
    judul     VARCHAR(150) NOT NULL,
    isi       TEXT         NOT NULL,
    gambar    VARCHAR(255) NULL,
    CONSTRAINT uq_profil_judul UNIQUE (judul),
    CONSTRAINT chk_profil_jenis CHECK (jenis IN ('profil','sejarah','visi_misi','struktur','tugas','lainnya')),
    CONSTRAINT fk_profil_admin FOREIGN KEY (id_admin) REFERENCES admin(id_admin)
        ON DELETE RESTRICT ON UPDATE CASCADE
);

CREATE TABLE kategori_berita (
    id_kategori   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(50) NOT NULL,
    CONSTRAINT uq_kategori_nama UNIQUE (nama_kategori)
);

CREATE TABLE berita (
    id_berita      INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_kategori    INT UNSIGNED NOT NULL,
    id_admin       INT UNSIGNED NOT NULL,
    judul          VARCHAR(150) NOT NULL,
    isi            TEXT         NOT NULL,
    gambar         VARCHAR(255) NOT NULL,
    tanggal_terbit DATE         NOT NULL,
    status         VARCHAR(10)  NOT NULL DEFAULT 'terbit',
    jumlah_dibaca  INT          NOT NULL DEFAULT 0,
    CONSTRAINT chk_berita_status CHECK (status IN ('draf','terbit')),
    CONSTRAINT chk_berita_dibaca CHECK (jumlah_dibaca >= 0),
    CONSTRAINT fk_berita_kategori FOREIGN KEY (id_kategori) REFERENCES kategori_berita(id_kategori)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_berita_admin FOREIGN KEY (id_admin) REFERENCES admin(id_admin)
        ON DELETE RESTRICT ON UPDATE CASCADE
);

CREATE TABLE pengumuman (
    id_pengumuman   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_admin        INT UNSIGNED NOT NULL,
    judul           VARCHAR(150) NOT NULL,
    isi             TEXT         NOT NULL,
    file_lampiran   VARCHAR(255) NOT NULL,
    ukuran_file_kb  INT          NOT NULL,
    tanggal_mulai   DATE         NOT NULL,
    tanggal_selesai DATE         NOT NULL,
    CONSTRAINT chk_pengumuman_ukuran CHECK (ukuran_file_kb > 0),
    CONSTRAINT chk_pengumuman_tanggal CHECK (tanggal_selesai >= tanggal_mulai),
    CONSTRAINT fk_pengumuman_admin FOREIGN KEY (id_admin) REFERENCES admin(id_admin)
        ON DELETE RESTRICT ON UPDATE CASCADE
);

CREATE TABLE kegiatan (
    id_kegiatan      INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_admin         INT UNSIGNED NOT NULL,
    nama_kegiatan    VARCHAR(150) NOT NULL,
    deskripsi        TEXT         NULL,
    tanggal_kegiatan DATE         NOT NULL,
    lokasi           VARCHAR(100) NOT NULL DEFAULT 'TK Santa Maria Tarutung',
    CONSTRAINT uq_kegiatan UNIQUE (nama_kegiatan, tanggal_kegiatan),
    CONSTRAINT fk_kegiatan_admin FOREIGN KEY (id_admin) REFERENCES admin(id_admin)
        ON DELETE RESTRICT ON UPDATE CASCADE
);

CREATE TABLE galeri (
    id_galeri   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_kegiatan INT UNSIGNED NOT NULL,
    gambar      VARCHAR(255) NOT NULL,
    keterangan  VARCHAR(200) NOT NULL DEFAULT '-',
    CONSTRAINT fk_galeri_kegiatan FOREIGN KEY (id_kegiatan) REFERENCES kegiatan(id_kegiatan)
        ON DELETE CASCADE ON UPDATE CASCADE
);

CREATE TABLE kontak (
    id_kontak INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_admin  INT UNSIGNED NOT NULL,
    jenis     VARCHAR(20)  NOT NULL,
    label     VARCHAR(50)  NOT NULL,
    nilai     VARCHAR(150) NOT NULL,
    urutan    INT          NOT NULL DEFAULT 1,
    CONSTRAINT uq_kontak UNIQUE (jenis, nilai),
    CONSTRAINT chk_kontak_jenis CHECK (jenis IN ('alamat','telepon','email','media_sosial')),
    CONSTRAINT chk_kontak_urutan CHECK (urutan > 0),
    CONSTRAINT fk_kontak_admin FOREIGN KEY (id_admin) REFERENCES admin(id_admin)
        ON DELETE RESTRICT ON UPDATE CASCADE
);

CREATE TABLE guru (
    id_guru       INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kode_guru     VARCHAR(10)  NOT NULL,
    nama_guru     VARCHAR(100) NOT NULL,
    jabatan       VARCHAR(50)  NOT NULL DEFAULT 'Guru Kelas',
    tanggal_masuk DATE         NOT NULL,
    CONSTRAINT uq_guru_kode UNIQUE (kode_guru)
);

CREATE TABLE kelas (
    id_kelas      INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_kelas    VARCHAR(50) NOT NULL,
    kelompok      CHAR(1)     NOT NULL,
    kapasitas     INT         NOT NULL DEFAULT 20,
    id_wali_kelas INT UNSIGNED NULL,
    CONSTRAINT uq_kelas_nama UNIQUE (nama_kelas),
    CONSTRAINT chk_kelas_kelompok CHECK (kelompok IN ('A','B')),
    CONSTRAINT chk_kelas_kapasitas CHECK (kapasitas BETWEEN 5 AND 30),
    CONSTRAINT fk_kelas_guru FOREIGN KEY (id_wali_kelas) REFERENCES guru(id_guru)
        ON DELETE SET NULL ON UPDATE CASCADE
);
-- BAGIAN 2: DATA DUMMY (DML - INSERT). Selain tabel sekolah, alamat, dan telepon kantor, datanya contoh (fiktif).
INSERT INTO admin (id_admin, nama, username, password) VALUES
(1,'Administrator TK','admin','$2y$10$COESNJxG0FWdbVPSsDnUEubCTKYd0CeXBUO.yTzpgLI4DBQIygZO2'),
(2,'Operator Sekolah','operator','$2y$10$COESNJxG0FWdbVPSsDnUEubCTKYd0CeXBUO.yTzpgLI4DBQIygZO2');
-- Data identitas sekolah dari sumber publik pihak ketiga (bukan dummy), mohon dicocokkan dengan pihak sekolah.
INSERT INTO sekolah (id_admin,npsn,nama_sekolah,status,alamat,sk_pendirian,tanggal_pendirian,sk_operasional,tanggal_operasional,akreditasi,sk_akreditasi,tanggal_akreditasi,kepala_sekolah,telepon,siswa_laki,siswa_perempuan,jumlah_rombel,jumlah_guru,luas_tanah_m2,jumlah_perpustakaan,daya_listrik_watt,sumber_data) VALUES
(1,'69815877','TK Santa Maria','Swasta','Jl. D.I. Panjaitan, Kel. Partali Toruan, Kec. Tarutung, Kab. Tapanuli Utara, Sumatera Utara','25/YBK.SBG/1974','1974-06-01','002/PF/DPMPTSP/2024','2024-12-03','B','146/BAN PAUD DAN PNF/AKR/2019','2019-09-20','Hesti Romauli Hutapea','082272168525',39,46,3,4,600,1,900,'https://skulmu.com/sumatera-utara/kab-tapanuli-utara/kec-tarutung/tk-santa-maria (diakses 17-12-2026)');

INSERT INTO profil (id_profil,id_admin,jenis,judul,isi,gambar) VALUES
(1,1,'profil','Profil TK Santa Maria Tarutung','TK Santa Maria Tarutung adalah taman kanak-kanak swasta (NPSN 69815877) di Jl. D.I. Panjaitan, Tarutung, yang mendampingi anak belajar melalui bermain.','uploads/seed/gedung.jpg'),
(2,1,'sejarah','Sejarah Singkat','TK Santa Maria berdiri berdasarkan SK Pendirian 25/YBK.SBG/1974 tanggal 1 Juni 1974.',NULL),
(3,1,'visi_misi','Visi dan Misi','Visi: Mewujudkan anak yang beriman, mandiri, ceria, dan berkarakter.\nMisi: (1) Menanamkan nilai iman dan kasih. (2) Melatih kemandirian. (3) Menyediakan pembelajaran yang menyenangkan.',NULL),
(4,2,'struktur','Struktur Organisasi','Yayasan - Kepala Sekolah - Guru Kelas - Tata Usaha.',NULL),
(5,2,'tugas','Tugas dan Tanggung Jawab','Kepala sekolah memimpin penyelenggaraan sekolah; guru membimbing anak; tata usaha mengelola administrasi.',NULL);

INSERT INTO kategori_berita (id_kategori,nama_kategori) VALUES
(1,'Kegiatan Belajar'),(2,'Keagamaan'),(3,'Prestasi'),(4,'Kesehatan'),(5,'Parenting');

INSERT INTO berita (id_berita,id_kategori,id_admin,judul,isi,gambar,tanggal_terbit,status,jumlah_dibaca) VALUES
(1,1,1,'Hari Pertama Sekolah yang Ceria','Anak-anak mengikuti masa pengenalan lingkungan sekolah dengan gembira.','uploads/seed/foto1.png','2026-07-13','terbit',210),
(2,4,2,'Pemeriksaan Gigi Bersama','Anak-anak belajar menyikat gigi yang benar bersama petugas kesehatan.','uploads/seed/foto2.png','2026-08-05','terbit',95),
(3,3,1,'Juara Lomba Mewarnai','Perwakilan TK meraih juara pada lomba mewarnai tingkat kecamatan.','uploads/seed/foto3.png','2026-08-20','terbit',340),
(4,2,1,'Ibadah Bulan Kitab Suci','Kegiatan doa dan cerita Alkitab bergambar bersama anak-anak.','uploads/seed/foto4.png','2026-09-11','terbit',128),
(5,1,2,'Belajar Menanam Sayur','Anak-anak menanam bibit kangkung di halaman sekolah.','uploads/seed/foto2.png','2026-10-02','terbit',176),
(6,1,1,'Kunjungan ke Pemadam Kebakaran','Mengenal profesi petugas pemadam kebakaran.','uploads/seed/foto3.png','2026-10-23','terbit',254),
(7,3,2,'Penampilan Tari Daerah','Anak-anak menampilkan tari Batak pada acara sekolah.','uploads/seed/foto1.png','2026-11-12','terbit',301),
(8,2,1,'Persiapan Perayaan Natal','Latihan lagu dan drama Natal dimulai.','uploads/seed/foto4.png','2026-12-01','terbit',87),
(9,4,2,'Rencana Makan Sehat Bersama','Draf jadwal membawa bekal sehat untuk semester genap.','uploads/seed/foto2.png','2026-12-10','draf',0);

INSERT INTO pengumuman (id_pengumuman,id_admin,judul,isi,file_lampiran,ukuran_file_kb,tanggal_mulai,tanggal_selesai) VALUES
(1,1,'Penerimaan Peserta Didik Baru','Pendaftaran tahun ajaran 2027/2028 telah dibuka.','uploads/seed/pengumuman.pdf',420,'2026-12-01','2027-03-31'),
(2,2,'Libur Natal dan Tahun Baru','Jadwal libur akhir tahun.','uploads/seed/pengumuman.pdf',150,'2026-12-14','2027-01-04'),
(3,1,'Pembagian Rapor Semester Ganjil','Orang tua diharapkan hadir.','uploads/seed/pengumuman.pdf',210,'2026-12-12','2026-12-19'),
(4,2,'Seragam Olahraga','Informasi pemakaian seragam olahraga.','uploads/seed/pengumuman.pdf',95,'2026-07-20','2026-08-03'),
(5,1,'Rapat Orang Tua','Undangan rapat orang tua murid.','uploads/seed/pengumuman.pdf',130,'2026-09-01','2026-09-07');

INSERT INTO kegiatan (id_kegiatan,id_admin,nama_kegiatan,deskripsi,tanggal_kegiatan,lokasi) VALUES
(1,1,'Upacara Hari Kemerdekaan','Upacara dan lomba anak.','2026-08-17',DEFAULT),
(2,2,'Lomba Mewarnai','Lomba tingkat kecamatan.','2026-08-19','Aula Kecamatan'),
(3,1,'Menanam Sayur','Praktik mengenal tanaman.','2026-10-02',DEFAULT),
(4,1,'Kunjungan Pemadam Kebakaran','Karyawisata edukatif.','2026-10-23','Kantor Pemadam Kebakaran'),
(5,2,'Pentas Seni','Tari dan nyanyi.','2026-11-12',DEFAULT),
(6,1,'Perayaan Natal','Belum ada dokumentasi.','2026-12-18',DEFAULT);

INSERT INTO galeri (id_galeri,id_kegiatan,gambar,keterangan) VALUES
(1,1,'uploads/seed/foto1.png','Barisan upacara'),(2,1,'uploads/seed/foto2.png','Lomba anak'),
(3,1,'uploads/seed/foto3.png','Pembagian hadiah'),(4,2,'uploads/seed/foto4.png','Peserta mewarnai'),
(5,2,'uploads/seed/foto3.png','Penyerahan piala'),(6,3,'uploads/seed/foto2.png','Menyiapkan bibit'),
(7,4,'uploads/seed/foto1.png','Mengenal mobil pemadam'),(8,5,'uploads/seed/foto4.png','Tari Batak'),
(9,5,'uploads/seed/foto1.png','Paduan suara'),(10,5,'uploads/seed/foto2.png',DEFAULT),
(11,5,'uploads/seed/foto3.png','Foto bersama'),
(12,1,'uploads/seed/gedung.jpg','Gedung sekolah');

INSERT INTO kontak (id_kontak,id_admin,jenis,label,nilai,urutan) VALUES
(1,1,'alamat','Alamat Sekolah','Jl. D.I. Panjaitan, Kel. Partali Toruan, Kec. Tarutung, Kab. Tapanuli Utara, Sumatera Utara',1),
(2,1,'telepon','Kantor','0822-7216-8525',2),
(3,2,'telepon','WhatsApp PPDB (contoh)','0812-0000-0002',3),
(4,1,'email','Email Sekolah','info@tksantamaria.example',4),
(5,2,'media_sosial','Instagram','@tksantamaria.contoh',5),
(6,2,'media_sosial','Facebook','TK Santa Maria Tarutung (contoh)',6);

INSERT INTO guru (id_guru,kode_guru,nama_guru,jabatan,tanggal_masuk) VALUES
(1,'G001','Guru Contoh 1','Kepala Sekolah','2015-07-01'),
(2,'G002','Guru Contoh 2','Guru Kelas','2017-07-10'),
(3,'G003','Guru Contoh 3','Guru Kelas','2019-01-07'),
(4,'G004','Guru Contoh 4','Guru Kelas','2021-07-12'),
(5,'G005','Guru Contoh 5','Guru Kelas','2023-07-17'),
(6,'G006','Guru Contoh 6','Guru Pendamping','2025-01-06');

INSERT INTO kelas (id_kelas,nama_kelas,kelompok,kapasitas,id_wali_kelas) VALUES
(1,'Melati','A',18,2),(2,'Mawar','A',20,3),(3,'Anggrek','B',22,4),(4,'Kenanga','B',24,5),(5,'Teratai','B',15,NULL);

-- BAGIAN 3: 8 QUERY SATU TABEL

-- A1. Berita terbit apa saja yang paling banyak dibaca (5 teratas)?
SELECT judul, tanggal_terbit, jumlah_dibaca
FROM berita
WHERE status = 'terbit'
ORDER BY jumlah_dibaca DESC
LIMIT 5;

-- A2. Bagaimana jumlah berita dan total pembaca pada setiap bulan?
SELECT MONTH(tanggal_terbit) AS bulan, MONTHNAME(tanggal_terbit) AS nama_bulan,
       COUNT(*) AS jumlah_berita, SUM(jumlah_dibaca) AS total_dibaca
FROM berita
WHERE status = 'terbit'
GROUP BY MONTH(tanggal_terbit), MONTHNAME(tanggal_terbit)
ORDER BY bulan;

-- A3. Pengumuman mana yang masih berlaku pada 17 Desember 2026 dan berapa sisa harinya?
SELECT judul, tanggal_selesai,
       DATEDIFF(tanggal_selesai, '2026-12-17') AS sisa_hari
FROM pengumuman
WHERE '2026-12-17' BETWEEN tanggal_mulai AND tanggal_selesai
ORDER BY sisa_hari;

-- A4. Sudah berapa tahun masing-masing guru mengabdi per 17 Desember 2026?
SELECT kode_guru, nama_guru, jabatan,
       TIMESTAMPDIFF(YEAR, tanggal_masuk, '2026-12-17') AS lama_tahun
FROM guru
ORDER BY lama_tahun DESC;

-- A5. Berapa jumlah kelas, total daya tampung, dan rata-rata kapasitas tiap kelompok?
SELECT kelompok, COUNT(*) AS jumlah_kelas, SUM(kapasitas) AS daya_tampung,
       ROUND(AVG(kapasitas),1) AS rata_rata, MIN(kapasitas) AS terkecil, MAX(kapasitas) AS terbesar
FROM kelas
GROUP BY kelompok;

-- A6. Jenis kontak apa yang memiliki lebih dari satu saluran?
SELECT jenis, COUNT(*) AS jumlah_saluran
FROM kontak
GROUP BY jenis
HAVING COUNT(*) > 1;

-- A7. Kegiatan apa saja yang diadakan di luar lingkungan sekolah, dan pada hari apa?
SELECT nama_kegiatan, lokasi,
       DATE_FORMAT(tanggal_kegiatan, '%d-%m-%Y') AS tanggal,
       DAYNAME(tanggal_kegiatan) AS hari
FROM kegiatan
WHERE lokasi <> 'TK Santa Maria Tarutung'
ORDER BY tanggal_kegiatan;

-- A8. Berapa rata-rata dan total ukuran lampiran pengumuman per tahun dan triwulan mulai?
SELECT YEAR(tanggal_mulai) AS tahun, QUARTER(tanggal_mulai) AS triwulan,
       COUNT(*) AS jumlah, ROUND(AVG(ukuran_file_kb),1) AS rata_kb,
       SUM(ukuran_file_kb) AS total_kb
FROM pengumuman
GROUP BY YEAR(tanggal_mulai), QUARTER(tanggal_mulai)
ORDER BY tahun, triwulan;

-- BAGIAN 4: 8 QUERY MULTI-TABEL (JOIN)

-- B1. Apa kategori dan siapa pengunggah setiap berita yang terbit sejak Oktober 2026? (INNER JOIN)
SELECT b.judul, k.nama_kategori, a.nama AS pengunggah, b.tanggal_terbit
FROM berita b
INNER JOIN kategori_berita k ON k.id_kategori = b.id_kategori
INNER JOIN admin a ON a.id_admin = b.id_admin
WHERE b.status = 'terbit' AND b.tanggal_terbit >= '2026-10-01'
ORDER BY b.tanggal_terbit;

-- B2. Berapa foto yang dimiliki setiap kegiatan, termasuk yang belum ada fotonya? (LEFT JOIN)
SELECT kg.nama_kegiatan, COUNT(g.id_galeri) AS jumlah_foto
FROM kegiatan kg
LEFT JOIN galeri g ON g.id_kegiatan = kg.id_kegiatan
GROUP BY kg.id_kegiatan, kg.nama_kegiatan
ORDER BY jumlah_foto DESC;

-- B3. Siapa wali setiap kelas, termasuk kelas yang belum memiliki wali? (LEFT JOIN)
SELECT kl.nama_kelas, kl.kelompok, COALESCE(g.nama_guru, '(belum ada)') AS wali_kelas
FROM kelas kl
LEFT JOIN guru g ON g.id_guru = kl.id_wali_kelas
ORDER BY kl.kelompok, kl.nama_kelas;

-- B4. Guru mana yang belum ditugaskan sebagai wali kelas? (RIGHT JOIN)
SELECT g.nama_guru, g.jabatan
FROM kelas kl
RIGHT JOIN guru g ON g.id_guru = kl.id_wali_kelas
WHERE kl.id_kelas IS NULL;

-- B5. Kategori mana yang total pembacanya di atas 300? (INNER JOIN, HAVING)
SELECT k.nama_kategori, COUNT(*) AS jumlah_berita, SUM(b.jumlah_dibaca) AS total_dibaca
FROM kategori_berita k
INNER JOIN berita b ON b.id_kategori = k.id_kategori
GROUP BY k.id_kategori, k.nama_kategori
HAVING SUM(b.jumlah_dibaca) > 300
ORDER BY total_dibaca DESC;

-- B6. Berapa berita dan pengumuman yang dikelola setiap admin? (LEFT JOIN)
SELECT a.nama, COUNT(DISTINCT b.id_berita) AS jml_berita,
       COUNT(DISTINCT p.id_pengumuman) AS jml_pengumuman
FROM admin a
LEFT JOIN berita b ON b.id_admin = a.id_admin
LEFT JOIN pengumuman p ON p.id_admin = a.id_admin
GROUP BY a.id_admin, a.nama;

-- B7. Apa saja keterangan foto kegiatan yang diadakan bulan Oktober dan November? (INNER JOIN)
SELECT kg.nama_kegiatan, MONTHNAME(kg.tanggal_kegiatan) AS bulan, g.keterangan
FROM galeri g
INNER JOIN kegiatan kg ON kg.id_kegiatan = g.id_kegiatan
WHERE MONTH(kg.tanggal_kegiatan) IN (10, 11)
ORDER BY kg.tanggal_kegiatan, g.id_galeri;

-- B8. Kategori berita mana yang belum memiliki berita terbit? (RIGHT JOIN)
SELECT k.nama_kategori
FROM berita b
RIGHT JOIN kategori_berita k
       ON k.id_kategori = b.id_kategori AND b.status = 'terbit'
WHERE b.id_berita IS NULL;

-- BAGIAN 5: 4 SUBQUERY

-- C1. Berita mana yang jumlah pembacanya di atas rata-rata berita terbit?
SELECT judul, jumlah_dibaca
FROM berita
WHERE status = 'terbit'
  AND jumlah_dibaca > (SELECT AVG(jumlah_dibaca) FROM berita WHERE status = 'terbit')
ORDER BY jumlah_dibaca DESC;

-- C2. Kegiatan apa yang belum memiliki dokumentasi foto?
SELECT nama_kegiatan, tanggal_kegiatan
FROM kegiatan kg
WHERE NOT EXISTS (SELECT 1 FROM galeri g WHERE g.id_kegiatan = kg.id_kegiatan);

-- C3. Kelas mana yang kapasitasnya paling besar di kelompoknya masing-masing?
SELECT nama_kelas, kelompok, kapasitas
FROM kelas k
WHERE kapasitas = (SELECT MAX(k2.kapasitas) FROM kelas k2 WHERE k2.kelompok = k.kelompok)
ORDER BY kelompok;

-- C4. Kegiatan mana yang jumlah fotonya melebihi rata-rata jumlah foto per kegiatan berfoto?
SELECT kg.nama_kegiatan, t.jumlah_foto
FROM kegiatan kg
INNER JOIN (SELECT id_kegiatan, COUNT(*) AS jumlah_foto
            FROM galeri GROUP BY id_kegiatan) t ON t.id_kegiatan = kg.id_kegiatan
WHERE t.jumlah_foto > (SELECT AVG(x.n)
                       FROM (SELECT COUNT(*) AS n FROM galeri GROUP BY id_kegiatan) x);
