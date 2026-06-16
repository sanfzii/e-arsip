-- =====================================================
-- Database: earsip_mahasiswa
-- MariaDB 10.5+
-- Character Set: utf8mb4
-- Collation: utf8mb4_unicode_ci
-- =====================================================

CREATE DATABASE IF NOT EXISTS earsip_mahasiswa
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE earsip_mahasiswa;

-- -----------------------------------------------------
-- Table: users
-- Stores the single admin account
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id INT(11) NOT NULL AUTO_INCREMENT,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- Table: documents
-- Stores all uploaded documents
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS documents (
    id INT(11) NOT NULL AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    category ENUM('Modul Kuliah', 'Materi Praktikum', 'Surat Kampus', 'Tugas', 'Laporan') NOT NULL,
    filename VARCHAR(255) NOT NULL,
    filepath VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- Seed Data: Default Admin
-- Email   : admin@earsip.test
-- Password: admin123
-- -----------------------------------------------------
INSERT INTO users (nama, email, password) VALUES
('Administrator', 'admin@earsip.test', 'admin123');
