-- Basis Data Sistem Informasi SD Negeri 02 Bandar Putih
-- Sesuai Rancangan Tabel Basis Data Skripsi (Tabel 3.3)

CREATE DATABASE IF NOT EXISTS db_sdn02_bandarputih CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_sdn02_bandarputih;

-- 1. Tabel users (Role Admin untuk Pihak Sekolah)
CREATE TABLE IF NOT EXISTS users (
  id_user INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  nama VARCHAR(100) NOT NULL,
  role ENUM('admin') NOT NULL DEFAULT 'admin',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Tabel guru
CREATE TABLE IF NOT EXISTS guru (
  id_guru INT AUTO_INCREMENT PRIMARY KEY,
  nip VARCHAR(30) DEFAULT '-',
  nama VARCHAR(100) NOT NULL,
  jabatan VARCHAR(100) NOT NULL,
  no_hp VARCHAR(25) DEFAULT '-',
  foto VARCHAR(255) DEFAULT ''
);

-- 3. Tabel kelas
CREATE TABLE IF NOT EXISTS kelas (
  id_kelas INT AUTO_INCREMENT PRIMARY KEY,
  nama_kelas VARCHAR(30) NOT NULL,
  tahun_ajaran VARCHAR(20) NOT NULL DEFAULT '2026/2027',
  id_guru INT NULL,
  jumlah_siswa INT NOT NULL DEFAULT 0,
  CONSTRAINT fk_kelas_guru FOREIGN KEY (id_guru) REFERENCES guru(id_guru) ON DELETE SET NULL
);

-- 4. Tabel siswa
CREATE TABLE IF NOT EXISTS siswa (
  id_siswa INT AUTO_INCREMENT PRIMARY KEY,
  nisn VARCHAR(20) NOT NULL UNIQUE,
  nama VARCHAR(100) NOT NULL,
  jenis_kelamin ENUM('L', 'P') NOT NULL,
  tanggal_lahir DATE NULL,
  id_kelas INT NULL,
  id_wali INT NULL,
  CONSTRAINT fk_siswa_kelas FOREIGN KEY (id_kelas) REFERENCES kelas(id_kelas) ON DELETE SET NULL,
  CONSTRAINT fk_siswa_wali FOREIGN KEY (id_wali) REFERENCES users(id_user) ON DELETE SET NULL
);

-- 5. Tabel mapel
CREATE TABLE IF NOT EXISTS mapel (
  id_mapel INT AUTO_INCREMENT PRIMARY KEY,
  nama_mapel VARCHAR(100) NOT NULL
);

-- 6. Tabel jadwal
CREATE TABLE IF NOT EXISTS jadwal (
  id_jadwal INT AUTO_INCREMENT PRIMARY KEY,
  id_kelas INT NOT NULL,
  id_mapel INT NOT NULL,
  id_guru INT NOT NULL,
  hari ENUM('Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu') NOT NULL,
  jam VARCHAR(30) NOT NULL,
  CONSTRAINT fk_jadwal_kelas FOREIGN KEY (id_kelas) REFERENCES kelas(id_kelas) ON DELETE CASCADE,
  CONSTRAINT fk_jadwal_mapel FOREIGN KEY (id_mapel) REFERENCES mapel(id_mapel) ON DELETE CASCADE,
  CONSTRAINT fk_jadwal_guru FOREIGN KEY (id_guru) REFERENCES guru(id_guru) ON DELETE CASCADE
);

-- 7. Tabel nilai
CREATE TABLE IF NOT EXISTS nilai (
  id_nilai INT AUTO_INCREMENT PRIMARY KEY,
  id_siswa INT NOT NULL,
  id_mapel INT NOT NULL,
  semester ENUM('Ganjil', 'Genap') NOT NULL DEFAULT 'Ganjil',
  nilai DECIMAL(5,2) NOT NULL,
  CONSTRAINT fk_nilai_siswa FOREIGN KEY (id_siswa) REFERENCES siswa(id_siswa) ON DELETE CASCADE,
  CONSTRAINT fk_nilai_mapel FOREIGN KEY (id_mapel) REFERENCES mapel(id_mapel) ON DELETE CASCADE
);

-- 8. Tabel informasi
CREATE TABLE IF NOT EXISTS informasi (
  id_informasi INT AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(180) NOT NULL,
  kategori VARCHAR(50) NOT NULL DEFAULT 'Pengumuman',
  isi TEXT NOT NULL,
  tanggal DATE NOT NULL,
  gambar VARCHAR(255) DEFAULT '',
  link_eksternal VARCHAR(500) DEFAULT ''
);

-- 8b. Tabel program (kartu program & ekstrakurikuler di halaman Program)
CREATE TABLE IF NOT EXISTS program (
  id_program INT AUTO_INCREMENT PRIMARY KEY,
  kategori VARCHAR(80) NOT NULL,
  judul VARCHAR(120) NOT NULL,
  deskripsi TEXT NOT NULL,
  urutan INT NOT NULL DEFAULT 1
);

-- 9. Tabel pendaftaran
CREATE TABLE IF NOT EXISTS pendaftaran (
  id_daftar INT AUTO_INCREMENT PRIMARY KEY,
  nama_calon VARCHAR(100) NOT NULL,
  tanggal_lahir DATE NOT NULL,
  jenis_kelamin ENUM('L', 'P') NOT NULL DEFAULT 'L',
  nama_wali VARCHAR(100) NOT NULL,
  no_hp VARCHAR(25) NOT NULL,
  alamat TEXT NOT NULL,
  status ENUM('Menunggu', 'Diterima', 'Ditolak') NOT NULL DEFAULT 'Menunggu',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 10. Tabel pengaturan (Profil & Identitas Sekolah Dinamis untuk Operator Sekolah)
CREATE TABLE IF NOT EXISTS pengaturan (
  id_pengaturan INT PRIMARY KEY,
  nama_sekolah VARCHAR(120) NOT NULL,
  npsn VARCHAR(20) NOT NULL,
  akreditasi VARCHAR(10) NOT NULL,
  tahun_ajaran VARCHAR(20) NOT NULL,
  alamat TEXT NOT NULL,
  telepon VARCHAR(30) NOT NULL,
  email VARCHAR(100) NOT NULL,
  kepala_sekolah VARCHAR(100) NOT NULL,
  sambutan TEXT NOT NULL,
  visi TEXT NOT NULL,
  misi TEXT NOT NULL,
  foto_beranda_1 VARCHAR(255) DEFAULT 'gedung-papan-nama.jpg',
  foto_beranda_2 VARCHAR(255) DEFAULT 'guru-pgri-1.jpg',
  foto_beranda_3 VARCHAR(255) DEFAULT 'lomba-tingkat-piala.jpg',
  hero_judul VARCHAR(200) DEFAULT 'Membina Akhlak, Meraih Prestasi, Berwawasan Global',
  hero_deskripsi TEXT NULL,
  sekilas_judul VARCHAR(200) DEFAULT 'Lingkungan Belajar Aman, Nyaman, dan Terintegrasi',
  sekilas_deskripsi TEXT NULL,
  keunggulan_1_judul VARCHAR(120) DEFAULT 'Kurikulum Merdeka & P5',
  keunggulan_1_ket VARCHAR(200) DEFAULT 'Pembelajaran aktif + Mulok Bahasa Lampung',
  keunggulan_2_judul VARCHAR(120) DEFAULT 'Pojok Baca & Karya',
  keunggulan_2_ket VARCHAR(200) DEFAULT 'Budaya literasi di setiap ruang kelas',
  keunggulan_3_judul VARCHAR(120) DEFAULT 'Pembiasaan 5S & Dhuha',
  keunggulan_3_ket VARCHAR(200) DEFAULT 'Karakter religius, senam GGB & sarapan sehat',
  keunggulan_4_judul VARCHAR(120) DEFAULT 'Program Inklusif',
  keunggulan_4_ket VARCHAR(200) DEFAULT 'Terbuka dan ramah bagi seluruh peserta didik'
);

-- 11. Tabel galeri (Dokumentasi Foto yang Dapat Dikelola Operator Sekolah)
CREATE TABLE IF NOT EXISTS galeri (
  id_galeri INT AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(150) NOT NULL,
  keterangan TEXT NOT NULL,
  file_gambar VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ==========================================
-- DATA AWAL (SEEDER) SD NEGERI 02 BANDAR PUTIH
-- ==========================================

-- Akun Admin Sekolah (Username: admin | Password default: password)
INSERT IGNORE INTO users (username, password, nama, role) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin SD Negeri 02 Bandar Putih', 'admin');

-- Data Guru & Tendik Asli SD Negeri 02 Bandar Putih
INSERT IGNORE INTO guru (nip, nama, jabatan, no_hp) VALUES
('198107012010012011', 'Erta Yulita, S.Pd., M.Pd.', 'Kepala Sekolah', '085279494647'),
('196707021987122002', 'Isrobaiti, S.Pd.', 'Guru Kelas 1', '-'),
('197410252025212011', 'Asri Yani, S.Sos., S.Pd.', 'Guru Kelas 2', '-'),
('197411022014102002', 'Anita Rizalina, S.Pd.', 'Guru Kelas 3', '-'),
('197009051991032004', 'Pelita, S.Pd.', 'Guru Kelas 4', '-'),
('198303302014102001', 'Sri Wahyuni, S.Pd.', 'Guru Kelas 5', '-'),
('197805022014102001', 'Resmiyati, S.Pd., S.E.', 'Guru Kelas 6', '-'),
('197206182022212004', 'Sri Elvi Yuniati, S.Pd.I.', 'Guru Pendidikan Agama Islam', '-'),
('199307092025212141', 'Reni Sholenah, S.Pd.I.', 'Guru Pendidikan Agama Islam', '-'),
('-', 'Herlina Miranda, S.Pd.', 'Guru PJOK & Muatan Lokal', '-'),
('199812102025212073', 'Rina Mutmainnah.JS, S.Kom.', 'Tenaga Administrasi Sekolah', '-'),
('-', 'Septi Yanti Ningsih, S.Pd.', 'Tenaga Administrasi Sekolah', '-'),
('198508262025211090', 'Muqtadir Setiawan', 'Penjaga Sekolah', '-'),
('197206262025212014', 'Sulasmini', 'Petugas Kebersihan Sekolah', '-');

-- Data Kelas 1 - 6
INSERT IGNORE INTO kelas (nama_kelas, tahun_ajaran, id_guru) VALUES
('Kelas 1', '2026/2027', 2),
('Kelas 2', '2026/2027', 3),
('Kelas 3', '2026/2027', 4),
('Kelas 4', '2026/2027', 5),
('Kelas 5', '2026/2027', 6),
('Kelas 6', '2026/2027', 7);

-- Data Mata Pelajaran (KSP 2026/2027)
INSERT IGNORE INTO mapel (nama_mapel) VALUES
('Pendidikan Agama Islam'),
('Pendidikan Pancasila'),
('Bahasa Indonesia'),
('Matematika'),
('IPAS'),
('PJOK'),
('Seni Budaya'),
('Bahasa Inggris'),
('Mulok Bahasa Lampung');

-- Contoh Data Siswa (Terhubung dengan akun wali 'ortu' id=4 untuk demo lihat nilai & jadwal anak)
INSERT IGNORE INTO siswa (nisn, nama, jenis_kelamin, tanggal_lahir, id_kelas, id_wali) VALUES
('3198109492', 'Adiba Naomi Zahira', 'P', '2019-05-12', 1, 4),
('3200933349', 'Febrian Maulana Hidayat', 'L', '2020-02-18', 1, NULL),
('3184312725', 'Abidzar Azka Alfarizi', 'L', '2018-07-10', 2, NULL),
('0155483144', 'Ajeng Dewi Kartika', 'P', '2017-04-21', 3, NULL),
('3158381693', 'Ahmad Hoirul Anom', 'L', '2016-09-03', 4, NULL),
('3155653338', 'Asyifa Nur Fadilah', 'P', '2015-11-15', 5, NULL),
('3144454854', 'Ahnaf Hafidz Alwafi', 'L', '2014-08-22', 6, NULL);

-- Contoh Jadwal Pelajaran
INSERT IGNORE INTO jadwal (id_kelas, id_mapel, id_guru, hari, jam) VALUES
(1, 3, 2, 'Senin', '07.30 - 08.40'),
(1, 4, 2, 'Senin', '08.40 - 09.50'),
(1, 1, 8, 'Selasa', '07.30 - 08.40'),
(1, 6, 10, 'Rabu', '07.30 - 08.40'),
(2, 3, 3, 'Senin', '07.30 - 08.40'),
(3, 4, 4, 'Senin', '07.30 - 08.40');

-- Contoh Nilai Siswa
INSERT IGNORE INTO nilai (id_siswa, id_mapel, semester, nilai) VALUES
(1, 1, 'Ganjil', 88.00),
(1, 2, 'Ganjil', 86.50),
(1, 3, 'Ganjil', 90.00),
(1, 4, 'Ganjil', 85.00);

-- Contoh Berita & Informasi Sekolah
INSERT IGNORE INTO informasi (judul, kategori, isi, tanggal, gambar) VALUES
('Prestasi Pramuka SD Negeri 02 Bandar Putih di Lomba Tingkat II & Pesta Siaga', 'Prestasi', 'Regu Pramuka Pangkalan SD Negeri 02 Bandar Putih berhasil meraih piala kejuaraan pada ajang Giat Prestasi Lomba Tingkat II dan Pesta Siaga Kwarran Kotabumi Selatan. Terima kasih kepada pembina, dewan guru, dan siswa-siswi yang telah berjuang penuh sportivitas dan kreativitas.', '2026-11-18', 'lomba-tingkat-piala.jpg'),
('Penerapan Kurikulum Merdeka Tahun Pelajaran 2026/2027', 'Kurikulum', 'Pada Tahun Pelajaran 2026/2027, SD Negeri 02 Bandar Putih menyelenggarakan Kurikulum Merdeka untuk Kelas 1 hingga Kelas 6, dilengkapi Muatan Lokal Bahasa Lampung, Bahasa Inggris sejak kelas 1, dan Projek Penguatan Profil Pelajar Pancasila (P5).', '2026-07-15', 'guru-dinas.jpg'),
('Program Sekolah Sehat: Senam GGB & Sarapan Sehat Bersama', 'Kegiatan Siswa', 'Untuk menumbuhkan kebiasaan hidup sehat, seluruh warga sekolah mengikuti kegiatan Senam Pagi Gaya, Gerak, Bugar (GGB) setiap pekan, dilanjutkan Sarapan Sehat Bersama (SSB) dan Hari Buah bulanan.', '2026-08-10', 'gedung-kelas-merah.jpg'),
('Penerimaan Peserta Didik Baru (PPDB) & Program Inklusif', 'Pengumuman', 'SD Negeri 02 Bandar Putih menerima peserta didik baru Tahun Pelajaran 2026/2027 tanpa iuran bulanan/tahunan (Sekolah Negeri Penerima BOS) serta terbuka untuk layanan Program Inklusif.', '2026-12-01', 'halaman-bendera.jpg');

-- Contoh Data Pendaftaran PPDB
INSERT IGNORE INTO pendaftaran (nama_calon, tanggal_lahir, jenis_kelamin, nama_wali, no_hp, alamat, status) VALUES
('Aisyah Putri Rahma', '2020-03-14', 'P', 'Budi Santoso', '081234567890', 'Talang Surabaya RT 02/04 Desa Bandar Putih', 'Menunggu');

-- Data Pengaturan Sekolah Awal
INSERT IGNORE INTO pengaturan (id_pengaturan, nama_sekolah, npsn, akreditasi, tahun_ajaran, alamat, telepon, email, kepala_sekolah, sambutan, visi, misi) VALUES
(1, 'SD Negeri 02 Bandar Putih', '10803393', 'C', '2026/2027',
 'Talang Surabaya, RT 02 / RW 04, Desa Bandar Putih, Kec. Kotabumi Selatan, Kab. Lampung Utara 34511',
 '085279494647', 'sdbpbandarputih@gmail.com', 'Erta Yulita, S.Pd., M.Pd.',
 'Kami berkomitmen menghadirkan lingkungan belajar yang aman, ramah anak, dan literat, serta layanan sistem informasi yang transparan bagi orang tua dan masyarakat.',
 'Membina Akhlak, Meraih Prestasi, Berwawasan Global yang Dilandasi Nilai-Nilai Budaya Luhur dengan Ajaran Agama.',
 "Menanamkan keyakinan/akidah melalui pengamalan ajaran agama.\nMengoptimalkan proses pembelajaran dan bimbingan.\nMengembangkan pengetahuan di bidang IPTEK, Bahasa, Olahraga, dan Seni Budaya sesuai bakat, minat, dan potensi siswa.\nMenjalin kerja sama yang harmonis antara warga sekolah dan lingkungan.");

-- Data Galeri Awal
INSERT IGNORE INTO galeri (judul, keterangan, file_gambar) VALUES
('Papan Nama & Gedung Depan', 'Tampak depan SD Negeri 02 Bandar Putih (NPSN 10803393, Akreditasi C).', 'gedung-papan-nama.jpg'),
('Gedung Ruang Kelas & Taman', 'Deretan ruang kelas belajar dengan taman bunga dan mural edukatif.', 'gedung-kelas-merah.jpg'),
('Halaman Upacara & Olahraga', 'Area upacara bendera mingguan, senam pagi GGB, dan kegiatan Pramuka.', 'halaman-bendera.jpg'),
('Kebersamaan Dewan Guru (PGRI)', 'Dewan guru dan staf SD Negeri 02 Bandar Putih mengenakan seragam batik PGRI di halaman sekolah.', 'guru-pgri-1.jpg'),
('Foto Bersama Pendidik & Tendik', 'Kekompakan seluruh pendidik dan tenaga kependidikan di depan gedung sekolah.', 'guru-pgri-2.jpg'),
('Dewan Guru Implementasi Kurikulum Merdeka', 'Guru-guru SD Negeri 02 Bandar Putih siap menyukseskan Implementasi Kurikulum Merdeka dan Profil Pelajar Pancasila.', 'guru-dinas.jpg'),
('Pangkalan Pramuka SD Negeri 02 Bandar Putih', 'Regu Pramuka SD Negeri 02 Bandar Putih saat mengikuti kegiatan perkemahan.', 'pramuka-pangkalan-1.jpg'),
('Raih Piala Lomba Tingkat II & Pesta Siaga', 'Penyerahan piala kejuaraan pada Giat Prestasi Lomba Tingkat II dan Pesta Siaga Kwarran Kotabumi Selatan.', 'lomba-tingkat-piala.jpg'),
('Pembina & Guru Bersama Piala Prestasi', 'Apresiasi capaian prestasi siswa bersama pembina Pramuka dan dewan guru.', 'prestasi-piala-1.jpg'),
('Selebrasi Piala Prestasi Sekolah', 'Momen kebanggaan meraih piala kejuaraan di tingkat kecamatan.', 'prestasi-piala-2.jpg'),
('Semangat Regu Pramuka di Perkemahan', 'Kekompakan dan keceriaan anggota Pramuka Pangkalan SD Negeri 02 Bandar Putih.', 'pramuka-pangkalan-2.jpg');

-- Data Program & Ekskul Awal
INSERT INTO program (id_program, kategori, judul, deskripsi, urutan) VALUES
(1, 'Kurikulum Merdeka', 'Intrakurikuler & P5', 'Pembelajaran aktif untuk seluruh jenjang (PAI, Pendidikan Pancasila, B. Indonesia, Matematika, IPAS, PJOK, Seni, Bahasa Inggris, Mulok Bahasa Lampung) dan Projek Profil Pelajar Pancasila.', 1),
(2, 'Budaya Sekolah', 'Pembiasaan & Sekolah Sehat', 'Pembiasaan harian 5S, Sholat Dhuha & Dzuhur berjamaah, Upacara Bendera, Senam Pagi (GGB), Sarapan Sehat Bersama (SSB), Hari Buah, serta Infak Jumat.', 2),
(3, 'Pengembangan Bakat', 'Ekstrakurikuler Pilihan', 'Menyalurkan minat dan bakat siswa melalui kegiatan Musik Qasidah, Kerajinan Kreasiku (Kelas 3-5), Pramuka (Kelas 4-6), dan Polisi Cilik / Pocil (Kelas 4-6).', 3)
ON DUPLICATE KEY UPDATE judul = VALUES(judul);
