# Ujian Lab 2026 - Manajemen Informatika

Aplikasi Web Sistem Informasi Penggajian sederhana menggunakan **PHP Native** dan **MySQL**. Proyek ini dibuat untuk memenuhi Ujian Labor Bidang Teknis 2026, Program Studi Manajemen Informatika, Universitas Mahaputra Muhammad Yamin.

## 🚀 Fitur Aplikasi
- **Autentikasi**: Login Administrator
- **Kelola Master Data**: 
  - Data Pengguna
  - Data Jabatan
  - Data Karyawan
- **Transaksi Penggajian**: Form interaktif dengan kalkulasi instan menggunakan JavaScript (AJAX) untuk mengambil data dari *database* secara langsung.
- **Laporan & Cetak**: Rekapitulasi transaksi bulanan dengan fitur Filter Bulan dan Cetak Laporan (Print Layout).

## 🛠️ Teknologi yang Digunakan
- **Backend**: PHP Native (mysqli prosedural)
- **Database**: MySQL
- **Frontend**: HTML, Vanilla CSS, Vanilla JavaScript (Fetch API)

## 📦 Cara Instalasi & Menjalankan
1. Pastikan Anda telah menginstal **XAMPP** atau server lokal lainnya.
2. *Clone* repositori ini ke dalam direktori `htdocs` Anda:
   ```bash
   git clone https://github.com/riskhan3/ujian-lab-2026-mi-ummy.git ujian_labor
   ```
3. Buka **phpMyAdmin** (`http://localhost/phpmyadmin`) dan *import* file `db_ujian.sql` yang ada di dalam *folder* utama ke MySQL (berkas SQL sudah memuat perintah `CREATE DATABASE`).
4. Akses aplikasi melalui *browser* Anda:
   ```text
   http://localhost/ujian_labor/login.php
   ```

## 🔐 Akun Default (Administrator)
- **Username**: `admin`
- **Password**: `admin`

## ✨ Catatan Pengembangan
Struktur kode dalam aplikasi ini disusun sedemikian rupa dengan menggabungkan HTML dan PHP murni, meniru standar pengerjaan natural pada level praktikum dasar, tanpa menggunakan arsitektur tingkat lanjut (*framework* / MVC).
