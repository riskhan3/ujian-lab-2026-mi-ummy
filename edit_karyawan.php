<?php
session_start();
include 'koneksi.php';
if(!isset($_SESSION['login_user'])){
    header("Location: login.php");
    exit();
}

if(!isset($_GET['id'])) {
    header("Location: tampil_karyawan.php");
    exit();
}

$id = mysqli_real_escape_string($koneksi, $_GET['id']);
$sql_get = "SELECT * FROM tbl_karyawan_antigravity WHERE Id_karyawan = '$id'";
$result_get = mysqli_query($koneksi, $sql_get);
$data = mysqli_fetch_array($result_get);

if(!$data) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='tampil_karyawan.php';</script>";
    exit();
}

if($_SERVER["REQUEST_METHOD"] == "POST") {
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
    
    $sql = "UPDATE tbl_karyawan_antigravity SET 
            Nama_karyawan='$nama_karyawan', 
            Tempat_lahir='$tempat_lahir', 
            Tanggal_lahir='$tanggal_lahir', 
            Jenis_kelamin='$jenis_kelamin', 
            Agama='$agama', 
            Alamat='$alamat', 
            No_telp='$no_telp', 
            Status='$status', 
            Jumlah_anak='$jumlah_anak', 
            Id_jabatan='$id_jabatan' 
            WHERE Id_karyawan='$id'";
    
    if(mysqli_query($koneksi, $sql)) {
        echo "<script>alert('Data berhasil diubah!'); window.location='tampil_karyawan.php';</script>";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($koneksi);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Karyawan</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>

<?php include 'menu.php'; ?>

<div class="container">
    <h2>Edit Data Karyawan</h2>
    <form action="" method="post">
        <div class="form-group">
            <label>ID Karyawan :</label>
            <input type="text" name="id_karyawan" value="<?php echo $data['Id_karyawan']; ?>" readonly>
        </div>
        <div class="form-group">
            <label>Nama Karyawan :</label>
            <input type="text" name="nama_karyawan" value="<?php echo $data['Nama_karyawan']; ?>" required>
        </div>
        <div class="form-group">
            <label>Tempat Lahir :</label>
            <input type="text" name="tempat_lahir" value="<?php echo $data['Tempat_lahir']; ?>" required>
        </div>
        <div class="form-group">
            <label>Tanggal Lahir :</label>
            <input type="date" name="tanggal_lahir" value="<?php echo $data['Tanggal_lahir']; ?>" required>
        </div>
        <div class="form-group">
            <label>Jenis Kelamin :</label>
            <select name="jenis_kelamin" required>
                <option value="L" <?php if($data['Jenis_kelamin'] == 'L') echo 'selected'; ?>>Laki-laki (L)</option>
                <option value="P" <?php if($data['Jenis_kelamin'] == 'P') echo 'selected'; ?>>Perempuan (P)</option>
            </select>
        </div>
        <div class="form-group">
            <label>Agama :</label>
            <input type="text" name="agama" value="<?php echo $data['Agama']; ?>" required>
        </div>
        <div class="form-group">
            <label>Alamat :</label>
            <textarea name="alamat" rows="3" required><?php echo $data['Alamat']; ?></textarea>
        </div>
        <div class="form-group">
            <label>No Telepon :</label>
            <input type="text" name="no_telp" value="<?php echo $data['No_telp']; ?>" required>
        </div>
        <div class="form-group">
            <label>Status (Kawin/Belum Kawin) :</label>
            <select name="status" id="status" required>
                <option value="Belum Kawin" <?php if($data['Status'] == 'Belum Kawin') echo 'selected'; ?>>Belum Kawin</option>
                <option value="Kawin" <?php if($data['Status'] == 'Kawin') echo 'selected'; ?>>Kawin</option>
            </select>
        </div>
        <div class="form-group">
            <label>Jumlah Anak :</label>
            <input type="number" name="jumlah_anak" id="jumlah_anak" value="<?php echo $data['Jumlah_anak']; ?>" required>
        </div>
        <div class="form-group">
            <label>Jabatan :</label>
            <select name="id_jabatan" required>
                <option value="">-- Pilih Jabatan --</option>
                <?php
                $sql_j = "SELECT * FROM tbl_jabatan_antigravity";
                $res_j = mysqli_query($koneksi, $sql_j);
                while($row_j = mysqli_fetch_array($res_j)){
                    $selected = ($data['Id_jabatan'] == $row_j['Id_jabatan']) ? "selected" : "";
                    echo "<option value='".$row_j['Id_jabatan']."' $selected>".$row_j['Nama_jabatan']."</option>";
                }
                ?>
            </select>
        </div>
        <button type="submit" class="btn">Update</button>
        <a href="tampil_karyawan.php" class="btn btn-danger">Batal</a>
    </form>
</div>

</body>
</html>
