<?php
include 'koneksi.php';

if(isset($_GET['id'])) {
    $id_karyawan = mysqli_real_escape_string($koneksi, $_GET['id']);
    
    $sql = "SELECT k.Jumlah_anak, j.Gaji_pokok, j.Tunjangan_jabatan 
            FROM tbl_karyawan_antigravity k 
            LEFT JOIN tbl_jabatan_antigravity j ON k.Id_jabatan = j.Id_jabatan 
            WHERE k.Id_karyawan = '$id_karyawan'";
            
    $result = mysqli_query($koneksi, $sql);
    
    if($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        echo json_encode($row);
    } else {
        echo json_encode(['error' => 'Data tidak ditemukan']);
    }
}
?>
