<?php
include '../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
$nama_ruang=$_POST['nama_ruang'];
$kode_ruang=$_POST['kode_ruang'];
$keterangan=$_POST['keterangan'];

$query="INSERT INTO ruang VALUES(NULL, '$nama_ruang', '$kode_ruang', '$keterangan')";
$data=mysqli_query($conn,$query);
header("location: ruang.php");

}
?>
