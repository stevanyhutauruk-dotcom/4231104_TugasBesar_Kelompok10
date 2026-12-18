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
