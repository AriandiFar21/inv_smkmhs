<?php
include '../koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];
$nama_petugas = $_POST['nama_petugas'];
$level = 'peminjam';

$sql_check = "SELECT * FROM petugas WHERE username = '$username'";
$result_check = mysqli_query($conn, $sql_check);

if (mysqli_num_rows($result_check) > 0) {
    echo "<script>alert('Username sudah digunakan. Silakan pilih username lain.'); window.location='../login.php';</script>";
} else {
    $sql = "INSERT INTO petugas (username, password, nama_petugas, level) VALUES ('$username', '$password', '$nama_petugas', '$level')";
    $data = mysqli_query($conn, $sql);
    
    if ($data) {
        echo "<script>alert('Data Berhasil Ditambahkan'); window.location='../login.php';</script>";
    } else {
        echo "<script>alert('Terjadi kesalahan saat menambahkan data.'); window.location='../login.php';</script>";
    }
}
?>
