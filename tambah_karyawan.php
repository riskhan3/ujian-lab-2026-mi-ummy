<?php
session_start();
include 'koneksi.php';
if(!isset($_SESSION['login_user'])){
    header("Location: login.php");
    exit();
}

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_karyawan = mysqli_real_escape_string($koneksi, $_POST['id_karyawan']);
    $nama_karyawan = mysqli_real_escape_string($koneksi, $_POST['nama_karyawan']);
    $tempat_lahir = mysqli_real_escape_string($koneksi, $_POST['tempat_lahir']);
    $tanggal_lahir = mysqli_real_escape_string($koneksi, $_POST['tanggal_lahir']);
    $jenis_kelamin = mysqli_real_escape_string($koneksi, $_POST['jenis_kelamin']);
    $agama = mysqli_real_escape_string($koneksi, $_POST['agama']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $no_telp = mysqli_real_escape_string($koneksi, $_POST['no_telp']);
    $status = mysqli_real_escape_string($koneksi, $_POST['status']);
    $jumlah_anak = mysqli_real_escape_string($koneksi, $_POST['jumlah_anak']);
    $id_jabatan = mysqli_real_escape_string($koneksi, $_POST['id_jabatan']);
    
    $sql = "INSERT INTO tbl_karyawan_antigravity (Id_karyawan, Nama_karyawan, Tempat_lahir, Tanggal_lahir, Jenis_kelamin, Agama, Alamat, No_telp, Status, Jumlah_anak, Id_jabatan) 
            VALUES ('$id_karyawan', '$nama_karyawan', '$tempat_lahir', '$tanggal_lahir', '$jenis_kelamin', '$agama', '$alamat', '$no_telp', '$status', '$jumlah_anak', '$id_jabatan')";
    
    if(mysqli_query($koneksi, $sql)) {
        echo "<script>alert('Data berhasil ditambahkan!'); window.location='tampil_karyawan.php';</script>";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($koneksi);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Karyawan</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>

<?php include 'menu.php'; ?>

<div class="container">
    <h2>Tambah Data Karyawan</h2>
    <form action="" method="post">
        <div class="form-group">
            <label>ID Karyawan (contoh: KRY-01) :</label>
            <input type="text" name="id_karyawan" required>
        </div>
        <div class="form-group">
            <label>Nama Karyawan :</label>
            <input type="text" name="nama_karyawan" required>
        </div>
        <div class="form-group">
            <label>Tempat Lahir :</label>
            <input type="text" name="tempat_lahir" required>
        </div>
        <div class="form-group">
            <label>Tanggal Lahir :</label>
            <input type="date" name="tanggal_lahir" required>
        </div>
        <div class="form-group">
            <label>Jenis Kelamin :</label>
            <select name="jenis_kelamin" required>
                <option value="L">Laki-laki (L)</option>
                <option value="P">Perempuan (P)</option>
            </select>
        </div>
        <div class="form-group">
            <label>Agama :</label>
            <input type="text" name="agama" required>
        </div>
        <div class="form-group">
            <label>Alamat :</label>
            <textarea name="alamat" rows="3" required></textarea>
        </div>
        <div class="form-group">
            <label>No Telepon :</label>
            <input type="text" name="no_telp" required>
        </div>
        <div class="form-group">
            <label>Status (Kawin/Belum Kawin) :</label>
            <select name="status" id="status" required>
                <option value="Belum Kawin">Belum Kawin</option>
                <option value="Kawin">Kawin</option>
            </select>
        </div>
        <div class="form-group">
            <label>Jumlah Anak :</label>
            <input type="number" name="jumlah_anak" id="jumlah_anak" value="0" required>
        </div>
        <div class="form-group">
            <label>Jabatan :</label>
            <select name="id_jabatan" required>
                <option value="">-- Pilih Jabatan --</option>
                <?php
                $sql_j = "SELECT * FROM tbl_jabatan_antigravity";
                $res_j = mysqli_query($koneksi, $sql_j);
                while($row_j = mysqli_fetch_array($res_j)){
                    echo "<option value='".$row_j['Id_jabatan']."'>".$row_j['Nama_jabatan']."</option>";
                }
                ?>
            </select>
        </div>
        <button type="submit" class="btn">Simpan</button>
        <a href="tampil_karyawan.php" class="btn btn-danger">Batal</a>
    </form>
</div>

</body>
</html>
