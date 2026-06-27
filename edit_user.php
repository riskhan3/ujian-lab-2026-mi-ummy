<?php
session_start();
include 'koneksi.php';
if(!isset($_SESSION['login_user'])){
    header("Location: login.php");
    exit();
}

if(!isset($_GET['id'])) {
    header("Location: tampil_user.php");
    exit();
}

$id = mysqli_real_escape_string($koneksi, $_GET['id']);
$sql_get = "SELECT * FROM tbl_user_antigravity WHERE Id_user = '$id'";
$result_get = mysqli_query($koneksi, $sql_get);
$data = mysqli_fetch_array($result_get);

if(!$data) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='tampil_user.php';</script>";
    exit();
}

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);
    $hak_akses = mysqli_real_escape_string($koneksi, $_POST['hak_akses']);
    
    // Jika password diisi kosong, pertahankan password lama
    if (!empty($password)) {
        $sql = "UPDATE tbl_user_antigravity SET Username='$username', Password='$password', Hak_akses='$hak_akses' WHERE Id_user='$id'";
    } else {
        $sql = "UPDATE tbl_user_antigravity SET Username='$username', Hak_akses='$hak_akses' WHERE Id_user='$id'";
    }
    
    if(mysqli_query($koneksi, $sql)) {
        echo "<script>alert('Data berhasil diubah!'); window.location='tampil_user.php';</script>";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($koneksi);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Pengguna</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>

<?php include 'menu.php'; ?>

<div class="container">
    <h2>Edit Data Pengguna</h2>
    <form action="" method="post">
        <div class="form-group">
            <label>ID User :</label>
            <input type="text" name="id_user" value="<?php echo $data['Id_user']; ?>" readonly>
        </div>
        <div class="form-group">
            <label>Username :</label>
            <input type="text" name="username" value="<?php echo $data['Username']; ?>" required>
        </div>
        <div class="form-group">
            <label>Password Baru (Kosongkan jika tidak ingin diubah) :</label>
            <input type="password" name="password">
        </div>
        <div class="form-group">
            <label>Hak Akses :</label>
            <select name="hak_akses" required>
                <option value="Administrator" <?php if($data['Hak_akses'] == 'Administrator') echo 'selected'; ?>>Administrator</option>
                <option value="Operator" <?php if($data['Hak_akses'] == 'Operator') echo 'selected'; ?>>Operator</option>
            </select>
        </div>
        <button type="submit" class="btn">Update</button>
        <a href="tampil_user.php" class="btn btn-danger">Batal</a>
    </form>
</div>

</body>
</html>
