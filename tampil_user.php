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
    <title>Data Pengguna</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>

<?php include 'menu.php'; ?>

<div class="container">
    <h2>Data Pengguna</h2>
    <a href="tambah_user.php" class="btn">Tambah Data Pengguna</a>
    
    <table>
        <tr>
            <th>ID User</th>
            <th>Username</th>
            <th>Hak Akses</th>
            <th>Aksi</th>
        </tr>
        <?php
        $sql = "SELECT * FROM tbl_user_antigravity";
        $result = mysqli_query($koneksi, $sql);
        
        while($row = mysqli_fetch_array($result)) {
            echo "<tr>";
            echo "<td>".$row['Id_user']."</td>";
            echo "<td>".$row['Username']."</td>";
            echo "<td>".$row['Hak_akses']."</td>";
            echo "<td>
                <a href='edit_user.php?id=".$row['Id_user']."' class='btn' style='padding:5px 10px; font-size:12px;'>Edit</a>
                <a href='hapus_user.php?id=".$row['Id_user']."' class='btn btn-danger' style='padding:5px 10px; font-size:12px;' onclick=\"return confirm('Yakin hapus data ini?')\">Hapus</a>
            </td>";
            echo "</tr>";
        }
        ?>
    </table>
</div>

</body>
</html>
