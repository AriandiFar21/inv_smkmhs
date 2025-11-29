<?php
include '../koneksi.php';
$id_ruang = $_GET['id'];

$sql="DELETE from pegawai WHERE id_pegawai='$id_ruang'";
$data = mysqli_query($conn,$sql);
header("location: pegawai.php");

?>