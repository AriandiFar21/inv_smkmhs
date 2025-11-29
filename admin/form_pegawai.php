<?php
include '../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_pegawai = $_POST['nama_pegawai'];
    $nip = $_POST['nip'];
    $alamat = $_POST['alamat'];

    $cek_nip = "SELECT * FROM pegawai WHERE nip = '$nip'";
    $result = mysqli_query($conn, $cek_nip);

    if (mysqli_num_rows($result) > 0) {
        echo "<script>alert('NIP sudah terdaftar, silakan gunakan NIP lain.'); window.location.href='pegawai.php';</script>";
    } else {
        $query = "INSERT INTO pegawai (nama_pegawai, nip, alamat) VALUES ('$nama_pegawai', '$nip', '$alamat')";
        if (mysqli_query($conn, $query)) {
            header("Location: pegawai.php");
        }
    }
}
?>
