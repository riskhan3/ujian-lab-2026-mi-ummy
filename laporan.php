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
    <title>Laporan Penggajian</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>

<?php include 'menu.php'; ?>

<div class="container" style="width: 95%;">
    <h2>Laporan Transaksi Penggajian</h2>
    
    <div style="margin-bottom: 20px;">
        <form action="" method="GET">
            <label>Filter Bulan:</label>
            <input type="month" name="bulan" value="<?php echo isset($_GET['bulan']) ? $_GET['bulan'] : ''; ?>" style="padding: 5px;">
            <button type="submit" class="btn">Filter</button>
            <a href="laporan.php" class="btn" style="background-color: #6c757d;">Reset</a>
            <a href="cetak_laporan.php<?php echo isset($_GET['bulan']) && $_GET['bulan'] != '' ? '?bulan='.$_GET['bulan'] : ''; ?>" target="_blank" class="btn" style="background-color: #28a745; float: right;">🖨️ Cetak Laporan</a>
        </form>
    </div>
    
    <table style="font-size: 13px;">
        <tr>
            <th>ID Transaksi</th>
            <th>Tanggal</th>
            <th>Nama Karyawan</th>
            <th>Jabatan</th>
            <th>Gaji Pokok</th>
            <th>Tunj. Jabatan</th>
            <th>Tunj. Anak</th>
            <th>BPJS</th>
            <th>Total Pendapatan</th>
        </tr>
        <?php
        $where = "";
        if(isset($_GET['bulan']) && $_GET['bulan'] != '') {
            $bulan = mysqli_real_escape_string($koneksi, $_GET['bulan']);
            $where = " WHERE t.Tanggal_transaksi LIKE '$bulan%' ";
        }
        
        $sql = "SELECT t.*, k.Nama_karyawan, j.Nama_jabatan, j.Gaji_pokok, j.Tunjangan_jabatan 
                FROM tbl_transaksi_antigravity t 
                LEFT JOIN tbl_karyawan_antigravity k ON t.Id_karyawan = k.Id_karyawan 
                LEFT JOIN tbl_jabatan_antigravity j ON k.Id_jabatan = j.Id_jabatan 
                $where 
                ORDER BY t.Tanggal_transaksi DESC";
        $result = mysqli_query($koneksi, $sql);
        
        $grand_total = 0;
        
        if(mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_array($result)) {
                $grand_total += $row['Total'];
                echo "<tr>";
                echo "<td>".$row['Id_transaksi']."</td>";
                echo "<td>".date('d-m-Y', strtotime($row['Tanggal_transaksi']))."</td>";
                echo "<td>".$row['Nama_karyawan']."</td>";
                echo "<td>".$row['Nama_jabatan']."</td>";
                echo "<td>Rp ".number_format($row['Gaji_pokok'], 0, ',', '.')."</td>";
                echo "<td>Rp ".number_format($row['Tunjangan_jabatan'], 0, ',', '.')."</td>";
                echo "<td>Rp ".number_format($row['Tunjangan_anak'], 0, ',', '.')."</td>";
                echo "<td>Rp ".number_format($row['Bpjs'], 0, ',', '.')."</td>";
                echo "<td><strong>Rp ".number_format($row['Total'], 0, ',', '.')."</strong></td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='9' style='text-align:center;'>Data tidak ditemukan</td></tr>";
        }
        ?>
        <tr style="background-color: #f4f4f4;">
            <th colspan="8" style="text-align: right;">GRAND TOTAL KESELURUHAN:</th>
            <th>Rp <?php echo number_format($grand_total, 0, ',', '.'); ?></th>
        </tr>
    </table>
</div>

</body>
</html>
