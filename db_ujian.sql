CREATE DATABASE IF NOT EXISTS db_ujianlab_antigravity_123;
USE db_ujianlab_antigravity_123;

CREATE TABLE tbl_user_antigravity (
    Id_user VARCHAR(11) PRIMARY KEY,
    Username VARCHAR(50),
    Password VARCHAR(50),
    Hak_akses VARCHAR(20)
);

CREATE TABLE tbl_jabatan_antigravity (
    Id_jabatan VARCHAR(11) PRIMARY KEY,
    Nama_jabatan VARCHAR(50),
    Gaji_pokok INT,
    Tunjangan_jabatan INT
);

CREATE TABLE tbl_karyawan_antigravity (
    Id_karyawan VARCHAR(11) PRIMARY KEY,
    Nama_karyawan VARCHAR(100),
    Tempat_lahir VARCHAR(50),
    Tanggal_lahir DATE,
    Jenis_kelamin ENUM('L', 'P'),
    Agama VARCHAR(20),
    Alamat TEXT,
    No_telp VARCHAR(15),
    Status VARCHAR(20),
    Jumlah_anak INT,
    Id_jabatan VARCHAR(11)
);

CREATE TABLE tbl_transaksi_antigravity (
    Id_transaksi VARCHAR(11) PRIMARY KEY,
    Tanggal_transaksi DATE,
    Id_karyawan VARCHAR(11),
    Tunjangan_anak INT,
    Bpjs INT,
    Total INT
);

-- Insert default admin user
INSERT INTO tbl_user_antigravity (Id_user, Username, Password, Hak_akses) VALUES ('USR-01', 'admin', 'admin', 'Administrator');
