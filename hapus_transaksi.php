<?php
session_start();
include 'koneksi.php';
if(!isset($_SESSION['login_user'])){
    header("Location: login.php");
    exit();
}

if(isset($_GET['id'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['id']);
    $sql = "DELETE FROM tbl_transaksi_antigravity WHERE Id_transaksi = '$id'";
    if(mysqli_query($koneksi, $sql)) {
        echo "<script>alert('Data berhasil dihapus!'); window.location='tampil_transaksi.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus data: " . mysqli_error($koneksi) . "'); window.location='tampil_transaksi.php';</script>";
    }
} else {
    header("Location: tampil_transaksi.php");
}
?>
