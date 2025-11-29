<?php
include '../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_ruang = $_POST['id_ruang']; 
    $nama_ruang = $_POST['nama_ruang'];
    $kode_ruang = $_POST['kode_ruang'];
    $keterangan = $_POST['keterangan'];

    $sql = "UPDATE ruang SET nama_ruang='$nama_ruang', kode_ruang='$kode_ruang', keterangan='$keterangan' WHERE id_ruang='$id_ruang'";
    $data = mysqli_query($conn,$sql);
    header("location: ruang.php");
}


?>