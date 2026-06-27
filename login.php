<?php
session_start();
include 'koneksi.php';

$error = "";

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);
    
    $sql = "SELECT Id_user, Username, Hak_akses FROM tbl_user_antigravity WHERE Username = '$username' and Password = '$password'";
    $result = mysqli_query($koneksi, $sql);
    $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
    $count = mysqli_num_rows($result);
    
    if($count == 1) {
        $_SESSION['login_user'] = $username;
        $_SESSION['hak_akses'] = $row['Hak_akses'];
        header("location: home.php");
    } else {
        $error = "Username atau Password salah!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login Aplikasi Gaji</title>
    <link rel="stylesheet" type="text/css" href="style.css">
    <style>
        .login-box {
            width: 300px;
            margin: 100px auto;
            background: #fff;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>

<div class="login-box">
    <h2 style="text-align: center;">Login</h2>
    <?php if($error != "") { echo "<div style='color:red; margin-bottom:10px;'>$error</div>"; } ?>
    <form action="" method="post">
        <div class="form-group">
            <label>Username :</label>
            <input type="text" name="username" required>
        </div>
        <div class="form-group">
            <label>Password :</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit" class="btn" style="width: 100%;">Masuk</button>
    </form>
</div>

<script src="script.js"></script>
</body>
</html>
