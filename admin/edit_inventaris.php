<?php
include '../koneksi.php';

// Pastikan method POST digunakan
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id_inventaris']; // Ambil id_inventaris dari POST
    $nama = $_POST['nama'];
    $kondisi = $_POST['kondisi'];
    $keterangan = $_POST['keterangan'];
    $jumlah = $_POST['jumlah'];
    $id_jenis = $_POST['id_jenis'];
    $tanggal_register = $_POST['tanggal_register'];
    $kode_inventaris = $_POST['kode_inventaris'];
    $id_pegawai = $_POST['id_pegawai'];

    $sql = "UPDATE inventaris 
            SET nama = '$nama', 
                kondisi = '$kondisi', 
                keterangan = '$keterangan', 
                jumlah = '$jumlah', 
                id_jenis = '$id_jenis', 
                tanggal_register = '$tanggal_register', 
                kode_inventaris = '$kode_inventaris', 
                id_pegawai = '$id_pegawai' 
            WHERE id_inventaris = '$id'";
    $data = mysqli_query($conn, $sql);

    // Redirect setelah update
    if ($data) {
        header("Location: inventaris.php");
        exit();
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
} else {
    // Jika tidak POST, redirect ke halaman inventaris
    header("Location: inventaris.php");
    exit();
}
?>
