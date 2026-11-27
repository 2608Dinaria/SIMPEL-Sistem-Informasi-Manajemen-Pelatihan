-- Database: simpel_db

CREATE DATABASE IF NOT EXISTS `simpel_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `simpel_db`;

-- Table: Users (Admin & Peserta)
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `nama_lengkap` VARCHAR(100) NOT NULL,
    `nama_depan` VARCHAR(100) DEFAULT NULL,
    `nama_belakang` VARCHAR(100) DEFAULT NULL,
    `tempat_lahir` VARCHAR(100) DEFAULT NULL,
    `tanggal_lahir` DATE DEFAULT NULL,
    `agama` VARCHAR(50) DEFAULT NULL,
    `status_perkawinan` VARCHAR(20) DEFAULT NULL,
    `jenis_kelamin` ENUM('Laki-laki', 'Perempuan') DEFAULT NULL,
    `provinsi` VARCHAR(100) DEFAULT NULL,
    `kab_kota` VARCHAR(100) DEFAULT NULL,
    `alamat_lengkap` TEXT DEFAULT NULL,
    `email` VARCHAR(100) NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    `role` ENUM('admin', 'user') NOT NULL DEFAULT 'user',
    `no_hp` VARCHAR(20) DEFAULT NULL,
    `nik` VARCHAR(20) DEFAULT NULL,
    `no_ak1` VARCHAR(50) DEFAULT NULL,
    `status_ak1` ENUM('aktif', 'kedaluwarsa', 'tidak_aktif') DEFAULT 'tidak_aktif',
    `ak1_berlaku_sampai` DATE DEFAULT NULL,
    `foto` VARCHAR(255) DEFAULT 'default.png',
    `pas_foto_dok` VARCHAR(255) DEFAULT NULL,
    `scan_ktp_dok` VARCHAR(255) DEFAULT NULL,
    `scan_ijazah_dok` VARCHAR(255) DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table: Referensi Data AK 1 (Read-Only untuk validasi pendaftaran)
CREATE TABLE IF NOT EXISTS `ak1_reference` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `nik` VARCHAR(20) NOT NULL,
    `no_ak1` VARCHAR(50) NOT NULL,
    `status_ak1` ENUM('aktif', 'kedaluwarsa', 'tidak_aktif') DEFAULT 'tidak_aktif',
    `ak1_berlaku_sampai` DATE DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `nik` (`nik`),
    UNIQUE KEY `no_ak1` (`no_ak1`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table: Password Resets
CREATE TABLE IF NOT EXISTS `password_resets` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `email` VARCHAR(255) NOT NULL,
    `token` VARCHAR(255) NOT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_email` (`email`),
    KEY `idx_token` (`token`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table: Pelatihan
CREATE TABLE IF NOT EXISTS `pelatihan` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `nama_pelatihan` VARCHAR(200) NOT NULL,
    `deskripsi` TEXT DEFAULT NULL,
    `tgl_mulai` DATE NOT NULL,
    `tgl_selesai` DATE NOT NULL,
    `tgl_awal_pendaftaran` DATE DEFAULT NULL,
    `tgl_akhir_pendaftaran` DATE DEFAULT NULL,
    `lokasi` VARCHAR(100) DEFAULT NULL,
    `kuota` INT(11) NOT NULL,
    `status` ENUM('buka', 'tutup', 'selesai') DEFAULT 'buka',
    `metode` ENUM('online', 'offline', 'hybrid') NOT NULL DEFAULT 'offline',
    `harga` DECIMAL(15,2) DEFAULT 0.00 COMMENT '0 berarti Gratis',
    `gambar` VARCHAR(255) DEFAULT 'default_training.jpg',
    `nama_perusahaan` VARCHAR(200) DEFAULT NULL,
    `logo_perusahaan` VARCHAR(255) DEFAULT NULL,
    `nama_instruktur` VARCHAR(100) DEFAULT NULL,
    `nip_instruktur` VARCHAR(50) DEFAULT NULL,
    `no_sertifikat_awal` VARCHAR(100) DEFAULT NULL,
    `nama_pejabat_sertifikat` VARCHAR(100) DEFAULT NULL,
    `nip_pejabat_sertifikat` VARCHAR(100) DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table: Pendaftaran
CREATE TABLE IF NOT EXISTS `pendaftaran` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `user_id` INT(11) NOT NULL,
    `pelatihan_id` INT(11) NOT NULL,
    `pendidikan_terakhir` VARCHAR(50) DEFAULT NULL,
    `pekerjaan_sekarang` VARCHAR(100) DEFAULT NULL,
    `alasan_mengikuti` TEXT DEFAULT NULL,
    `pas_foto` VARCHAR(255) DEFAULT NULL,
    `scan_ktp` VARCHAR(255) DEFAULT NULL,
    `scan_ijazah` VARCHAR(255) DEFAULT NULL,
    `tgl_daftar` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `status_pendaftaran` ENUM('menunggu', 'diterima', 'ditolak', 'lulus', 'tidak_lulus') DEFAULT 'menunggu',
    PRIMARY KEY (`id`),
    KEY `user_id` (`user_id`),
    KEY `pelatihan_id` (`pelatihan_id`),
    CONSTRAINT `pendaftaran_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
    CONSTRAINT `pendaftaran_ibfk_2` FOREIGN KEY (`pelatihan_id`) REFERENCES `pelatihan` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table: Sertifikat
CREATE TABLE IF NOT EXISTS `sertifikat` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `pendaftaran_id` INT(11) NOT NULL,
    `no_sertifikat` VARCHAR(50) NOT NULL,
    `tgl_terbit` DATE NOT NULL,
    `nama_pejabat_sertifikat` VARCHAR(100) DEFAULT NULL,
    `nip_pejabat_sertifikat` VARCHAR(100) DEFAULT NULL,
    `signature_image` VARCHAR(255) DEFAULT NULL,
    `file_path` VARCHAR(255) DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `no_sertifikat` (`no_sertifikat`),
    KEY `pendaftaran_id` (`pendaftaran_id`),
    CONSTRAINT `sertifikat_ibfk_1` FOREIGN KEY (`pendaftaran_id`) REFERENCES `pendaftaran` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Insert Default Admin
-- Default login: admin@simpel.com / password (ubah segera setelah instalasi)
INSERT INTO `users` (`nama_lengkap`, `email`, `password`, `role`) VALUES
('Administrator', 'admin@simpel.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');
