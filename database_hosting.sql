-- MySQL dump 10.13  Distrib 8.0.30, for Win64 (x86_64)
--
-- Host: localhost    Database: db_sdn02_bandarputih
-- ------------------------------------------------------
-- Server version	8.0.30

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `galeri`
--

DROP TABLE IF EXISTS `galeri`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `galeri` (
  `id_galeri` int NOT NULL AUTO_INCREMENT,
  `judul` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_gambar` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_galeri`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `galeri`
--

LOCK TABLES `galeri` WRITE;
/*!40000 ALTER TABLE `galeri` DISABLE KEYS */;
INSERT INTO `galeri` VALUES (1,'Papan Nama & Gedung Depan','Tampak depan SD Negeri 02 Bandar Putih (NPSN 10803393, Akreditasi C).','gedung-papan-nama.jpg','2026-12-14 02:05:05'),(2,'Gedung Ruang Kelas & Taman','Deretan ruang kelas belajar dengan taman bunga dan mural edukatif.','gedung-kelas-merah.jpg','2026-12-14 02:05:05'),(3,'Halaman Upacara & Olahraga','Area upacara bendera mingguan, senam pagi GGB, dan kegiatan Pramuka.','halaman-bendera.jpg','2026-12-14 02:05:05'),(4,'Kebersamaan Dewan Guru (PGRI)','Dewan guru dan staf SD Negeri 02 Bandar Putih mengenakan seragam batik PGRI di halaman sekolah.','guru-pgri-1.jpg','2026-12-15 11:00:17'),(5,'Foto Bersama Pendidik & Tendik','Kekompakan seluruh pendidik dan tenaga kependidikan di depan gedung sekolah.','guru-pgri-2.jpg','2026-12-15 11:00:17'),(6,'Dewan Guru Implementasi Kurikulum Merdeka','Guru-guru SD Negeri 02 Bandar Putih siap menyukseskan Implementasi Kurikulum Merdeka dan Profil Pelajar Pancasila.','guru-dinas.jpg','2026-12-15 11:00:17'),(7,'Pangkalan Pramuka SD Negeri 02 Bandar Putih','Regu Pramuka SD Negeri 02 Bandar Putih saat mengikuti kegiatan perkemahan.','pramuka-pangkalan-1.jpg','2026-12-15 11:00:17'),(8,'Raih Piala Lomba Tingkat II & Pesta Siaga','Penyerahan piala kejuaraan pada Giat Prestasi Lomba Tingkat II dan Pesta Siaga Kwarran Kotabumi Selatan.','lomba-tingkat-piala.jpg','2026-12-15 11:00:17'),(9,'Pembina & Guru Bersama Piala Prestasi','Apresiasi capaian prestasi siswa bersama pembina Pramuka dan dewan guru.','prestasi-piala-1.jpg','2026-12-15 11:00:17'),(10,'Selebrasi Piala Prestasi Sekolah','Momen kebanggaan meraih piala kejuaraan di tingkat kecamatan.','prestasi-piala-2.jpg','2026-12-15 11:00:17'),(11,'Semangat Regu Pramuka di Perkemahan','Kekompakan dan keceriaan anggota Pramuka Pangkalan SD Negeri 02 Bandar Putih.','pramuka-pangkalan-2.jpg','2026-12-15 11:00:17');
/*!40000 ALTER TABLE `galeri` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `guru`
--

DROP TABLE IF EXISTS `guru`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `guru` (
  `id_guru` int NOT NULL AUTO_INCREMENT,
  `nip` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT '-',
  `nama` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jabatan` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_hp` varchar(25) COLLATE utf8mb4_unicode_ci DEFAULT '-',
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '',
  PRIMARY KEY (`id_guru`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `guru`
--

LOCK TABLES `guru` WRITE;
/*!40000 ALTER TABLE `guru` DISABLE KEYS */;
INSERT INTO `guru` VALUES (1,'198107012010012011','Erta Yulita, S.Pd., M.Pd.','Kepala Sekolah','085279494647',''),(2,'196707021987122002','Isrobaiti, S.Pd.','Guru Kelas 1','-',''),(3,'197410252025212011','Asri Yani, S.Sos., S.Pd.','Guru Kelas 2','-',''),(4,'197411022014102002','Anita Rizalina, S.Pd.','Guru Kelas 3','-',''),(5,'197009051991032004','Pelita, S.Pd.','Guru Kelas 4','-',''),(6,'198303302014102001','Sri Wahyuni, S.Pd.','Guru Kelas 5','-',''),(7,'197805022014102001','Resmiyati, S.Pd., S.E.','Guru Kelas 6','-',''),(8,'197206182022212004','Sri Elvi Yuniati, S.Pd.I.','Guru Pendidikan Agama Islam','-',''),(9,'199307092025212141','Reni Sholenah, S.Pd.I.','Guru Pendidikan Agama Islam','-',''),(10,'-','Herlina Miranda, S.Pd.','Guru PJOK & Muatan Lokal','-',''),(11,'199812102025212073','Rina Mutmainnah.JS, S.Kom.','Tenaga Administrasi Sekolah','-',''),(12,'-','Septi Yanti Ningsih, S.Pd.','Tenaga Administrasi Sekolah','-',''),(13,'198508262025211090','Muqtadir Setiawan','Penjaga Sekolah','-',''),(14,'197206262025212014','Sulasmini','Petugas Kebersihan Sekolah','-','');
/*!40000 ALTER TABLE `guru` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `informasi`
--

DROP TABLE IF EXISTS `informasi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `informasi` (
  `id_informasi` int NOT NULL AUTO_INCREMENT,
  `judul` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Pengumuman',
  `isi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal` date NOT NULL,
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '',
  `link_eksternal` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT '',
  PRIMARY KEY (`id_informasi`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `informasi`
--

LOCK TABLES `informasi` WRITE;
/*!40000 ALTER TABLE `informasi` DISABLE KEYS */;
INSERT INTO `informasi` VALUES (1,'Penerapan Kurikulum Merdeka Tahun Pelajaran 2026/2027','Kurikulum','Pada Tahun Pelajaran 2026/2027, SD Negeri 02 Bandar Putih menyelenggarakan Kurikulum Merdeka untuk Kelas 1 hingga Kelas 6, dilengkapi Muatan Lokal Bahasa Lampung, Bahasa Inggris sejak kelas 1, dan Projek Penguatan Profil Pelajar Pancasila (P5).','2026-07-15','guru-dinas.jpg',''),(2,'Program Sekolah Sehat: Senam GGB & Sarapan Sehat Bersama','Kegiatan Siswa','Untuk menumbuhkan kebiasaan hidup sehat, seluruh warga sekolah mengikuti kegiatan Senam Pagi Gaya, Gerak, Bugar (GGB) setiap pekan, dilanjutkan Sarapan Sehat Bersama (SSB) dan Hari Buah bulanan.','2026-08-10','gedung-kelas-merah.jpg',''),(3,'Penerimaan Peserta Didik Baru (PPDB) & Program Inklusif','Pengumuman','SD Negeri 02 Bandar Putih menerima peserta didik baru Tahun Pelajaran 2026/2027 tanpa iuran bulanan/tahunan (Sekolah Negeri Penerima BOS) serta terbuka untuk layanan Program Inklusif.','2026-12-01','halaman-bendera.jpg',''),(4,'Prestasi Pramuka SD Negeri 02 Bandar Putih di Lomba Tingkat II & Pesta Siaga','Prestasi','Regu Pramuka Pangkalan SD Negeri 02 Bandar Putih berhasil meraih piala kejuaraan pada ajang Giat Prestasi Lomba Tingkat II dan Pesta Siaga Kwarran Kotabumi Selatan. Terima kasih kepada pembina, dewan guru, dan siswa-siswi yang telah berjuang penuh sportivitas dan kreativitas.','2026-11-18','lomba-tingkat-piala.jpg','');
/*!40000 ALTER TABLE `informasi` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jadwal`
--

DROP TABLE IF EXISTS `jadwal`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jadwal` (
  `id_jadwal` int NOT NULL AUTO_INCREMENT,
  `id_kelas` int NOT NULL,
  `id_mapel` int NOT NULL,
  `id_guru` int NOT NULL,
  `hari` enum('Senin','Selasa','Rabu','Kamis','Jumat','Sabtu') COLLATE utf8mb4_unicode_ci NOT NULL,
  `jam` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id_jadwal`),
  KEY `fk_jadwal_kelas` (`id_kelas`),
  KEY `fk_jadwal_mapel` (`id_mapel`),
  KEY `fk_jadwal_guru` (`id_guru`),
  CONSTRAINT `fk_jadwal_guru` FOREIGN KEY (`id_guru`) REFERENCES `guru` (`id_guru`) ON DELETE CASCADE,
  CONSTRAINT `fk_jadwal_kelas` FOREIGN KEY (`id_kelas`) REFERENCES `kelas` (`id_kelas`) ON DELETE CASCADE,
  CONSTRAINT `fk_jadwal_mapel` FOREIGN KEY (`id_mapel`) REFERENCES `mapel` (`id_mapel`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jadwal`
--

LOCK TABLES `jadwal` WRITE;
/*!40000 ALTER TABLE `jadwal` DISABLE KEYS */;
INSERT INTO `jadwal` VALUES (1,1,3,2,'Senin','07.30 - 08.40'),(2,1,4,2,'Senin','08.40 - 09.50'),(3,1,1,8,'Selasa','07.30 - 08.40'),(4,1,6,10,'Rabu','07.30 - 08.40'),(5,2,3,3,'Senin','07.30 - 08.40'),(6,3,4,4,'Senin','07.30 - 08.40');
/*!40000 ALTER TABLE `jadwal` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `kelas`
--

DROP TABLE IF EXISTS `kelas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `kelas` (
  `id_kelas` int NOT NULL AUTO_INCREMENT,
  `nama_kelas` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tahun_ajaran` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '2026/2027',
  `id_guru` int DEFAULT NULL,
  `jumlah_siswa` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_kelas`),
  KEY `fk_kelas_guru` (`id_guru`),
  CONSTRAINT `fk_kelas_guru` FOREIGN KEY (`id_guru`) REFERENCES `guru` (`id_guru`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kelas`
--

LOCK TABLES `kelas` WRITE;
/*!40000 ALTER TABLE `kelas` DISABLE KEYS */;
INSERT INTO `kelas` VALUES (1,'Kelas 1','2026/2027',2,2),(2,'Kelas 2','2026/2027',3,1),(3,'Kelas 3','2026/2027',4,1),(4,'Kelas 4','2026/2027',5,1),(5,'Kelas 5','2026/2027',6,1),(6,'Kelas 6','2026/2027',7,1);
/*!40000 ALTER TABLE `kelas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mapel`
--

DROP TABLE IF EXISTS `mapel`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `mapel` (
  `id_mapel` int NOT NULL AUTO_INCREMENT,
  `nama_mapel` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id_mapel`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mapel`
--

LOCK TABLES `mapel` WRITE;
/*!40000 ALTER TABLE `mapel` DISABLE KEYS */;
INSERT INTO `mapel` VALUES (1,'Pendidikan Agama Islam'),(2,'Pendidikan Pancasila'),(3,'Bahasa Indonesia'),(4,'Matematika'),(5,'IPAS'),(6,'PJOK'),(7,'Seni Budaya'),(8,'Bahasa Inggris'),(9,'Mulok Bahasa Lampung');
/*!40000 ALTER TABLE `mapel` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `nilai`
--

DROP TABLE IF EXISTS `nilai`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `nilai` (
  `id_nilai` int NOT NULL AUTO_INCREMENT,
  `id_siswa` int NOT NULL,
  `id_mapel` int NOT NULL,
  `semester` enum('Ganjil','Genap') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Ganjil',
  `nilai` decimal(5,2) NOT NULL,
  PRIMARY KEY (`id_nilai`),
  KEY `fk_nilai_siswa` (`id_siswa`),
  KEY `fk_nilai_mapel` (`id_mapel`),
  CONSTRAINT `fk_nilai_mapel` FOREIGN KEY (`id_mapel`) REFERENCES `mapel` (`id_mapel`) ON DELETE CASCADE,
  CONSTRAINT `fk_nilai_siswa` FOREIGN KEY (`id_siswa`) REFERENCES `siswa` (`id_siswa`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `nilai`
--

LOCK TABLES `nilai` WRITE;
/*!40000 ALTER TABLE `nilai` DISABLE KEYS */;
INSERT INTO `nilai` VALUES (1,1,1,'Ganjil',88.00),(2,1,2,'Ganjil',86.50),(3,1,3,'Ganjil',90.00),(4,1,4,'Ganjil',85.00);
/*!40000 ALTER TABLE `nilai` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pendaftaran`
--

DROP TABLE IF EXISTS `pendaftaran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pendaftaran` (
  `id_daftar` int NOT NULL AUTO_INCREMENT,
  `nama_calon` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `jenis_kelamin` enum('L','P') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'L',
  `nama_wali` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_hp` varchar(25) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('Menunggu','Diterima','Ditolak') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Menunggu',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_daftar`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pendaftaran`
--

LOCK TABLES `pendaftaran` WRITE;
/*!40000 ALTER TABLE `pendaftaran` DISABLE KEYS */;
INSERT INTO `pendaftaran` VALUES (1,'Aisyah Putri Rahma','2020-03-14','P','Budi Santoso','081234567890','Talang Surabaya RT 02/04 Desa Bandar Putih','Menunggu','2026-12-14 02:05:05'),(2,'Salsa','2026-12-20','L','bas','081244335654','disni','Menunggu','2026-12-20 11:00:13');
/*!40000 ALTER TABLE `pendaftaran` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pengaturan`
--

DROP TABLE IF EXISTS `pengaturan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pengaturan` (
  `id_pengaturan` int NOT NULL,
  `nama_sekolah` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `npsn` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `akreditasi` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tahun_ajaran` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `telepon` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kepala_sekolah` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sambutan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `visi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `misi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `foto_beranda_1` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT 'gedung-papan-nama.jpg',
  `foto_beranda_2` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT 'guru-pgri-1.jpg',
  `foto_beranda_3` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT 'lomba-tingkat-piala.jpg',
  `hero_judul` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT 'Membina Akhlak, Meraih Prestasi, Berwawasan Global',
  `hero_deskripsi` text COLLATE utf8mb4_unicode_ci,
  `sekilas_judul` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT 'Lingkungan Belajar Aman, Nyaman, dan Terintegrasi',
  `sekilas_deskripsi` text COLLATE utf8mb4_unicode_ci,
  `keunggulan_1_judul` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT 'Kurikulum Merdeka & P5',
  `keunggulan_1_ket` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT 'Pembelajaran aktif + Mulok Bahasa Lampung',
  `keunggulan_2_judul` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT 'Pojok Baca & Karya',
  `keunggulan_2_ket` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT 'Budaya literasi di setiap ruang kelas',
  `keunggulan_3_judul` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT 'Pembiasaan 5S & Dhuha',
  `keunggulan_3_ket` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT 'Karakter religius, senam GGB & sarapan sehat',
  `keunggulan_4_judul` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT 'Program Inklusif',
  `keunggulan_4_ket` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT 'Terbuka dan ramah bagi seluruh peserta didik',
  PRIMARY KEY (`id_pengaturan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pengaturan`
--

LOCK TABLES `pengaturan` WRITE;
/*!40000 ALTER TABLE `pengaturan` DISABLE KEYS */;
INSERT INTO `pengaturan` VALUES (1,'SD Negeri 02 Bandar Putih','10803393','C','2026/2027','Talang Surabaya, RT 02 / RW 04, Desa Bandar Putih, Kec. Kotabumi Selatan, Kab. Lampung Utara 34511','085279494647','sdbpbandarputih@gmail.com','Erta Yulita, S.Pd., M.Pd.','Kami berkomitmen menghadirkan lingkungan belajar yang aman, ramah anak, dan literat, serta layanan sistem informasi yang transparan bagi orang tua dan masyarakat.','Membina Akhlak, Meraih Prestasi, Berwawasan Global yang Dilandasi Nilai-Nilai Budaya Luhur dengan Ajaran Agama.','Menanamkan keyakinan/akidah melalui pengamalan ajaran agama.\nMengoptimalkan proses pembelajaran dan bimbingan.\nMengembangkan pengetahuan di bidang IPTEK, Bahasa, Olahraga, dan Seni Budaya sesuai bakat, minat, dan potensi siswa.\nMenjalin kerja sama yang harmonis antara warga sekolah dan lingkungan.','gedung-papan-nama.jpg','guru-pgri-1.jpg','lomba-tingkat-piala.jpg','Membina Akhlak, Meraih Prestasi, Berwawasan Global','Menyajikan informasi profil sekolah, program pembelajaran, berita, dan dokumentasi kegiatan bagi masyarakat umum.','Lingkungan Belajar Aman, Nyaman, dan Terintegrasi','Menggabungkan pembelajaran aktif dengan pembiasaan karakter sehari-hari.','Kurikulum Merdeka & P5','Pembelajaran aktif + Mulok Bahasa Lampung','Pojok Baca & Karya','Budaya literasi di setiap ruang kelas','Pembiasaan 5S & Dhuha','Karakter religius, senam GGB & sarapan sehat','Program Inklusif','Terbuka dan ramah bagi seluruh peserta didik');
/*!40000 ALTER TABLE `pengaturan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `program`
--

DROP TABLE IF EXISTS `program`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `program` (
  `id_program` int NOT NULL AUTO_INCREMENT,
  `kategori` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `judul` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `urutan` int NOT NULL DEFAULT '1',
  PRIMARY KEY (`id_program`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `program`
--

LOCK TABLES `program` WRITE;
/*!40000 ALTER TABLE `program` DISABLE KEYS */;
INSERT INTO `program` VALUES (1,'Kurikulum Merdeka','Intrakurikuler & P5','Pembelajaran aktif untuk seluruh jenjang (PAI, Pendidikan Pancasila, B. Indonesia, Matematika, IPAS, PJOK, Seni, Bahasa Inggris, Mulok Bahasa Lampung) dan Projek Profil Pelajar Pancasila.',1),(2,'Budaya Sekolah','Pembiasaan & Sekolah Sehat','Pembiasaan harian 5S, Sholat Dhuha & Dzuhur berjamaah, Upacara Bendera, Senam Pagi (GGB), Sarapan Sehat Bersama (SSB), Hari Buah, serta Infak Jumat.',2),(3,'Pengembangan Bakat','Ekstrakurikuler Pilihan','Menyalurkan minat dan bakat siswa melalui kegiatan Musik Qasidah, Kerajinan Kreasiku (Kelas 3-5), Pramuka (Kelas 4-6), dan Polisi Cilik / Pocil (Kelas 4-6).',3);
/*!40000 ALTER TABLE `program` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `siswa`
--

DROP TABLE IF EXISTS `siswa`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `siswa` (
  `id_siswa` int NOT NULL AUTO_INCREMENT,
  `nisn` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_kelamin` enum('L','P') COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `id_kelas` int DEFAULT NULL,
  `id_wali` int DEFAULT NULL,
  PRIMARY KEY (`id_siswa`),
  UNIQUE KEY `nisn` (`nisn`),
  KEY `fk_siswa_kelas` (`id_kelas`),
  KEY `fk_siswa_wali` (`id_wali`),
  CONSTRAINT `fk_siswa_kelas` FOREIGN KEY (`id_kelas`) REFERENCES `kelas` (`id_kelas`) ON DELETE SET NULL,
  CONSTRAINT `fk_siswa_wali` FOREIGN KEY (`id_wali`) REFERENCES `users` (`id_user`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `siswa`
--

LOCK TABLES `siswa` WRITE;
/*!40000 ALTER TABLE `siswa` DISABLE KEYS */;
INSERT INTO `siswa` VALUES (1,'3198109492','Adiba Naomi Zahira','P','2019-05-12',1,NULL),(2,'3200933349','Febrian Maulana Hidayat','L','2020-02-18',1,NULL),(3,'3184312725','Abidzar Azka Alfarizi','L','2018-07-10',2,NULL),(4,'0155483144','Ajeng Dewi Kartika','P','2017-04-21',3,NULL),(5,'3158381693','Ahmad Hoirul Anom','L','2016-09-03',4,NULL),(6,'3155653338','Asyifa Nur Fadilah','P','2015-11-15',5,NULL),(7,'3144454854','Ahnaf Hafidz Alwafi','L','2014-08-22',6,NULL);
/*!40000 ALTER TABLE `siswa` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id_user` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'admin',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'admin','$2y$10$pf0XQmAbI2q7NvrjvTg3V.hRgX..Kb9uPbXKtUEx4S5cXhpcBZkQO','Rina Mutmainnah.JS, S.Kom.','admin','2026-12-14 02:05:05'),(5,'gue','$2y$10$T7750eG2EL4hgnwCFwD0DOMZBP76D0C7rvg5kX2EHOgOiuxo3fITu','gwej','admin','2026-12-20 11:52:26');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-20 19:41:17
