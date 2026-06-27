<?php
session_start();
include 'koneksi.php';
if(!isset($_SESSION['login_user'])){
    header("Location: login.php");
    exit();
}

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_jabatan = mysqli_real_escape_string($koneksi, $_POST['id_jabatan']);
    $nama_jabatan = mysqli_real_escape_string($koneksi, $_POST['nama_jabatan']);
    $gaji_pokok = mysqli_real_escape_string($koneksi, $_POST['gaji_pokok']);
    $tunjangan_jabatan = mysqli_real_escape_string($koneksi, $_POST['tunjangan_jabatan']);
    
    $sql = "INSERT INTO tbl_jabatan_antigravity (Id_jabatan, Nama_jabatan, Gaji_pokok, Tunjangan_jabatan) 
            VALUES ('$id_jabatan', '$nama_jabatan', '$gaji_pokok', '$tunjangan_jabatan')";
    
    if(mysqli_query($koneksi, $sql)) {
        echo "<script>alert('Data berhasil ditambahkan!'); window.location='tampil_jabatan.php';</script>";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($koneksi);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Jabatan</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>

<?php include 'menu.php'; ?>

<div class="container">
    <h2>Tambah Data Jabatan</h2>
    <form action="" method="post">
        <div class="form-group">
            <label>ID Jabatan (contoh: JBT-01) :</label>
            <input type="text" name="id_jabatan" required>
        </div>
        <div class="form-group">
            <label>Nama Jabatan :</label>
            <input type="text" name="nama_jabatan" required>
        </div>
        <div class="form-group">
            <label>Gaji Pokok :</label>
            <input type="number" name="gaji_pokok" required>
        </div>
        <div class="form-group">
            <label>Tunjangan Jabatan :</label>
            <input type="number" name="tunjangan_jabatan" required>
        </div>
        <button type="submit" class="btn">Simpan</button>
        <a href="tampil_jabatan.php" class="btn btn-danger">Batal</a>
    </form>
</div>

</body>
</html>
