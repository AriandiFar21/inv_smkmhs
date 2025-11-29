<?php
include '../koneksi.php';
$id=$_GET['id'];

$sql="DELETE from inventaris where id_inventaris='$id'";
$query=mysqli_query($conn,$sql);
header("location: inventaris.php");

?>