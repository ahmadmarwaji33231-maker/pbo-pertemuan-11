CREATE DATABASE IF NOT EXISTS sekolah
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE sekolah;

CREATE TABLE IF NOT EXISTS siswa (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nis VARCHAR(10) NOT NULL UNIQUE,
  nama VARCHAR(100) NOT NULL,
  nilai INT NOT NULL
);

INSERT INTO siswa (nis, nama, nilai) VALUES
  ('001', 'Marwaji', 88),
  ('002', 'Ihsan', 85),
  ('003', 'Ichvan', 90),
  ('004', 'Kevin', 82);