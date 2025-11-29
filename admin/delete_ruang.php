<?php
include '../koneksi.php';
$id_ruang = $_GET['id_ruang'];

$sql="DELETE from ruang WHERE id_ruang='$id_ruang'";
$data = mysqli_query($conn,$sql);
header("location: ruang.php");

?>