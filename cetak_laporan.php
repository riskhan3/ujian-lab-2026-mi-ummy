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
    <title>Cetak Laporan Penggajian</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 13px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #000; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table, th, td { border: 1px solid #000; }
        th, td { padding: 6px; text-align: left; }
        th { background-color: #f2f2f2; }
        .footer { text-align: right; margin-top: 50px; padding-right: 50px; }
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body>

<div class="no-print" style="margin-bottom: 20px;">
    <button onclick="window.print()" style="padding: 10px 20px; font-size: 16px; cursor: pointer; background: #28a745; color: white; border: none;">Cetak Sekarang</button>
    <a href="laporan.php" style="padding: 10px 20px; font-size: 16px; text-decoration: none; color: black; border: 1px solid #ccc; background: #eee; display: inline-block;">Kembali</a>
</div>

<div class="header">
    <h2>LAPORAN TRANSAKSI PENGGAJIAN</h2>
    <p>Periode: <?php echo isset($_GET['bulan']) && $_GET['bulan'] != '' ? date('F Y', strtotime($_GET['bulan'].'-01')) : 'Semua Periode'; ?></p>
</div>

<table>
    <tr>
        <th>No</th>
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
    
    $no = 1;
    $grand_total = 0;
    
    if(mysqli_num_rows($result) > 0) {
        while($row = mysqli_fetch_array($result)) {
            $grand_total += $row['Total'];
            echo "<tr>";
            echo "<td>".$no++."</td>";
            echo "<td>".date('d/m/Y', strtotime($row['Tanggal_transaksi']))."</td>";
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
        echo "<tr><td colspan='9' style='text-align:center;'>Tidak ada data transaksi</td></tr>";
    }
    ?>
    <tr style="background-color: #f2f2f2;">
        <th colspan="8" style="text-align: right;">GRAND TOTAL KESELURUHAN:</th>
        <th>Rp <?php echo number_format($grand_total, 0, ',', '.'); ?></th>
    </tr>
</table>

<div class="footer">
    <p>Diketahui Oleh,</p>
    <br><br><br>
    <p><strong>( Administrator )</strong></p>
</div>

<script>
    // Secara opsional otomatis membuka dialog print jika perlu, 
    // tapi lebih nyaman pengguna tekan tombol Cetak Sekarang
    // window.onload = function() { window.print(); }
</script>

</body>
</html>
