-- Ruang Materi · struktur database (MySQL)
-- Cara paling mudah: jalankan `php artisan migrate --seed`. File ini hanya dokumentasi / cadangan.
CREATE DATABASE IF NOT EXISTS ruang_materi CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ruang_materi;

CREATE TABLE users (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL UNIQUE,
  email_verified_at TIMESTAMP NULL,
  password VARCHAR(255) NOT NULL,
  role VARCHAR(20) NOT NULL DEFAULT 'guru',            -- admin | guru
  remember_token VARCHAR(100) NULL,
  created_at TIMESTAMP NULL, updated_at TIMESTAMP NULL
) ENGINE=InnoDB;

CREATE TABLE mata_pelajarans (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  kode VARCHAR(15) NOT NULL UNIQUE,
  nama VARCHAR(255) NOT NULL,
  deskripsi TEXT NULL,
  warna VARCHAR(7) NOT NULL DEFAULT '#0B5D63',
  created_at TIMESTAMP NULL, updated_at TIMESTAMP NULL
) ENGINE=InnoDB;

CREATE TABLE kategoris (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(255) NOT NULL UNIQUE,
  created_at TIMESTAMP NULL, updated_at TIMESTAMP NULL
) ENGINE=InnoDB;

CREATE TABLE materis (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id BIGINT UNSIGNED NOT NULL,
  mata_pelajaran_id BIGINT UNSIGNED NOT NULL,
  kategori_id BIGINT UNSIGNED NOT NULL,
  judul VARCHAR(255) NOT NULL,
  deskripsi TEXT NULL,
  kelas VARCHAR(20) NULL,
  file_path VARCHAR(255) NULL,
  file_nama VARCHAR(255) NULL,
  file_tipe VARCHAR(10) NULL,
  file_ukuran BIGINT UNSIGNED NOT NULL DEFAULT 0,
  sampul_path VARCHAR(255) NULL,
  jumlah_unduhan INT UNSIGNED NOT NULL DEFAULT 0,
  created_at TIMESTAMP NULL, updated_at TIMESTAMP NULL,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (mata_pelajaran_id) REFERENCES mata_pelajarans(id) ON DELETE RESTRICT,
  FOREIGN KEY (kategori_id) REFERENCES kategoris(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE unduhans (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  materi_id BIGINT UNSIGNED NOT NULL,
  ip VARCHAR(45) NULL,
  created_at TIMESTAMP NULL, updated_at TIMESTAMP NULL,
  FOREIGN KEY (materi_id) REFERENCES materis(id) ON DELETE CASCADE
) ENGINE=InnoDB;
