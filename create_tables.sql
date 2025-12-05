-- Membuat tabel admins jika belum ada
CREATE TABLE IF NOT EXISTS `admins` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `nama` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL UNIQUE,
  `password` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'admin',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `last_login` timestamp NULL,
  `created_at` timestamp NULL,
  `updated_at` timestamp NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuat tabel pengumuman jika belum ada
CREATE TABLE IF NOT EXISTS `pengumuman` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `judul` varchar(255) NOT NULL,
  `isi` longtext NOT NULL,
  `kategori` enum('berita','pengumuman','info') NOT NULL DEFAULT 'pengumuman',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_by` bigint unsigned,
  `tanggal_mulai` date,
  `tanggal_selesai` date,
  `created_at` timestamp NULL,
  `updated_at` timestamp NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert admin default jika tabel kosong
INSERT IGNORE INTO `admins` (`id`, `nama`, `email`, `password`, `role`, `is_active`, `created_at`, `updated_at`) 
VALUES 
  (1, 'Admin Utama', 'admin@pendma.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.sQvfm3p4m', 'admin', 1, NOW(), NOW()),
  (2, 'Moderator', 'moderator@pendma.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.sQvfm3p4m', 'moderator', 1, NOW(), NOW());

-- Insert pengumuman default
INSERT IGNORE INTO `pengumuman` (`id`, `judul`, `isi`, `kategori`, `is_active`, `created_by`, `tanggal_mulai`, `tanggal_selesai`, `created_at`, `updated_at`)
VALUES
  (1, 'Pengumuman Penting', 'Ini adalah pengumuman penting untuk semua siswa dan orang tua.', 'pengumuman', 1, 1, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 30 DAY), NOW(), NOW()),
  (2, 'Berita Terbaru', 'Berita terbaru mengenai perkembangan sekolah dan prestasi siswa.', 'berita', 1, 1, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 30 DAY), NOW(), NOW()),
  (3, 'Informasi Ujian', 'Jadwal ujian telah ditetapkan untuk tahun akademik ini.', 'info', 1, 1, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 30 DAY), NOW(), NOW());
