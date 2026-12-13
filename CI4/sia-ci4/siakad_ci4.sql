CREATE DATABASE IF NOT EXISTS siakad_ci4;
USE siakad_ci4;

CREATE TABLE IF NOT EXISTS mahasiswa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nim VARCHAR(20) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    prodi VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS dosen (
    NIDN VARCHAR(10) PRIMARY KEY,
    nama_dosen VARCHAR(20) NOT NULL,
    prodi VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS matakuliah (
    kode VARCHAR(10) PRIMARY KEY,
    nama_matkul VARCHAR(20) NOT NULL,
    sks VARCHAR(10) NOT NULL
);

INSERT IGNORE INTO mahasiswa (id, nim, nama, prodi) VALUES
(1, '23001', 'Andi', 'Sistem Informasi'),
(2, '23002', 'Budi', 'Sistem Informasi'),
(3, '23003', 'Citra', 'Manajemen Informatika');

INSERT IGNORE INTO dosen (NIDN, nama_dosen, prodi) VALUES
('012345', 'Dr. Ahmad', 'Sistem informasi'),
('062', 'SINDHU FAHREZI A.', 'Sistem Informasi'),
('067890', 'Rina, M.Kom.', 'Sistem Informasi');

INSERT IGNORE INTO matakuliah (kode, nama_matkul, sks) VALUES
('SI101', 'Pemrograman Web', '3'),
('SI102', 'Sistem Informasi', '3'),
('SI103', 'Basis Data', '3');
