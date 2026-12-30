-- Import lewat phpMyAdmin: tab Import > pilih file ini > Go
CREATE DATABASE IF NOT EXISTS unipma CHARACTER SET utf8mb4;
USE unipma;

CREATE TABLE IF NOT EXISTS mahasiswa (
  npm    VARCHAR(15) PRIMARY KEY,
  nama   VARCHAR(50) NOT NULL,
  alamat VARCHAR(100) NOT NULL,
  kelas  VARCHAR(10) NOT NULL
);
INSERT IGNORE INTO mahasiswa VALUES
 ('17123451','Agus Wijayanto','Jl. Kenangan','1A'),
 ('17123452','Cahya Hadi','Jl. Jalannya Kapan','1B'),
 ('17123453','Helmy Yahya','Jl. in aja dulu','1C');

CREATE TABLE IF NOT EXISTS anggota_perpus (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  alamat VARCHAR(100) NOT NULL,
  judul_buku VARCHAR(100) NOT NULL,
  tgl_pinjam DATE NOT NULL
);

CREATE TABLE IF NOT EXISTS servis_motor (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  plat_nomor VARCHAR(100) NOT NULL,
  jenis_motor VARCHAR(100) NOT NULL,
  keluhan VARCHAR(100) NOT NULL,
  tgl_servis DATE NOT NULL
);

CREATE TABLE IF NOT EXISTS pasien (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  alamat VARCHAR(100) NOT NULL,
  umur INT UNSIGNED NOT NULL,
  keluhan VARCHAR(100) NOT NULL,
  tgl_periksa DATE NOT NULL
);
