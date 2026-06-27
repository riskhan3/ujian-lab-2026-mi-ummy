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
    <title>Data Karyawan</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>

<?php include 'menu.php'; ?>

<div class="container" style="width: 95%;">
    <h2>Data Karyawan</h2>
    <a href="tambah_karyawan.php" class="btn">Tambah Data Karyawan</a>
    
    <table style="font-size: 14px;">
        <tr>
            <th>ID Karyawan</th>
            <th>Nama</th>
            <th>Tempat Lahir</th>
            <th>Tanggal Lahir</th>
            <th>L/P</th>
            <th>Agama</th>
            <th>Alamat</th>
            <th>No Telp</th>
            <th>Status</th>
            <th>Anak</th>
            <th>Jabatan</th>
            <th>Aksi</th>
        </tr>
        <?php
        $sql = "SELECT k.*, j.Nama_jabatan FROM tbl_karyawan_antigravity k 
                LEFT JOIN tbl_jabatan_antigravity j ON k.Id_jabatan = j.Id_jabatan";
        $result = mysqli_query($koneksi, $sql);
        
        while($row = mysqli_fetch_array($result)) {
            echo "<tr>";
            echo "<td>".$row['Id_karyawan']."</td>";
            echo "<td>".$row['Nama_karyawan']."</td>";
            echo "<td>".$row['Tempat_lahir']."</td>";
            echo "<td>".$row['Tanggal_lahir']."</td>";
            echo "<td>".$row['Jenis_kelamin']."</td>";
            echo "<td>".$row['Agama']."</td>";
            echo "<td>".$row['Alamat']."</td>";
            echo "<td>".$row['No_telp']."</td>";
            echo "<td>".$row['Status']."</td>";
            echo "<td>".$row['Jumlah_anak']."</td>";
            echo "<td>".$row['Nama_jabatan']."</td>";
            echo "<td>
                <a href='edit_karyawan.php?id=".$row['Id_karyawan']."' class='btn' style='padding:5px 10px; font-size:12px; margin-bottom: 5px; display: inline-block;'>Edit</a>
                <a href='hapus_karyawan.php?id=".$row['Id_karyawan']."' class='btn btn-danger' style='padding:5px 10px; font-size:12px; display: inline-block;' onclick=\"return confirm('Yakin hapus data ini?')\">Hapus</a>
            </td>";
            echo "</tr>";
        }
        ?>
    </table>
</div>

</body>
</html>
