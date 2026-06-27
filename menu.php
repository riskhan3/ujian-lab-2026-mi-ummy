<?php
if(session_status() === PHP_SESSION_NONE) {
    session_start();
}
if(!isset($_SESSION['login_user'])){
    header("Location: login.php");
    exit();
}
?>
<div class="menu">
    <a href="home.php">Home</a>
    <a href="tampil_user.php">Data Pengguna</a>
    <a href="tampil_jabatan.php">Data Jabatan</a>
    <a href="tampil_karyawan.php">Data Karyawan</a>
    <a href="tampil_transaksi.php">Transaksi Penggajian</a>
    <a href="laporan.php">Laporan</a>
    <a href="logout.php" style="float:right; background-color: #dc3545;">Logout</a>
</div>
