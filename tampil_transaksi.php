<?php
session_start();
include 'koneksi.php';
if(!isset($_SESSION['login_user'])){
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Riwayat Transaksi Penggajian</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>

<?php include 'menu.php'; ?>

<div class="container">
    <h2>Data Transaksi Penggajian</h2>
    <a href="tambah_transaksi.php" class="btn">Tambah Transaksi</a>
    
    <table>
        <tr>
            <th>ID Transaksi</th>
            <th>Tanggal</th>
            <th>Nama Karyawan</th>
            <th>Tunjangan Anak</th>
            <th>BPJS</th>
            <th>Total Pendapatan</th>
            <th>Aksi</th>
        </tr>
        <?php
        $sql = "SELECT t.*, k.Nama_karyawan FROM tbl_transaksi_antigravity t 
                LEFT JOIN tbl_karyawan_antigravity k ON t.Id_karyawan = k.Id_karyawan";
        $result = mysqli_query($koneksi, $sql);
        
        while($row = mysqli_fetch_array($result)) {
            echo "<tr>";
            echo "<td>".$row['Id_transaksi']."</td>";
            echo "<td>".$row['Tanggal_transaksi']."</td>";
            echo "<td>".$row['Nama_karyawan']."</td>";
            echo "<td>Rp ".number_format($row['Tunjangan_anak'], 0, ',', '.')."</td>";
            echo "<td>Rp ".number_format($row['Bpjs'], 0, ',', '.')."</td>";
            echo "<td>Rp ".number_format($row['Total'], 0, ',', '.')."</td>";
            echo "<td>
                <a href='hapus_transaksi.php?id=".$row['Id_transaksi']."' class='btn btn-danger' style='padding:5px 10px; font-size:12px;' onclick=\"return confirm('Yakin hapus data ini?')\">Hapus</a>
            </td>";
            echo "</tr>";
        }
        ?>
    </table>
</div>

</body>
</html>
