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
    <title>Data Jabatan</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>

<?php include 'menu.php'; ?>

<div class="container">
    <h2>Data Jabatan</h2>
    <a href="tambah_jabatan.php" class="btn">Tambah Data Jabatan</a>
    
    <table>
        <tr>
            <th>ID Jabatan</th>
            <th>Nama Jabatan</th>
            <th>Gaji Pokok</th>
            <th>Tunjangan Jabatan</th>
            <th>Aksi</th>
        </tr>
        <?php
        $sql = "SELECT * FROM tbl_jabatan_antigravity";
        $result = mysqli_query($koneksi, $sql);
        
        while($row = mysqli_fetch_array($result)) {
            echo "<tr>";
            echo "<td>".$row['Id_jabatan']."</td>";
            echo "<td>".$row['Nama_jabatan']."</td>";
            echo "<td>Rp ".number_format($row['Gaji_pokok'], 0, ',', '.')."</td>";
            echo "<td>Rp ".number_format($row['Tunjangan_jabatan'], 0, ',', '.')."</td>";
            echo "<td>
                <a href='edit_jabatan.php?id=".$row['Id_jabatan']."' class='btn' style='padding:5px 10px; font-size:12px;'>Edit</a>
                <a href='hapus_jabatan.php?id=".$row['Id_jabatan']."' class='btn btn-danger' style='padding:5px 10px; font-size:12px;' onclick=\"return confirm('Yakin hapus data ini?')\">Hapus</a>
            </td>";
            echo "</tr>";
        }
        ?>
    </table>
</div>

</body>
</html>
