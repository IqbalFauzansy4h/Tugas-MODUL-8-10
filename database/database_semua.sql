-- perpuskotamadiun
CREATE DATABASE perpuskotamadiun;
USE perpuskotamadiun;

CREATE TABLE anggota (
    no_anggota     VARCHAR(20) PRIMARY KEY,
    nama           VARCHAR(50),
    alamat         VARCHAR(100),
    no_hp          VARCHAR(15)
);

INSERT INTO anggota VALUES
('PM001', 'Budi Santoso', 'Jl. Pahlawan No. 10, Madiun', '081234567801'),
('PM002', 'Siti Aminah', 'Jl. Panglima Sudirman No. 5, Madiun', '081234567802'),
('PM003', 'Andi Pratama', 'Jl. Diponegoro No. 22, Madiun', '081234567803');

-- servicesmotor
CREATE DATABASE servicesmotor;
USE servicesmotor;

CREATE TABLE service (
    no_service     VARCHAR(20) PRIMARY KEY,
    nama_pelanggan VARCHAR(50),
    plat_nomor     VARCHAR(15),
    jenis_service  VARCHAR(100)
);

INSERT INTO service VALUES
('SM001', 'Budi Santoso', 'AE 1234 AB', 'Ganti oli'),
('SM002', 'Siti Aminah', 'AE 5678 CD', 'Servis rutin'),
('SM003', 'Andi Pratama', 'AE 9012 EF', 'Ganti kampas rem');

-- kliniksehat
CREATE DATABASE kliniksehat;
USE kliniksehat;

CREATE TABLE pasien (
    no_pasien      VARCHAR(20) PRIMARY KEY,
    nama           VARCHAR(50),
    alamat         VARCHAR(100),
    keluhan        VARCHAR(100)
);

INSERT INTO pasien VALUES
('KS001', 'Budi Santoso', 'Jl. Pahlawan No. 10, Madiun', 'Demam'),
('KS002', 'Siti Aminah', 'Jl. Diponegoro No. 22, Madiun', 'Batuk pilek'),
('KS003', 'Andi Pratama', 'Jl. Panglima Sudirman No. 5, Madiun', 'Sakit kepala');

