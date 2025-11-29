<?php
include '../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
$id_petugas = $_POST['id_petugas']; 
$username=$_POST['username'];
$password=$_POST['password'];
$nama_petugas=$_POST['nama_petugas'];
$level=$_POST['level'];

$query="UPDATE petugas SET username='$username', password='$password', nama_petugas='$nama_petugas', level='$level' WHERE id_petugas='$id_petugas'";
$data=mysqli_query($conn,$query);
header("location: pegawai.php");

}
?>