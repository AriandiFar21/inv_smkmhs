<?php
session_start();

if (!isset($_SESSION['id'])) {
    echo "<script>alert('Anda harus login terlebih dahulu.'); window.location='../login.php';</script>";
    exit();
}


$id_peminjam = 1; 
$id = $_SESSION['id'];

include '../koneksi.php';

$sql_available = "SELECT i.id_inventaris, i.nama, i.jumlah 
                  FROM inventaris i
                  LEFT JOIN detail_pinjam d ON i.id_inventaris = d.id_inventaris
                  LEFT JOIN peminjam p ON d.id_peminjam = p.id_peminjam
                  WHERE i.jumlah > 0 AND (d.id_peminjam IS NULL OR d.jumlah < i.jumlah)
                  GROUP BY i.id_inventaris";
$result_available = mysqli_query($conn, $sql_available);

$sql_borrowed = "SELECT * FROM peminjam WHERE id_petugas='$id'";
$result_borrowed = mysqli_query($conn, $sql_borrowed);

if(isset($_POST['action'])){
    $id_peminjam = $_POST['id_peminjam'];
    $status_konfirmasi = 'Proses Pengembalian';

    $sql = "UPDATE peminjam SET status_konfirmasi='$status_konfirmasi' WHERE id_peminjam='$id_peminjam'";
    $data = mysqli_query($conn, $sql);
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Peminjaman</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/akar-icons-fonts"></script>
    <link rel="stylesheet" href="style/style.css"></head>
<body>
    <div class="ms-[80px]">
    <div class="flex bg-gray-100" >
          <?php
            include 'component/navbar.php';
          ?>
        </div>

    <div class="container mx-auto px-4 py-8 m]">
        <?php
        include 'component/user_card.php';
        ?>
        <h2 class="text-xl font-semibold mb-4">Barang Tersedia</h2>
        <table class="min-w-full border-collapse block md:table mb-8">
            <thead class="block md:table-header-group">
                <tr class="border border-grey-500 md:border-none block md:table-row">
                    <th class="bg-gray-200 p-2 text-gray-600 font-bold md:border md:border-grey-500 text-left block md:table-cell">ID Inventaris</th>
                    <th class="bg-gray-200 p-2 text-gray-600 font-bold md:border md:border-grey-500 text-left block md:table-cell">Nama Barang</th>
                    <th class="bg-gray-200 p-2 text-gray-600 font-bold md:border md:border-grey-500 text-left block md:table-cell">Jumlah Tersedia</th>
                    <th class="bg-gray-200 p-2 text-gray-600 font-bold md:border md:border-grey-500 text-left block md:table-cell">Aksi</th>
                </tr>
            </thead>
            <tbody class="block md:table-row-group">
                <?php 
                if ($result_available->num_rows > 0) : ?>
                    <?php 
                    while($row = $result_available->fetch_assoc()) : ?>
                        <tr class="bg-white border border-grey-500 md:border-none block md:table-row">
                            <td class="p-2 md:border md:border-grey-500 text-left block md:table-cell"><?php echo $row['id_inventaris']; ?></td>
                            <td class="p-2 md:border md:border-grey-500 text-left block md:table-cell"><?php echo $row['nama']; ?></td>
                            <td class="p-2 md:border md:border-grey-500 text-left block md:table-cell"><?php echo $row['jumlah']; ?></td>
                            <td class="p-2 md:border md:border-grey-500 text-left block md:table-cell">
                                <a href="peminjaman.php?id_inventaris=<?php echo $row['id_inventaris']; ?>" class="bg-blue-500 text-white px-2 py-1 rounded">Pinjam</a>
                                <a href="detail.php?id_inventaris=<?php echo $row['id_inventaris']; ?>" class="bg-secondary text-white px-2 py-1 rounded">Detail</a>
                                </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else : ?>
                    <tr class="bg-white border border-grey-500 md:border-none block md:table-row">
                        <td colspan="4" class="p-2 md:border md:border-grey-500 text-left block md:table-cell">Tidak ada barang yang tersedia untuk dipinjam.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <h2 class="text-xl font-semibold mb-4">Barang Dipinjam</h2>
        <table class="min-w-full border-collapse block md:table">
            <thead class="block md:table-header-group">
                <tr class="border border-grey-500 md:border-none block md:table-row">
                    <th class="bg-gray-200 p-2 text-gray-600 font-bold md:border md:border-grey-500 text-left block md:table-cell">ID Peminjam</th>
                    <th class="bg-gray-200 p-2 text-gray-600 font-bold md:border md:border-grey-500 text-left block md:table-cell">Tanggal Pinjam</th>
                    <th class="bg-gray-200 p-2 text-gray-600 font-bold md:border md:border-grey-500 text-left block md:table-cell">Tanggal Kembali</th>
                    <th class="bg-gray-200 p-2 text-gray-600 font-bold md:border md:border-grey-500 text-left block md:table-cell">Status Peminjam</th>
                    <th class="bg-gray-200 p-2 text-gray-600 font-bold md:border md:border-grey-500 text-left block md:table-cell">Nama Peminjam</th>
                    <th class="bg-gray-200 p-2 text-gray-600 font-bold md:border md:border-grey-500 text-left block md:table-cell">Kelas</th>
                    <th class="bg-gray-200 p-2 text-gray-600 font-bold md:border md:border-grey-500 text-left block md:table-cell">Barang Di Pinjam</th>
                    <th class="bg-gray-200 p-2 text-gray-600 font-bold md:border md:border-grey-500 text-left block md:table-cell">Nama Petugas</th>
                    <th class="bg-gray-200 p-2 text-gray-600 font-bold md:border md:border-grey-500 text-left block md:table-cell">Status Konfirmasi</th>
                </tr>
            </thead>
            <tbody class="block md:table-row-group">
    <?php if ($result_borrowed->num_rows > 0) : ?>
        <?php while ($row = $result_borrowed->fetch_assoc()) : ?>
            <tr class="bg-white border border-grey-500 md:border-none block md:table-row">
                <td class="p-2 md:border md:border-grey-500 text-left block md:table-cell"><?php echo $row['id_peminjam']; ?></td>
                <td class="p-2 md:border md:border-grey-500 text-left block md:table-cell"><?php echo $row['tanggal_peminjam']; ?></td>
                <td class="p-2 md:border md:border-grey-500 text-left block md:table-cell"><?php echo $row['tanggal_kembali']; ?></td>
                <td class="p-2 md:border md:border-grey-500 text-left block md:table-cell"><?php echo $row['status_peminjam']; ?></td>
                <td class="p-2 md:border md:border-grey-500 text-left block md:table-cell"><?php echo $row['nama_peminjam']; ?></td>
                <td class="p-2 md:border md:border-grey-500 text-left block md:table-cell"><?php echo $row['kelas']; ?></td>
                <td class="p-2 md:border md:border-grey-500 text-left block md:table-cell"><?php echo $row['nama_barang']; ?></td>
                <td class="p-2 md:border md:border-grey-500 text-left block md:table-cell"><?php echo $row['nama_pegawai']; ?></td>
                <td class="p-2 md:border md:border-grey-500 text-left block md:table-cell">
                    <?php echo $row['status_konfirmasi']; ?>
                    
                    <?php if ($row['status_konfirmasi'] == 'Dikonfirmasi') : ?>
                        <form method="POST" action="">
                            <input type="hidden" name="id_peminjam" value="<?php echo $row['id_peminjam']; ?>">
                            <button type="submit" name="action" value="return" class="bg-blue-500 text-white px-4 py-2 rounded mt-2">Kembalikan</button>
                        </form>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>
    <?php else : ?>
        <tr class="bg-white border border-grey-500 md:border-none block md:table-row">
            <td colspan="9" class="p-2 md:border md:border-grey-500 text-left block md:table-cell">Tidak ada barang yang dipinjam.</td>
        </tr>
    <?php endif; ?>
</tbody>

        </table>
    </div>
    </div>
    </div>
</body>
</html>