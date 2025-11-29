<?php
session_start();
include '../koneksi.php';

$id_inventaris = $_GET['id_inventaris'];

// Query untuk mengambil detail inventaris dan detail pinjam
$sql_detail = "SELECT i.*, d.jumlah AS jumlah_pinjam, d.id_peminjam 
               FROM inventaris i 
               LEFT JOIN detail_pinjam d ON i.id_inventaris = d.id_inventaris 
               WHERE i.id_inventaris = '$id_inventaris'";
$result_detail = mysqli_query($conn, $sql_detail);
$barang = mysqli_fetch_assoc($result_detail);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/akar-icons-fonts"></script>
    <link rel="stylesheet" href="style/style.css">
</head>
<body>
    <div class="container mx-auto px-4 py-8">
        <?php
        include 'component/navbar.php';
        ?>
        <h1 class="text-2xl font-semibold mb-4 ms-[80px]">Detail Barang</h1>
        
        <div class="bg-white p-4 rounded shadow-md ms-[80px]">
            <h2 class="text-xl font-bold"><?php echo $barang['nama']; ?></h2>
            <p><strong>ID Inventaris:</strong> <?php echo $barang['id_inventaris']; ?></p>
            <p><strong>Kondisi:</strong> <?php echo $barang['kondisi']; ?></p>
            <p><strong>Keterangan:</strong> <?php echo $barang['keterangan']; ?></p>
            <p><strong>Jumlah Tersedia:</strong> <?php echo $barang['jumlah']; ?></p>
            <a href="index.php" class="bg-blue-500 text-white px-4 py-2 rounded mt-4 inline-block">Kembali</a>
        </div>
    </div>
</body>
</html>
