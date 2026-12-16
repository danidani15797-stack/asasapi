CREATE DATABASE IF NOT EXISTS db_api22 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_api22;

CREATE TABLE IF NOT EXISTS books (
  id INT PRIMARY KEY AUTO_INCREMENT,
  kode_buku VARCHAR(20) NOT NULL UNIQUE,
  judul VARCHAR(150) NOT NULL,
  penulis VARCHAR(100) NOT NULL,
  kategori VARCHAR(50) NOT NULL,
  tahun_terbit YEAR NOT NULL,
  penerbit VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS admins (
  id INT PRIMARY KEY AUTO_INCREMENT,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

-- Akun default: admin / password
INSERT INTO admins(username,password) VALUES ('admin','$2y$12$0LP5W9iLUdCe/sm1Lo3LU.6cPcIyG1fnZ/fuaPGlwUecRVeCRHM4e')
ON DUPLICATE KEY UPDATE username=VALUES(username);

INSERT INTO books(kode_buku,judul,penulis,kategori,tahun_terbit,penerbit) VALUES
('BK001','Laskar Pelangi','Andrea Hirata','Novel',2005,'Bentang Pustaka'),
('BK002','Bumi Manusia','Pramoedya Ananta Toer','Novel',1980,'Hasta Mitra'),
('BK003','Filosofi Teras','Henry Manampiring','Pengembangan Diri',2018,'Kompas'),
('BK004','Pulang','Tere Liye','Novel',2015,'Republika'),
('BK005','Atomic Habits','James Clear','Pengembangan Diri',2018,'Avery'),
('BK006','Laut Bercerita','Leila S. Chudori','Novel',2017,'Kepustakaan Populer Gramedia'),
('BK007','Sejarah Indonesia Modern','M.C. Ricklefs','Sejarah',2008,'Gadjah Mada University Press'),
('BK008','Negeri 5 Menara','Ahmad Fuadi','Novel',2009,'Gramedia Pustaka Utama'),
('BK009','Sapiens','Yuval Noah Harari','Sejarah',2011,'Harvill Secker'),
('BK010','Matematika Diskrit','Rinaldi Munir','Pendidikan',2010,'Informatika Bandung')
ON DUPLICATE KEY UPDATE kode_buku=VALUES(kode_buku);
