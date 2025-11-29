<?php
include '../koneksi.php';

$sqlPegawai = "SELECT * FROM pegawai";
$resultPegawai = mysqli_query($conn, $sqlPegawai);

$sqlruang = "SELECT * FROM ruang";
$dataruang = mysqli_query($conn, $sqlruang);

$sqljenis = "SELECT * FROM jenis";
$datajenis = mysqli_query($conn, $sqljenis);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $nama = $_POST['nama'];
    $kondisi = $_POST['kondisi'];
    $keterangan = $_POST['keterangan'];
    $jumlah = $_POST['jumlah'];
    $id_jenis = $_POST['id_jenis'];
    $tanggal_register = $_POST['tanggal_register'];
    $kode_inventaris = $_POST['kode_inventaris'];
    $id_pegawai = $_POST['id_pegawai'];

    $sql = "INSERT INTO inventaris (nama, kondisi, keterangan, jumlah, id_jenis, tanggal_register, kode_inventaris, id_pegawai) 
            VALUES ('$nama', '$kondisi', '$keterangan', '$jumlah', '$id_jenis', '$tanggal_register', '$kode_inventaris', '$id_pegawai')";
    $data = mysqli_query($conn, $sql);

    header("location: inventaris.php");
}
?>
