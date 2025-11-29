<?php
session_start();

if (!isset($_SESSION['id'])) {
  echo "<script>alert('Anda harus login terlebih dahulu.'); window.location='../login.php';</script>";
  exit();
}

include '../koneksi.php';

$sql_barang = "SELECT COUNT(*) AS jumlah_barang FROM inventaris WHERE jumlah > 0";
$result_barang = mysqli_query($conn, $sql_barang);
$data_barang = mysqli_fetch_assoc($result_barang);

$sql_peminjam = "SELECT COUNT(*) AS jumlah_peminjam FROM petugas WHERE level = 'peminjam'";
$result_peminjam = mysqli_query($conn, $sql_peminjam);
$data_peminjam = mysqli_fetch_assoc($result_peminjam);

$sql_pegawai = "SELECT COUNT(*) AS jumlah_pegawai FROM pegawai";
$result_pegawai = mysqli_query($conn, $sql_pegawai);
$data_pegawai = mysqli_fetch_assoc($result_pegawai);

$limit = 5; 
$page = isset($_GET['page']) ? $_GET['page'] : 1; 
$offset = ($page - 1) * $limit;


$sql = "SELECT * FROM peminjam LIMIT $limit OFFSET $offset";
$result = mysqli_query($conn, $sql);

$sql_total = "SELECT COUNT(*) AS total FROM peminjam";
$total_result = mysqli_query($conn, $sql_total);
$total_row = mysqli_fetch_assoc($total_result);
$total_data = $total_row['total'];
$total_pages = ceil($total_data / $limit); 

