<?php
include '../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
$id_jenis = $_POST['id_jenis']; 
$nama_jenis=$_POST['nama_jenis'];
$kode_jenis=$_POST['kode_jenis'];
$keterangan=$_POST['keterangan'];

$query="UPDATE jenis SET nama_jenis='$nama_jenis', kode_jenis='$kode_jenis', keterangan='$keterangan' WHERE id_jenis='$id_jenis'";
$data=mysqli_query($conn,$query);
header("location: jenis.php");

}
?>