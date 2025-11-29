<?php
session_start();

if (!isset($_SESSION['id'])) {
  echo "<script>alert('Anda harus login terlebih dahulu.'); window.location='../login.php';</script>";
  exit();
}

include '../koneksi.php';

$limit = 5; 
$page = isset($_GET['page']) ? $_GET['page'] : 1; 
$offset = ($page - 1) * $limit; 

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
    if (mysqli_query($conn, $sql_update)) {
    }
}

$sql = "SELECT * FROM peminjam LIMIT $limit OFFSET $offset";
$result = mysqli_query($conn, $sql);

$sql_count = "SELECT COUNT(*) AS total FROM peminjam";
$count_result = mysqli_query($conn, $sql_count);
$total_data = mysqli_fetch_assoc($count_result)['total'];
$total_pages = ceil($total_data / $limit);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Peminjaman</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/akar-icons-fonts"></script>
    <link rel="stylesheet" href="style/style.css">
    <style>
    @media print {
        body {
            margin: 0;
            padding: 20px;
            position: relative;
        }
        .no-print {
            display: none;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #000;
            padding: 10px;
            text-align: left;
        }
        h1 {
            text-align: center;
        }
        .sidebar {
            display: none;
        }
        .cards {
            display: none;
        }
        .hide-print {
            display: none; 
        }
    }
</style>

</head>
<body class="bg-gray-100]">


<aside class="sidebar">
      <div class="header">
        <img src="https://multistudi.sch.id/wp-content/uploads/2021/07/Logo-MHS-PNG35.png" />
        <h1>Website Iventaris</h1>
      </div>
      <nav>
        <a href="index.php">
          <i class="ai-search"></i>
          <p>Dashboard</p>
        </a>
        <a href="inventaris.php">
          <i class="ai-home"></i>
          <p>Inventaris</p>
        </a>
        <a href="konfirmasi.php">
          <i class="ai-folder"></i>
          <p>Konfirmasi</p>
        </a>
        <a href="jenis.php">
          <i class="ai-person"></i>
          <p>Jenis</p>
        </a>
        <a href="ruang.php">
          <i class="ai-envelope"></i>
          <p>Ruang</p>
        </a>
        <a href="pegawai.php">
            <i class="ai-dashboard"></i>
            <p>Pegawai</p>
          </a>
        <a href="user.php">
            <i class="ai-gear"></i>
            <p>Daftar User</p>
          </a>
      </nav>
</aside>

    
    <div class="flex-1 p-6">

<div class="cards ms-[70px]">
<div class="flex justify-between">
  <div>
    <h1 class="text-2xl font-semibold text-gray-800">Dashboard Admin</h1>
  </div>
  <div class="flex items-center me-[20px] mt-[10px]">
    <div class="relative inline-block text-left">
      <span class="rounded-md shadow-sm">
        <button
          id="dropdownButton"
          class="inline-flex justify-center w-full px-4 py-2 text-sm font-medium leading-5 text-gray-700 transition duration-150 ease-in-out bg-white border border-gray-300 rounded-md hover:text-gray-500 focus:outline-none focus:border-blue-300 focus:shadow-outline-blue active:bg-gray-50 active:text-gray-800"
          type="button"
        >
          <div class="flex items-center">
            <span class="relative inline-block">
              <img
                src="https://static.vecteezy.com/system/resources/thumbnails/002/387/693/small_2x/user-profile-icon-free-vector.jpg"
                class="object-cover w-10 h-10 rounded-full"
              />
              <span
                class="absolute animate-pulse top-0 right-0 w-4 h-4 bg-green-500 border-2 border-white rounded-full"
              ></span>
            </span>
            <span class="ml-3"><?=$_SESSION['nama_petugas'] ?> | Admin</span>
          </div>

          <svg
            class="w-5 h-5 ml-2 -mr-1"
            viewBox="0 0 20 20"
            fill="currentColor"
          >
            <path
              fill-rule="evenodd"
              d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
              clip-rule="evenodd"
            ></path>
          </svg>
        </button>
      </span>
      <div
        id="dropdownMenu"
        class="hidden absolute right-0 w-56 mt-2 origin-top-right bg-white border border-gray-200 divide-y divide-gray-100 rounded-md shadow-lg outline-none"
      >
        <div class="px-4 py-3">
          <p class="text-sm leading-5">Signed in as</p>
          <p class="text-sm font-medium leading-5 text-gray-900 truncate">
            Nama : <?=$_SESSION['nama_petugas'] ?>
          </p>
        </div>
        <div class="py-1">
          <a
            href="javascript:void(0)"
            class="text-gray-700 flex justify-between w-full px-4 py-2 text-sm leading-5 text-left"
            >Account settings</a
          >
          <span
            class="flex justify-between w-full px-4 py-2 text-sm leading-5 text-left text-gray-700 cursor-not-allowed opacity-50"
            aria-disabled="true"
            >Fitur Tambahan (Nanti)</span
          >
          <div class="py-1">
            <a
              href="../logout.php"
              class="text-gray-700 flex justify-between w-full px-4 py-2 text-sm leading-5 text-left"
              >Sign out</a
            >
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  const dropdownButton = document.getElementById('dropdownButton');
  const dropdownMenu = document.getElementById('dropdownMenu');

  // Toggle dropdown menu
  dropdownButton.addEventListener('click', () => {
    dropdownMenu.classList.toggle('hidden');
  });

  // Close dropdown if clicked outside
  window.addEventListener('click', (e) => {
    if (!dropdownButton.contains(e.target)) {
      dropdownMenu.classList.add('hidden');
    }
  });
