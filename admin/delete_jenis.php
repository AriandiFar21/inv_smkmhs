<?php
include '../koneksi.php';
$id=$_GET['id'];

$sql="DELETE from jenis where id_jenis='$id'";
$query=mysqli_query($conn,$sql);
header("location: jenis.php");

?>