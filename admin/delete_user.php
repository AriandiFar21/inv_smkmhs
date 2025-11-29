<?php
include '../koneksi.php';
$id=$_GET['id'];

$sql="DELETE from petugas where id_petugas='$id'";
$query=mysqli_query($conn,$sql);
header("location: user.php");

?>