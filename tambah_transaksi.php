<?php
session_start();
include 'koneksi.php';
if(!isset($_SESSION['login_user'])){
    header("Location: login.php");
    exit();
}

// Generate Auto ID for Transaksi (e.g. TRS-01)
$sql_id = "SELECT MAX(Id_transaksi) as max_id FROM tbl_transaksi_antigravity";
$res_id = mysqli_query($koneksi, $sql_id);
$row_id = mysqli_fetch_array($res_id);
$max_id = $row_id['max_id'];

if ($max_id) {
    $no_urut = (int) substr($max_id, 4, 2);
    $no_urut++;
    $new_id = "TRS-" . sprintf("%02s", $no_urut);
} else {
    $new_id = "TRS-01";
}

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_transaksi = mysqli_real_escape_string($koneksi, $_POST['id_transaksi']);
    $tanggal = mysqli_real_escape_string($koneksi, $_POST['tanggal_transaksi']);
    $id_karyawan = mysqli_real_escape_string($koneksi, $_POST['id_karyawan']);
    $tunjangan_anak = mysqli_real_escape_string($koneksi, $_POST['tunjangan_anak']);
    $bpjs = mysqli_real_escape_string($koneksi, $_POST['bpjs']);
    $total = mysqli_real_escape_string($koneksi, $_POST['total']);
    
    $sql = "INSERT INTO tbl_transaksi_antigravity (Id_transaksi, Tanggal_transaksi, Id_karyawan, Tunjangan_anak, Bpjs, Total) 
            VALUES ('$id_transaksi', '$tanggal', '$id_karyawan', '$tunjangan_anak', '$bpjs', '$total')";
    
    if(mysqli_query($koneksi, $sql)) {
        echo "<script>alert('Transaksi berhasil disimpan!'); window.location='tampil_transaksi.php';</script>";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($koneksi);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Form Transaksi</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>

<?php include 'menu.php'; ?>

<div class="container">
    <h2>Form Transaksi Penggajian</h2>
    <form action="" method="post">
        <div class="form-group">
            <label>ID Transaksi :</label>
            <input type="text" name="id_transaksi" value="<?php echo $new_id; ?>" readonly>
        </div>
        <div class="form-group">
            <label>Tanggal Transaksi :</label>
            <input type="date" name="tanggal_transaksi" value="<?php echo date('Y-m-d'); ?>" required>
        </div>
        <div class="form-group">
            <label>Nama Karyawan :</label>
            <select name="id_karyawan" id="id_karyawan" onchange="hitungGaji()" required>
                <option value="">-- Pilih Karyawan --</option>
                <?php
                $sql_k = "SELECT Id_karyawan, Nama_karyawan FROM tbl_karyawan_antigravity";
                $res_k = mysqli_query($koneksi, $sql_k);
                while($row_k = mysqli_fetch_array($res_k)){
                    echo "<option value='".$row_k['Id_karyawan']."'>".$row_k['Nama_karyawan']."</option>";
                }
                ?>
            </select>
        </div>
        
        <!-- Field Bantuan (Readonly) -->
        <div class="form-group">
            <label>Gaji Pokok :</label>
            <input type="number" id="gaji_pokok" readonly>
        </div>
        <div class="form-group">
            <label>Tunjangan Jabatan :</label>
            <input type="number" id="tunjangan_jabatan" readonly>
        </div>
        <div class="form-group">
            <label>Jumlah Anak :</label>
            <input type="number" id="jumlah_anak" readonly>
        </div>
        
        <hr>
        <!-- Field Utama yang disimpan ke DB -->
        <div class="form-group">
            <label>Tunjangan Anak (Otomatis 100rb/anak) :</label>
            <input type="number" name="tunjangan_anak" id="tunjangan_anak" readonly>
        </div>
        <div class="form-group">
            <label>Potongan BPJS (Otomatis 2% dari Gaji Pokok) :</label>
            <input type="number" name="bpjs" id="bpjs" readonly>
        </div>
        <div class="form-group">
            <label>Total Pendapatan Bersih :</label>
            <input type="number" name="total" id="total" readonly>
        </div>
        
        <button type="submit" class="btn">Simpan Transaksi</button>
        <a href="tampil_transaksi.php" class="btn btn-danger">Batal</a>
    </form>
</div>

<script>
function hitungGaji() {
    var id = document.getElementById('id_karyawan').value;
    if(id == '') {
        document.getElementById('gaji_pokok').value = '';
        document.getElementById('tunjangan_jabatan').value = '';
        document.getElementById('jumlah_anak').value = '';
        document.getElementById('tunjangan_anak').value = '';
        document.getElementById('bpjs').value = '';
        document.getElementById('total').value = '';
        return;
    }
    
    fetch('get_karyawan.php?id=' + id)
    .then(response => response.json())
    .then(data => {
        if(data.error) {
            alert(data.error);
        } else {
            var gapok = parseInt(data.Gaji_pokok);
            var tunj_jabatan = parseInt(data.Tunjangan_jabatan);
            var jml_anak = parseInt(data.Jumlah_anak);
            
            document.getElementById('gaji_pokok').value = gapok;
            document.getElementById('tunjangan_jabatan').value = tunj_jabatan;
            document.getElementById('jumlah_anak').value = jml_anak;
            
            var tunj_anak = jml_anak * 100000;
            document.getElementById('tunjangan_anak').value = tunj_anak;
            
            var bpjs = gapok * 0.02; // 2% potongan BPJS
            document.getElementById('bpjs').value = bpjs;
            
            var total = gapok + tunj_jabatan + tunj_anak - bpjs;
            document.getElementById('total').value = total;
        }
    })
    .catch(error => console.error('Error:', error));
}
</script>
</body>
</html>
