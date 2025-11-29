<?php
include '../koneksi.php';

$username=$_POST['username'];
$password=$_POST['password'];
$nama_petugas=$_POST['nama_petugas'];
$level=$_POST['level'];

$sql="INSERT INTO petugas VALUES(NULL, '$username', '$password', '$nama_petugas', '$level')";
$data=mysqli_query($conn,$sql);
echo "<script>alert('Data Berhasil DI Tambah'); window.location='user.php';</script>";


?>