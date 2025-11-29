<?php
include '../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
$nama_jenis=$_POST['nama_jenis'];
$kode_jenis=$_POST['kode_jenis'];
$keterangan=$_POST['keterangan'];

$query="INSERT INTO jenis VALUES(NULL, '$nama_jenis', '$kode_jenis', '$keterangan')";
$data=mysqli_query($conn,$query);
header("location: jenis.php");

}
?>