</script>

    
</div>

    <div class="ms-[70px]">

   
        <h1 class="text-2xl font-bold mb-4 text-center">Laporan Konfirmasi Peminjaman</h1>
        <button class="no-print bg-blue-500 text-white px-4 py-2 rounded" onclick="window.print()">Cetak Laporan</button>

        <table class="min-w-full border-collapse block md:table mt-4 shadow-lg rounded-lg overflow-hidden">
            <thead class="block md:table-header-group bg-gray-200">
                <tr class="border-b border-gray-300">
                    <th class="p-4 text-gray-700 font-bold text-left hide-print">ID Peminjam</th>
                    <th class="p-4 text-gray-700 font-bold text-left">Tanggal Peminjam</th>
                    <th class="p-4 text-gray-700 font-bold text-left">Tanggal Kembali</th>
                    <th class="p-4 text-gray-700 font-bold text-left hide-print">Status Peminjam</th>
                    <th class="p-4 text-gray-700 font-bold text-left">Nama Peminjam</th>
                    <th class="p-4 text-gray-700 font-bold text-left">Barang Dipinjam</th>
                    <th class="p-4 text-gray-700 font-bold text-left">Kelas</th>
                    <th class="p-4 text-gray-700 font-bold text-left hide-print">Status Konfirmasi</th>
                    <th class="p-4 text-gray-700 font-bold text-left">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white">
                <?php if ($result->num_rows > 0) : ?>
                    <?php while($row = $result->fetch_assoc()) : ?>
                        <tr class="hover:bg-gray-100 transition-colors duration-150">
                            <td class="p-4 border-b text-gray-600 hide-print"><?= $row['id_peminjam']; ?></td>
                            <td class="p-4 border-b text-gray-600"><?= $row['tanggal_peminjam']; ?></td>
                            <td class="p-4 border-b text-gray-600"><?= $row['tanggal_kembali']; ?></td>
                            <td class="p-4 border-b text-gray-600 hide-print"><?= $row['status_peminjam']; ?></td>
                            <td class="p-4 border-b text-gray-600"><?= $row['nama_peminjam']; ?></td>
                            <td class="p-4 border-b text-gray-600"><?= $row['nama_barang']; ?></td>
                            <td class="p-4 border-b text-gray-600"><?= $row['kelas']; ?></td>
                            <td class="p-4 border-b hide-print">
                                <?php if ($row['status_konfirmasi'] == 'Proses Pengembalian'): ?>
                                    <span class="bg-blue-100 text-blue-600 px-3 py-1 rounded-full">Proses Pengembalian</span>
                                <?php elseif ($row['status_konfirmasi'] == 'Dikembalikan'): ?>
                                    <span class="bg-green-100 text-green-600 px-3 py-1 rounded-full">Dikembalikan</span>
                                <?php elseif ($row['status_konfirmasi'] == 'Dikonfirmasi'): ?>
                                    <span class="bg-yellow-100 text-yellow-600 px-3 py-1 rounded-full">Menunggu Pengembalian</span>
                                <?php elseif ($row['status_konfirmasi'] == 'Ditolak'): ?>
                                    <span class="bg-red-100 text-red-600 px-3 py-1 rounded-full">Ditolak</span>
                                <?php else: ?>
                                    <span class="bg-gray-100 text-gray-600 px-3 py-1 rounded-full">Belum Dikonfirmasi</span>
                                <?php endif; ?>
                            </td>
                            <td class="p-4 border-b">
                                <form method="POST" action="" class="flex space-x-2">
                                    <input type="hidden" name="id_peminjam" value="<?= $row['id_peminjam']; ?>">
                                    <?php if ($row['status_konfirmasi'] == 'Proses Pengembalian'): ?>
                                        <button type="submit" name="action" value="return" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Kembalikan</button>
                                    <?php elseif ($row['status_konfirmasi'] == 'Dikembalikan'): ?>
                                        <button type="button" class="bg-gray-500 text-white px-4 py-2 rounded" disabled>Selesai</button>
                                    <?php elseif ($row['status_konfirmasi'] == 'Dikonfirmasi'): ?>
                                        <span class="text-yellow-500">Menunggu Pengembalian</span>
                                    <?php elseif ($row['status_konfirmasi'] == 'Ditolak'): ?>
                                        <span class="text-red-600">Ditolak</span>
                                    <?php else: ?>
                                        <button type="submit" name="action" value="confirm" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">Konfirmasi</button>
                                        <button type="submit" name="action" value="reject" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">Tolak</button>
                                    <?php endif; ?>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="9" class="p-4 border-b text-center text-gray-500">Tidak ada data peminjam.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>


        <div class="mt-4 flex justify-between items-center hide-print">
            <a href="?page=<?= max(1, $page - 1); ?>" class="px-4 py-2 bg-gray-300 text-gray-600 rounded ms-[160px] hide-print <?= $page == 1 ? 'opacity-50 cursor-not-allowed' : 'hover:bg-gray-400'; ?>">Previous</a>
            <span class="px-4 py-2 text-gray-600 hide-print">Halaman <?= $page; ?> dari <?= $total_pages; ?></span>
            <a href="?page=<?= min($total_pages, $page + 1); ?>" class="px-4 py-2 bg-gray-300 text-gray-600 rounded hide-print <?= $page == $total_pages ? 'opacity-50 cursor-not-allowed' : 'hover:bg-gray-400'; ?>">Next</a>
        </div>
    </div>
</div>
</div>

    