if (isset($_POST['action'])) {
    $id_peminjam = $_POST['id_peminjam'];

    if ($_POST['action'] == 'confirm') {
        $status_konfirmasi = 'Dikonfirmasi';
        $status_peminjam = 'dipinjamkan';

        $sql_peminjam = "SELECT * FROM peminjam WHERE id_peminjam = '$id_peminjam'";
        $result_peminjam = mysqli_query($conn, $sql_peminjam);
        $peminjam = mysqli_fetch_assoc($result_peminjam);

        $nama_barang = $peminjam['nama_barang'];
        $jumlah_pinjam = $peminjam['jumlah'];

        $sql_update_inventaris = "UPDATE inventaris SET jumlah = jumlah - '$jumlah_pinjam' WHERE nama = '$nama_barang'";
        mysqli_query($conn, $sql_update_inventaris);

    } elseif ($_POST['action'] == 'reject') {
        $status_konfirmasi = 'Ditolak';
        $status_peminjam = 'belum dipinjam';

    } elseif ($_POST['action'] == 'return') {
        $status_konfirmasi = 'Dikembalikan';
        $status_peminjam = 'dikembalikan';

        $sql_peminjam = "SELECT * FROM peminjam WHERE id_peminjam = '$id_peminjam'";
        $result_peminjam = mysqli_query($conn, $sql_peminjam);
        $peminjam = mysqli_fetch_assoc($result_peminjam);

        $nama_barang = $peminjam['nama_barang'];
        $jumlah_pinjam = $peminjam['jumlah'];

        $sql_update_inventaris = "UPDATE inventaris SET jumlah = jumlah + '$jumlah_pinjam' WHERE nama = '$nama_barang'";
        mysqli_query($conn, $sql_update_inventaris);
    }

    $sql_update = "UPDATE peminjam SET status_konfirmasi='$status_konfirmasi', status_peminjam='$status_peminjam' WHERE id_peminjam='$id_peminjam'";
    mysqli_query($conn, $sql_update);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="style/style.css">
    <script src="https://unpkg.com/akar-icons-fonts"></script>

</head>

<body class="ms-[80px] bg-gray-100">
    <div class="flex">
        <!-- Sidebar -->
   
            <?php
            include 'component/navbar.php';
            ?>

        <!-- Main content -->
        <div class="flex-1 p-6">
            <?php
                include 'component/user_card.php';
            ?>

           
<div class="container mx-auto p-6">
        <h1 class="text-2xl font-bold mb-6">Dashboard</h1>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white p-4 rounded shadow">
                <h2 class="text-xl font-semibold">Jumlah Barang Tersedia</h2>
                <p class="text-2xl font-bold"><?php echo $data_barang['jumlah_barang']; ?></p>
            </div>

            <div class="bg-white p-4 rounded shadow">
                <h2 class="text-xl font-semibold">Jumlah Peminjam</h2>
                <p class="text-2xl font-bold"><?php echo $data_peminjam['jumlah_peminjam']; ?></p>
            </div>

            <div class="bg-white p-4 rounded shadow">
                <h2 class="text-xl font-semibold">Jumlah Pegawai</h2>
                <p class="text-2xl font-bold"><?php echo $data_pegawai['jumlah_pegawai']; ?></p>
            </div>
        </div>
    </div>

            <!-- Verifikasi Pinjam Table -->
            <div class="mt-10">
  <h2 class="text-xl font-semibold text-gray-800 mb-4">Verifikasi Pinjam</h2>
  <div class="bg-white shadow-lg rounded-lg overflow-hidden">
    <table class="min-w-full table-auto border-collapse border border-gray-200">
      <thead class="bg-gray-100">
        <tr>
          <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600 uppercase tracking-wider border-b">No</th>
          <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600 uppercase tracking-wider border-b">Nama Peminjam</th>
          <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600 uppercase tracking-wider border-b">Nama Barang</th>
          <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600 uppercase tracking-wider border-b">Jumlah Pinjam</th>
          <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600 uppercase tracking-wider border-b">Tanggal Kembali</th>
          <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600 uppercase tracking-wider border-b">Aksi</th>
        </tr>
      </thead>
      <tbody class="bg-white divide-y divide-gray-200">
        <?php if ($result->num_rows > 0) : ?>
          <?php while($row = $result->fetch_assoc()) : ?>
            <tr class="hover:bg-gray-50 transition duration-150 ease-in-out">
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= $row['id_peminjam']; ?></td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= $row['nama_peminjam']; ?></td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= $row['nama_barang']; ?></td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= $row['jumlah']; ?></td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= $row['tanggal_kembali']; ?></td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 flex space-x-2">
                <form method="POST" action="">
                  <input type="hidden" name="id_peminjam" value="<?= $row['id_peminjam']; ?>">
                  <?php
                  if ($row['status_konfirmasi'] == 'Proses Pengembalian') {
                    echo '<button type="submit" name="action" value="return" class="bg-blue-500 text-white px-3 py-1 rounded-lg hover:bg-blue-600">Kembalikan</button>';
                  } elseif ($row['status_konfirmasi'] == 'Dikembalikan') {
                    echo '<button type="button" class="bg-gray-500 text-white px-3 py-1 rounded-lg" disabled>Selesai</button>';
                  } elseif ($row['status_konfirmasi'] == 'Dikonfirmasi') {
                    echo '<span class="text-yellow-500">Menunggu Pengembalian</span>';
                  } elseif ($row['status_konfirmasi'] == 'Ditolak') {
                    echo '<span class="text-red-600">Ditolak</span>';
                  } else {
                    echo '<button type="submit" name="action" value="confirm" class="bg-green-500 text-white px-3 py-1 rounded-lg hover:bg-green-600">Konfirmasi</button>';
                    echo '<button type="submit" name="action" value="reject" class="bg-red-500 text-white px-3 py-1 rounded-lg hover:bg-red-600">Tolak</button>';
                  }
                  ?>
                </form>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else : ?>
          <tr>
            <td colspan="6" class="px-6 py-4 text-center text-sm text-gray-500">Tidak ada data peminjam.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <!-- Pagination -->
  <div class="mt-4">
    <nav class="flex justify-between">
      <a href="?page=<?= max(1, $page - 1); ?>" class="px-4 py-2 bg-gray-300 text-gray-600 rounded-lg hover:bg-gray-400">Previous</a>
      <a href="?page=<?= min($total_pages, $page + 1); ?>" class="px-4 py-2 bg-gray-300 text-gray-600 rounded-lg hover:bg-gray-400">Next</a>
    </nav>
  </div>
</div>

        </div>
    </div>
</body>
</html>
