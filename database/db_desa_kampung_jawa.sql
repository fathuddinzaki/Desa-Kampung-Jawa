-- --------------------------------------------------------
-- Host: 127.0.0.1
-- Waktu pembuatan: 2026
-- Versi server: 10.4.32-MariaDB
-- PHP Version: 8.0.30
-- --------------------------------------------------------

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- --------------------------------------------------------
-- Database: `db_desa_kampung_jawa`
-- --------------------------------------------------------
CREATE DATABASE IF NOT EXISTS `db_desa_kampung_jawa` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `db_desa_kampung_jawa`;

-- --------------------------------------------------------
-- Tabel: `users`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nik` varchar(20) NOT NULL,
  `no_kk` varchar(20) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `no_telepon` varchar(15) NOT NULL,
  `alamat` text NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','masyarakat') NOT NULL DEFAULT 'masyarakat',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `nik` (`nik`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Insert Admin Default
INSERT INTO `users` (`id`, `nik`, `no_kk`, `nama_lengkap`, `email`, `no_telepon`, `alamat`, `password`, `role`) VALUES
(1, '1871010101010001', '1871010101010001', 'Admin Desa Kampung Jawa', 'admin@kampungjawa.com', '081234567890', 'Kantor Desa Kampung Jawa, Kecamatan Pesisir Tengah, Kabupaten Pesisir Barat', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- --------------------------------------------------------
-- Tabel: `penduduk`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `penduduk`;
CREATE TABLE `penduduk` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nik` varchar(20) NOT NULL,
  `no_kk` varchar(20) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `tempat_lahir` varchar(50) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL,
  `agama` varchar(20) NOT NULL,
  `pekerjaan` varchar(50) NOT NULL,
  `alamat` text NOT NULL,
  `no_telepon` varchar(15) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `nik` (`nik`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Tabel: `profil_desa`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `profil_desa`;
CREATE TABLE `profil_desa` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_desa` varchar(100) NOT NULL,
  `kecamatan` varchar(100) NOT NULL,
  `kabupaten` varchar(100) NOT NULL,
  `provinsi` varchar(100) NOT NULL,
  `kode_pos` varchar(10) NOT NULL,
  `alamat` text NOT NULL,
  `no_telepon` varchar(15) NOT NULL,
  `email` varchar(100) NOT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `deskripsi` text NOT NULL,
  `visi` text DEFAULT NULL,
  `misi` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Insert Default Profile
INSERT INTO `profil_desa` (`id`, `nama_desa`, `kecamatan`, `kabupaten`, `provinsi`, `kode_pos`, `alamat`, `no_telepon`, `email`, `logo`, `deskripsi`, `visi`, `misi`) VALUES
(1, 'Desa Kampung Jawa', 'Pesisir Tengah', 'Pesisir Barat', 'Lampung', '34874', 'Jl. Raya Kampung Jawa No. 1, Kecamatan Pesisir Tengah', '085764915036', 'desa@kampungjawa.com', NULL, 'Desa Kampung Jawa adalah desa yang terletak di Kecamatan Pesisir Tengah, Kabupaten Pesisir Barat, Provinsi Lampung. Desa ini memiliki potensi besar dalam bidang pertanian, perkebunan, dan pariwisata.', 'Mewujudkan Desa Kampung Jawa yang mandiri, sejahtera, dan berbudaya.', '1. Meningkatkan kualitas pelayanan publik\n2. Mengembangkan potensi desa\n3. Meningkatkan kesejahteraan masyarakat');

-- --------------------------------------------------------
-- Tabel: `jenis_surat`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `jenis_surat`;
CREATE TABLE `jenis_surat` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(50) NOT NULL,
  `kode` varchar(10) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `kode` (`kode`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Insert Jenis Surat
INSERT INTO `jenis_surat` (`id`, `nama`, `kode`, `deskripsi`) VALUES
(1, 'Surat Keterangan Domisili', 'SKD', 'Surat keterangan tempat tinggal/domisili'),
(2, 'Surat Pengantar KTP/KK', 'SPK', 'Surat pengantar untuk pembuatan KTP/KK'),
(3, 'Surat Keterangan Usaha', 'SKU', 'Surat keterangan untuk usaha'),
(4, 'Surat Keterangan Tidak Mampu', 'SKTM', 'Surat keterangan tidak mampu');

-- --------------------------------------------------------
-- Tabel: `permohonan`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `permohonan`;
CREATE TABLE `permohonan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `no_permohonan` varchar(50) NOT NULL,
  `user_id` int(11) NOT NULL,
  `jenis_surat_id` int(11) NOT NULL,
  `status` enum('Menunggu Verifikasi','Diproses','Disetujui','Ditolak','Selesai') NOT NULL DEFAULT 'Menunggu Verifikasi',
  `alasan_penolakan` text DEFAULT NULL,
  `tanggal_pengajuan` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `no_permohonan` (`no_permohonan`),
  KEY `user_id` (`user_id`),
  KEY `jenis_surat_id` (`jenis_surat_id`),
  CONSTRAINT `permohonan_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `permohonan_ibfk_2` FOREIGN KEY (`jenis_surat_id`) REFERENCES `jenis_surat` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Tabel: `detail_permohonan`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `detail_permohonan`;
CREATE TABLE `detail_permohonan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `permohonan_id` int(11) NOT NULL,
  `nik` varchar(20) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `tempat_lahir` varchar(50) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL,
  `agama` varchar(20) NOT NULL,
  `pekerjaan` varchar(50) NOT NULL,
  `alamat` text NOT NULL,
  `no_telepon` varchar(15) NOT NULL,
  `data_tambahan` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `permohonan_id` (`permohonan_id`),
  CONSTRAINT `detail_permohonan_ibfk_1` FOREIGN KEY (`permohonan_id`) REFERENCES `permohonan` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Tabel: `dokumen_pendukung`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `dokumen_pendukung`;
CREATE TABLE `dokumen_pendukung` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `permohonan_id` int(11) NOT NULL,
  `nama_file` varchar(255) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `tipe_file` varchar(50) NOT NULL,
  `ukuran_file` int(11) NOT NULL,
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `permohonan_id` (`permohonan_id`),
  CONSTRAINT `dokumen_pendukung_ibfk_1` FOREIGN KEY (`permohonan_id`) REFERENCES `permohonan` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Tabel: `surat_terbit`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `surat_terbit`;
CREATE TABLE `surat_terbit` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `permohonan_id` int(11) NOT NULL,
  `no_surat` varchar(50) NOT NULL,
  `tanggal_terbit` date NOT NULL,
  `penandatangan` varchar(100) NOT NULL,
  `jabatan` varchar(100) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `no_surat` (`no_surat`),
  KEY `permohonan_id` (`permohonan_id`),
  CONSTRAINT `surat_terbit_ibfk_1` FOREIGN KEY (`permohonan_id`) REFERENCES `permohonan` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Tabel: `berita`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `berita`;
CREATE TABLE `berita` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `judul` varchar(200) NOT NULL,
  `slug` varchar(200) NOT NULL,
  `isi` longtext NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `penulis` varchar(100) NOT NULL,
  `tanggal_publish` date NOT NULL,
  `status` enum('draft','publish') NOT NULL DEFAULT 'draft',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `berita_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Insert Default Berita
INSERT INTO `berita` (`id`, `user_id`, `judul`, `slug`, `isi`, `gambar`, `penulis`, `tanggal_publish`, `status`) VALUES
(1, 1, 'Layanan Administrasi Surat Digital Pekon Kampung Jawa Resmi Beroperasi', 'layanan-administrasi-surat-digital-pekon-kampung-jawa-resmi-beroperasi', '<p>Pemerintah Pekon Kampung Jawa resmi meluncurkan portal pelayanan administrasi surat secara daring. Langkah ini diambil untuk memberikan kemudahan, kecepatan, dan kenyamanan bagi seluruh warga masyarakat yang membutuhkan layanan surat pengantar, surat domisili, surat keterangan usaha, dan permohonan administrasi lainnya secara praktis tanpa harus antre berlama-lama di balai pekon.</p><p>Kepala Pekon Kampung Jawa menyampaikan bahwa transformasi digital ini merupakan wujud keterbukaan dan komitmen pelayanan prima aparatur desa kepada warga.</p>', 'berita_1.jpg', 'Admin Desa', '2026-08-20', 'publish'),
(2, 1, 'Penyaluran Bantuan Langsung Tunai (BLT) Dana Desa Berjalan Lancar', 'penyaluran-bantuan-langsung-tunai-blt-dana-desa-berjalan-lancar', '<p>Pemerintah Pekon Kampung Jawa telah menyalurkan Bantuan Langsung Tunai (BLT) Dana Desa kepada keluarga penerima manfaat. Penyaluran bantuan berlangsung secara tertib dan transparan di Balai Pekon dengan pendampingan langsung dari perangkat desa dan pendamping pekon.</p><p>Diharapkan bantuan ini dapat membantu meringankan kebutuhan pokok serta mendorong perputaran ekonomi keluarga di desa.</p>', 'berita_2.jpg', 'Admin Desa', '2026-08-18', 'publish'),
(3, 1, 'Warga Pekon Kampung Jawa Gelar Gotong Royong Kebersihan Lingkungan', 'warga-pekon-kampung-jawa-gelar-gotong-royong-kebersihan-lingkungan', '<p>Dalam rangka menjaga keasrian dan kebersihan lingkungan, warga bersama seluruh aparatur Pekon Kampung Jawa melaksanakan kegiatan kerja bakti gotong royong massal. Kegiatan difokuskan pada pembersihan saluran air, pemangkasan dahan pohon di sepanjang jalan utama desa, serta perapian area fasilitas umum.</p>', 'berita_3.jpg', 'Admin Desa', '2026-08-15', 'publish'),
(4, 1, 'Musyawarah Perencanaan Pembangunan Pekon (Musrenbangdes) Sukses Dilaksanakan', 'musyawarah-perencanaan-pembangunan-pekon-musrenbangdes-sukses-dilaksanakan', '<p>Musrenbangdes Pekon Kampung Jawa telah sukses diselenggarakan dengan melibatkan perwakilan tokoh masyarakat, pemuda, kader kesehatan, dan lembaga desa. Fokus utama pembahasan mencakup rencana pembangunan infrastruktur pertanian, pemberdayaan ekonomi UMKM, dan peningkatan sarana posyandu.</p>', 'berita_4.jpg', 'Admin Desa', '2026-08-10', 'publish'),
(5, 1, 'Pelayanan Posyandu Balita dan Lansia Terpadu Pekon Kampung Jawa', 'pelayanan-posyandu-balita-dan-lansia-terpadu-pekon-kampung-jawa', '<p>Kegiatan posyandu terpadu rutin dilaksanakan di Balai Pekon Kampung Jawa bekerjasama dengan Puskesmas setempat. Layanan meliputi pemeriksaan tumbuh kembang balita, imunisasi dasar, penyuluhan gizi seimbang, serta pemeriksaan tensi dan gula darah gratis untuk warga lansia.</p>', 'berita_5.jpg', 'Admin Desa', '2026-08-05', 'publish');

-- --------------------------------------------------------
-- Tabel: `pengumuman`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `pengumuman`;
CREATE TABLE `pengumuman` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `judul` varchar(200) NOT NULL,
  `isi` text NOT NULL,
  `tanggal` date NOT NULL,
  `status` enum('aktif','tidak_aktif') NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Insert Default Pengumuman
INSERT INTO `pengumuman` (`id`, `judul`, `isi`, `tanggal`, `status`) VALUES
(1, 'Jadwal Pelayanan Administrasi Selama Hari Kerja', 'Diberitahukan kepada seluruh warga Pekon Kampung Jawa, bahwa jam pelayanan kantor Balai Pekon buka setiap hari Senin - Jumat pukul 08.00 - 15.30 WIB. Untuk layanan surat online dapat diakses 24 jam setiap hari melalui portal website ini.', '2026-08-25', 'aktif'),
(2, 'Pelaksanaan Posyandu Balita & Lansia Rutin Pekon', 'Kegiatan posyandu rutin bulan ini akan diadakan pada hari Rabu di Balai Dusun. Diharapkan para ibu yang memiliki balita dan para lansia dapat hadir tepat waktu mulai pukul 08.30 WIB.', '2026-08-22', 'aktif');

-- --------------------------------------------------------
-- Tabel: `galeri`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `galeri`;
CREATE TABLE `galeri` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `judul` varchar(200) NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `tanggal` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Insert Default Galeri
INSERT INTO `galeri` (`id`, `judul`, `gambar`, `keterangan`, `tanggal`) VALUES
(1, 'Balai Pekon Kampung Jawa', 'galeri_1.jpg', 'Gedung pusat pemerintahan dan pelayanan administrasi masyarakat pekon.', '2026-08-20'),
(2, 'Rapat Koordinasi Aparatur Pemerintahan', 'galeri_2.jpg', 'Pertemuan koordinasi berkala aparatur pekon guna meningkatkan mutu layanan.', '2026-08-18'),
(3, 'Panorama Alam Bahari & Pertanian Pekon', 'galeri_3.jpg', 'Potensi keindahan alam pesisir dan bentang persawahan Pekon Kampung Jawa.', '2026-08-15'),
(4, 'Sentra Usaha & Kerajinan Warga', 'galeri_4.jpg', 'Aktivitas pemberdayaan ekonomi kreatif dan produk unggulan UMKM desa.', '2026-08-12'),
(5, 'Aksi Kerja Bakti & Kebersihan Pekon', 'galeri_5.jpg', 'Kebersamaan warga membersihkan lingkungan demi terciptanya desa yang sehat.', '2026-08-08'),
(6, 'Pos Pelayanan Terpadu & Posyandu Pekon', 'galeri_6.jpg', 'Layanan kesehatan berkala bagi balita, ibu hamil, dan lansia.', '2026-08-02');

COMMIT;