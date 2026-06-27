<?php
session_start();
include 'koneksi.php';
if(!isset($_SESSION['login_user'])){
    header("Location: login.php");
    exit();
}

if(!isset($_GET['id'])) {
    header("Location: tampil_jabatan.php");
    exit();
}

$id = mysqli_real_escape_string($koneksi, $_GET['id']);
$sql_get = "SELECT * FROM tbl_jabatan_antigravity WHERE Id_jabatan = '$id'";
$result_get = mysqli_query($koneksi, $sql_get);
$data = mysqli_fetch_array($result_get);

if(!$data) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='tampil_jabatan.php';</script>";
    exit();
}

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_jabatan = mysqli_real_escape_string($koneksi, $_POST['nama_jabatan']);
    $gaji_pokok = mysqli_real_escape_string($koneksi, $_POST['gaji_pokok']);
    $tunjangan_jabatan = mysqli_real_escape_string($koneksi, $_POST['tunjangan_jabatan']);
    
    $sql = "UPDATE tbl_jabatan_antigravity SET Nama_jabatan='$nama_jabatan', Gaji_pokok='$gaji_pokok', Tunjangan_jabatan='$tunjangan_jabatan' WHERE Id_jabatan='$id'";
    
    if(mysqli_query($koneksi, $sql)) {
        echo "<script>alert('Data berhasil diubah!'); window.location='tampil_jabatan.php';</script>";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($koneksi);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Jabatan</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>

<?php include 'menu.php'; ?>

<div class="container">
    <h2>Edit Data Jabatan</h2>
    <form action="" method="post">
        <div class="form-group">
            <label>ID Jabatan :</label>
            <input type="text" name="id_jabatan" value="<?php echo $data['Id_jabatan']; ?>" readonly>
        </div>
        <div class="form-group">
            <label>Nama Jabatan :</label>
            <input type="text" name="nama_jabatan" value="<?php echo $data['Nama_jabatan']; ?>" required>
        </div>
        <div class="form-group">
            <label>Gaji Pokok :</label>
            <input type="number" name="gaji_pokok" value="<?php echo $data['Gaji_pokok']; ?>" required>
        </div>
        <div class="form-group">
            <label>Tunjangan Jabatan :</label>
            <input type="number" name="tunjangan_jabatan" value="<?php echo $data['Tunjangan_jabatan']; ?>" required>
        </div>
        <button type="submit" class="btn">Update</button>
        <a href="tampil_jabatan.php" class="btn btn-danger">Batal</a>
    </form>
</div>

</body>
</html>
