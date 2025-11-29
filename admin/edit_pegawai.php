<?php
include '../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_pegawai = $_POST['id_pegawai'];
    $nama_pegawai = $_POST['nama_pegawai'];
    $nip = $_POST['nip'];
    $alamat = $_POST['alamat'];

    $cek_nip_lama = "SELECT nip FROM pegawai WHERE id_pegawai = '$id_pegawai'";
    $result_nip_lama = mysqli_query($conn, $cek_nip_lama);
    $row = mysqli_fetch_assoc($result_nip_lama);
    $nip_lama = $row['nip'];

    if ($nip != $nip_lama) {
        $cek_nip_baru = "SELECT * FROM pegawai WHERE nip = '$nip'";
        $result_nip_baru = mysqli_query($conn, $cek_nip_baru);

        if (mysqli_num_rows($result_nip_baru) > 0) {
            echo "<script>alert('NIP sudah terdaftar, silakan gunakan NIP lain.'); window.location.href='pegawai.php';</script>";
            exit;
        }
    }

    $query = "UPDATE pegawai SET nama_pegawai='$nama_pegawai', nip='$nip', alamat='$alamat' WHERE id_pegawai='$id_pegawai'";
    if (mysqli_query($conn, $query)) {
        header("Location: pegawai.php");
    }
}
?>
