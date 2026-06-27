<?php
session_start();
include 'koneksi.php';
if(!isset($_SESSION['login_user'])){
    header("Location: login.php");
    exit();
}

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_user = mysqli_real_escape_string($koneksi, $_POST['id_user']);
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);
    $hak_akses = mysqli_real_escape_string($koneksi, $_POST['hak_akses']);
    
    $sql = "INSERT INTO tbl_user_antigravity (Id_user, Username, Password, Hak_akses) VALUES ('$id_user', '$username', '$password', '$hak_akses')";
    
    if(mysqli_query($koneksi, $sql)) {
        echo "<script>alert('Data berhasil ditambahkan!'); window.location='tampil_user.php';</script>";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($koneksi);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Pengguna</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>

<?php include 'menu.php'; ?>

<div class="container">
    <h2>Tambah Data Pengguna</h2>
    <form action="" method="post">
        <div class="form-group">
            <label>ID User (contoh: USR-02) :</label>
            <input type="text" name="id_user" required>
        </div>
        <div class="form-group">
            <label>Username :</label>
            <input type="text" name="username" required>
        </div>
        <div class="form-group">
            <label>Password :</label>
            <input type="password" name="password" required>
        </div>
        <div class="form-group">
            <label>Hak Akses :</label>
            <select name="hak_akses" required>
                <option value="Administrator">Administrator</option>
                <option value="Operator">Operator</option>
            </select>
        </div>
        <button type="submit" class="btn">Simpan</button>
        <a href="tampil_user.php" class="btn btn-danger">Batal</a>
    </form>
</div>

</body>
</html>
