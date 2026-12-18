-- ============================================================
--  Database E-Voting Pemilihan Ketua Organisasi
--  Impor lewat phpMyAdmin atau: mysql -u root -p < database/db_evoting.sql
-- ============================================================
CREATE DATABASE IF NOT EXISTS db_evoting
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_evoting;

CREATE TABLE IF NOT EXISTS users (
  id                INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nim_atau_username VARCHAR(50)  NOT NULL,
  nama_lengkap      VARCHAR(100) NOT NULL,
  password          VARCHAR(255) NOT NULL,
  role              ENUM('admin','pemilih') NOT NULL DEFAULT 'pemilih',
  status_pilih      TINYINT(1)   NOT NULL DEFAULT 0,
  created_at        DATETIME     NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_nim_username (nim_atau_username)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS kandidat (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nomor_urut  INT UNSIGNED NOT NULL,
  nama_ketua  VARCHAR(100) NOT NULL,
  nama_wakil  VARCHAR(100) NOT NULL,
  visi        TEXT NOT NULL,
  misi        TEXT NOT NULL,
  foto        VARCHAR(255) NULL,
  created_at  DATETIME NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_nomor_urut (nomor_urut)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS votes (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id     INT UNSIGNED NOT NULL,
  kandidat_id INT UNSIGNED NOT NULL,
  waktu_pilih DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_user_vote (user_id),            -- anti double vote di level database
  KEY idx_kandidat (kandidat_id),
  CONSTRAINT fk_votes_user
    FOREIGN KEY (user_id) REFERENCES users(id)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_votes_kandidat
    FOREIGN KEY (kandidat_id) REFERENCES kandidat(id)
    ON DELETE RESTRICT ON UPDATE CASCADE        -- kandidat yang sudah punya suara tidak bisa dihapus
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS pengaturan_voting (
  id               INT UNSIGNED NOT NULL AUTO_INCREMENT,
  judul_pemilihan  VARCHAR(150) NOT NULL,
  waktu_mulai      DATETIME NULL,
  waktu_selesai    DATETIME NULL,
  status_aktif     ENUM('aktif','nonaktif') NOT NULL DEFAULT 'nonaktif',
  PRIMARY KEY (id)
) ENGINE=InnoDB;

-- Data awal -------------------------------------------------
INSERT INTO pengaturan_voting (judul_pemilihan, waktu_mulai, waktu_selesai, status_aktif)
SELECT 'Pemilihan Ketua Organisasi', NULL, NULL, 'nonaktif'
WHERE NOT EXISTS (SELECT 1 FROM pengaturan_voting);

-- Akun admin awal: admin / admin123  (segera ganti setelah login pertama)
INSERT IGNORE INTO users (nim_atau_username, nama_lengkap, password, role, status_pilih)
VALUES ('admin', 'Administrator', '$2y$10$MZj4WJtKd50W52LzSyHDAuXNTpepGwa/4vF.Uid8gzmgoiLUHFbUG', 'admin', 0);
