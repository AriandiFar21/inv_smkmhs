<?php
session_start();

if (!isset($_SESSION['id'])) {
    echo "<script>alert('Anda harus login terlebih dahulu.'); window.location='../login.php';</script>";
    exit();
}

include '../koneksi.php';

$id_petugas = $_SESSION['id'];
$id_inventaris = $_GET['id_inventaris'];

$sqlpetugas = "SELECT * FROM petugas WHERE id_petugas = '$id_petugas'";
$resultpetugas = mysqli_query($conn, $sqlpetugas);
$petugas = mysqli_fetch_assoc($resultpetugas);

$sqlPegawai = "SELECT * FROM pegawai";
$resultPegawai = mysqli_query($conn, $sqlPegawai);

$sqlinventaris = "SELECT * FROM inventaris WHERE id_inventaris = '$id_inventaris'";
$resultinventaris = mysqli_query($conn, $sqlinventaris);
$barang = mysqli_fetch_assoc($resultinventaris);

$sqlruang = "SELECT * FROM ruang";
$resultruang = mysqli_query($conn, $sqlruang);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_inventaris = $_POST['id_inventaris'];
    $jumlah = $_POST['jumlah'];
    $tanggal_peminjam = date('Y-m-d');
    $tanggal_kembali = $_POST['tanggal_kembali'];
    $nama_pegawai = $_POST['nama_pegawai'];
    $status_peminjam = 'Dipinjam';
    $nama_peminjam = $_POST['nama_peminjam'];
    $kelas = $_POST['kelas'];
    $id_petugas = $_POST['id_petugas'];
    $status_konfirmasi = 'Pending';
    $nama_barang = $_POST['nama_barang'];

    $insertPeminjam = "INSERT INTO peminjam (tanggal_peminjam, tanggal_kembali, status_peminjam, nama_peminjam, kelas, id_petugas, status_konfirmasi, nama_pegawai, nama_barang, jumlah) 
                        VALUES ('$tanggal_peminjam', '$tanggal_kembali', '$status_peminjam', '$nama_peminjam', '$kelas', '$id_petugas', '$status_konfirmasi', '$nama_pegawai', '$nama_barang', '$jumlah')";

    if (mysqli_query($conn, $insertPeminjam)) {
        header("location:index.php");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peminjaman Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-2xl font-bold mb-4">Peminjaman Barang</h1>

        <?php if ($barang): ?>
            <form method="POST" action="">
                <input type="hidden" name="id_inventaris" value="<?php echo $barang['id_inventaris']; ?>">
                <input type="hidden" name="id_petugas" value="<?php echo $petugas['id_petugas']; ?>">

                <div class="mb-4">
                    <label class="block text-gray-700">Nama Barang</label>
                    <input type="text" name="nama_barang" class="border border-gray-300 p-2 w-full" value="<?php echo $barang['nama']; ?>" readonly>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700">Jumlah Tersedia</label>
                    <input type="text" class="border border-gray-300 p-2 w-full" value="<?php echo $barang['jumlah']; ?>" readonly>
                </div>

                <div class="mb-4">
                <label class="block text-gray-700">Jumlah yang Ingin Dipinjam</label>
                <input type="number" name="jumlah" class="border border-gray-300 p-2 w-full" min="1" max="<?php echo $barang['jumlah']; ?>" required 
                oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700">Tanggal Kembali</label>
                    <input type="date" min="<?= date(format: 'Y-m-d') ?>"  name="tanggal_kembali" class="border border-gray-300 p-2 w-full" required>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700">Nama Peminjam:</label>
                    <input type="text" class="border border-gray-300 p-2 w-full" name="nama_peminjam" value="<?php echo $petugas['username']; ?>" readonly>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700">Nama Ruang:</label>
                    <select class="border border-gray-300 p-2 w-full" name="kelas" required>
                        <?php while ($row = mysqli_fetch_assoc($resultruang)) : ?>
                            <option value="<?php echo $row['nama_ruang']; ?>"><?php echo $row['nama_ruang']; ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700">Nama Pegawai:</label>
                    <select class="border border-gray-300 p-2 w-full" name="nama_pegawai" required>
                        <?php while ($row = mysqli_fetch_assoc($resultPegawai)) : ?>
                            <option value="<?php echo $row['nama_pegawai']; ?>"><?php echo $row['nama_pegawai']; ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Pinjam</button>
            </form>
        <?php else: ?>
            <p>Barang tidak ditemukan atau tidak tersedia untuk dipinjam.</p>
        <?php endif; ?>
    </div>
</body>
</html>
