<?php
session_start();
if(!isset($_SESSION['login_user'])){
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Aplikasi Gaji</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>

<?php include 'menu.php'; ?>

<div class="container">
    <h2>Selamat Datang, <?php echo $_SESSION['login_user']; ?>!</h2>
    <p>Ini adalah halaman utama dari Sistem Informasi Penggajian.</p>
</div>

</body>
</html>
