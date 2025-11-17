-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 17, 2025 at 12:08 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `cv_than`
--

-- --------------------------------------------------------

--
-- Table structure for table `biodata`
--

CREATE TABLE `biodata` (
  `id` bigint UNSIGNED NOT NULL,
  `nama_lengkap` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jabatan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi_singkat` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `tempat_lahir` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telepon` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `link_foto` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `biodata`
--

INSERT INTO `biodata` (`id`, `nama_lengkap`, `jabatan`, `deskripsi_singkat`, `tempat_lahir`, `tanggal_lahir`, `email`, `telepon`, `alamat`, `link_foto`, `created_at`, `updated_at`) VALUES
(1, 'Thania Rizkita', 'Mahasiswa Teknik Informatika | Web Developer', 'Mahasiswa aktif Program Studi Teknik Informatika di Universitas Muhammadiyah Sukabumi, memiliki minat besar dalam pengembangan teknologi informasi, pemrograman, dan sistem jaringan. Berpengalaman dalam organisasi kemahasiswaan dengan kemampuan komunikasi, kepemimpinan, dan manajemen kegiatan yang baik. Terbiasa bekerja dalam tim serta berorientasi pada hasil dan inovasi.', 'Sukabumi', '2004-12-12', 'thaniarizkita123@gmail.com', '+62 898-9298-565', 'Sukabumi, Jawa Barat', 'profile.jpg', '2025-11-14 05:24:20', '2025-11-14 05:24:20');

-- --------------------------------------------------------

--
-- Table structure for table `keahlian`
--

CREATE TABLE `keahlian` (
  `id` bigint UNSIGNED NOT NULL,
  `nama_skill` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `level` int DEFAULT NULL,
  `kategori` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `keahlian`
--

INSERT INTO `keahlian` (`id`, `nama_skill`, `level`, `kategori`, `created_at`, `updated_at`) VALUES
(1, 'PHP (Laravel)', 85, 'Programming', '2025-11-14 05:24:20', '2025-11-14 05:24:20'),
(2, 'Bootstrap & Responsive Design', 90, 'Programming', '2025-11-14 05:24:20', '2025-11-14 05:24:20'),
(3, 'MySQL/Database', 80, 'Programming', '2025-11-14 05:24:20', '2025-11-14 05:24:20'),
(4, 'JavaScript (ES6+)', 85, 'Programming', '2025-11-16 17:03:07', '2025-11-16 17:03:07'),
(5, 'UI/UX Design (Figma)', 75, 'Programming', '2025-11-16 17:03:07', '2025-11-16 17:03:07');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(5, '2025_11_14_120605_create_biodatas_table', 1),
(6, '2025_11_14_120623_create_pendidikans_table', 1),
(7, '2025_11_14_120632_create_pengalamen_table', 1),
(8, '2025_11_14_120644_create_keahlian_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `pendidikan`
--

CREATE TABLE `pendidikan` (
  `id` bigint UNSIGNED NOT NULL,
  `tahun` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `institusi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jurusan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pendidikan`
--

INSERT INTO `pendidikan` (`id`, `tahun`, `institusi`, `jurusan`, `deskripsi`, `created_at`, `updated_at`) VALUES
(1, '2023 – Sekarang', 'Universitas Muhammadiyah Sukabumi', 'Program Studi Teknik Informatika (S1)', 'Fokus pada pemrograman backend dan pengembangan sistem informasi berbasis web.', '2025-11-14 05:24:20', '2025-11-14 05:24:20'),
(2, '2020 – 2023', 'SMA Negeri 4 Sukabumi', 'Jurusan Ilmu Pengetahuan Alam (IPA)', 'Penguatan dasar sains dan matematika.', '2025-11-14 05:24:20', '2025-11-14 05:24:20');

-- --------------------------------------------------------

--
-- Table structure for table `pengalaman`
--

CREATE TABLE `pengalaman` (
  `id` bigint UNSIGNED NOT NULL,
  `periode` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `organisasi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jabatan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tugas_utama` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pengalaman`
--

INSERT INTO `pengalaman` (`id`, `periode`, `organisasi`, `jabatan`, `tugas_utama`, `created_at`, `updated_at`) VALUES
(1, '2025 – 2026', 'Badan Eksekutif Mahasiswa (BEM) FST', 'Sekretaris Umum', 'Mengelola seluruh aktivitas administratif organisasi, mulai dari penyusunan surat, pencatatan notulen rapat, hingga pengarsipan dokumen penting.', '2025-11-14 05:24:20', '2025-11-14 05:24:20'),
(2, '2024 – 2025', 'Himpunan Mahasiswa Informatika (HMIF)', 'Departemen Hubungan Masyarakat Eksternal', 'Membangun, menjaga, dan mengembangkan hubungan baik antara organisasi dan pihak luar seperti lembaga, komunitas, maupun publik umum', '2025-11-14 05:24:20', '2025-11-14 05:24:20'),
(3, '2024', 'Masa Orientasi Teknik Informatika (MOTIF)', 'Divisi Tata Tertib', 'Mengatur ketertiban peserta, memastikan seluruh rangkaian kegiatan berjalan sesuai aturan, serta berkoordinasi dengan panitia lain untuk menjaga kelancaran acara orientasi.', '2025-11-16 16:17:17', '2025-11-16 16:17:17');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `biodata`
--
ALTER TABLE `biodata`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `biodata_email_unique` (`email`);

--
-- Indexes for table `keahlian`
--
ALTER TABLE `keahlian`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pendidikan`
--
ALTER TABLE `pendidikan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pengalaman`
--
ALTER TABLE `pengalaman`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `biodata`
--
ALTER TABLE `biodata`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `keahlian`
--
ALTER TABLE `keahlian`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `pendidikan`
--
ALTER TABLE `pendidikan`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `pengalaman`
--
ALTER TABLE `pengalaman`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
