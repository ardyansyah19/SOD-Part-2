-- ============================================
-- Database: sod_festival
-- Sounds of Downtown 2026 - Registrasi & Tiket
-- Import file ini terlebih dahulu sebelum menjalankan aplikasi
-- ============================================

CREATE DATABASE IF NOT EXISTS sod_festival CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sod_festival;

CREATE TABLE IF NOT EXISTS peserta (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nik           VARCHAR(16)  NOT NULL,
    nama_lengkap  VARCHAR(100) NOT NULL,
    email         VARCHAR(100) NOT NULL,
    hari          ENUM('DAY 1', 'DAY 2') NOT NULL,
    tanggal_hari  VARCHAR(20)  NOT NULL,
    kode_tiket    VARCHAR(20)  NOT NULL,
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_nik (nik),
    UNIQUE KEY uniq_kode_tiket (kode_tiket)
) ENGINE=InnoDB;
