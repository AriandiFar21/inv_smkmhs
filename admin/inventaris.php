<?php
session_start();
include '../koneksi.php';
$sqljenis = "SELECT * FROM jenis";
$datajenis = mysqli_query($conn, $sqljenis);

$sqlPegawai = "SELECT * FROM pegawai";
$resultPegawai = mysqli_query($conn, $sqlPegawai);

$sqlruang = "SELECT * FROM ruang";
$dataruang = mysqli_query($conn, $sqlruang);

$sql = "SELECT 
            i.id_inventaris, 
            i.nama, 
            i.kondisi, 
            i.keterangan, 
            i.jumlah, 
            j.nama_jenis, 
            i.tanggal_register, 
            i.kode_inventaris, 
            p.nama_pegawai, 
            i.id_jenis, 
            i.id_pegawai 
        FROM inventaris i
        LEFT JOIN jenis j ON i.id_jenis = j.id_jenis
        LEFT JOIN pegawai p ON i.id_pegawai = p.id_pegawai";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Inventaris</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/akar-icons-fonts"></script>
    <link rel="stylesheet" href="style/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="flex ms-[80px]">
        <?php
        include 'component/navbar.php';
        ?>
        <div class="container my-5">
        <?php
        include 'component/user_card.php';
        ?>
            <h1 class="text-2xl text-center font-bold mb-4">Daftar Inventaris</h1>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahInventarisModal">
                Tambah Inventaris
            </button>

        <table class="min-w-full border-collapse block md:table mt-4 shadow-lg rounded-lg overflow-hidden">
            <thead class="block md:table-header-group bg-gray-200">
                <tr class="md:table-row border-b border-gray-300">
                    <th class="p-3 text-gray-700 font-bold md:border md:border-gray-300 text-left">ID Inventaris</th>
                    <th class="p-3 text-gray-700 font-bold md:border md:border-gray-300 text-left">Nama Barang</th>
                    <th class="p-3 text-gray-700 font-bold md:border md:border-gray-300 text-left">Kondisi</th>
                    <th class="p-3 text-gray-700 font-bold md:border md:border-gray-300 text-left">Keterangan</th>
                    <th class="p-3 text-gray-700 font-bold md:border md:border-gray-300 text-left">Jumlah</th>
                    <th class="p-3 text-gray-700 font-bold md:border md:border-gray-300 text-left">Jenis</th>
                    <th class="p-3 text-gray-700 font-bold md:border md:border-gray-300 text-left">Tanggal Register</th>
                    <th class="p-3 text-gray-700 font-bold md:border md:border-gray-300 text-left">Kode Inventaris</th>
                    <th class="p-3 text-gray-700 font-bold md:border md:border-gray-300 text-left">Nama Pegawai</th>
                    <th class="p-3 text-gray-700 font-bold md:border md:border-gray-300 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody class="block md:table-row-group bg-white">
                <?php if ($result->num_rows > 0) : ?>
                    <?php while($row = $result->fetch_assoc()) : ?>
                        <tr class="md:table-row border-b border-gray-200 hover:bg-gray-50 transition-colors duration-150 ease-in-out">
                            <td class="p-3 text-gray-600 md:border md:border-gray-300"><?= $row['id_inventaris']; ?></td>
                            <td class="p-3 text-gray-600 md:border md:border-gray-300"><?= $row['nama']; ?></td>
                            <td class="p-3 text-gray-600 md:border md:border-gray-300"><?= $row['kondisi']; ?></td>
                            <td class="p-3 text-gray-600 md:border md:border-gray-300"><?= $row['keterangan']; ?></td>
                            <td class="p-3 text-gray-600 md:border md:border-gray-300"><?= $row['jumlah']; ?></td>
                            <td class="p-3 text-gray-600 md:border md:border-gray-300"><?= $row['nama_jenis']; ?></td>
                            <td class="p-3 text-gray-600 md:border md:border-gray-300"><?= $row['tanggal_register']; ?></td>
                            <td class="p-3 text-gray-600 md:border md:border-gray-300"><?= $row['kode_inventaris']; ?></td>
                            <td class="p-3 text-gray-600 md:border md:border-gray-300"><?= $row['nama_pegawai']; ?></td>
                            <td class="p-3 flex justify-center space-x-2">
                                <!-- Button to trigger edit modal -->
                                <button type="button" class="bg-yellow-500 text-white px-4 py-2 rounded-lg hover:bg-yellow-600 focus:outline-none" data-bs-toggle="modal" data-bs-target="#editInventarisModal-<?php echo $row['id_inventaris']; ?>">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <!-- Button to delete -->
                                <a href="delete_inventaris.php?id=<?php echo $row['id_inventaris']; ?>" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 focus:outline-none" onclick="return confirm('Yakin ingin menghapus data ini?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>

                        <!-- Modal Edit Inventaris -->
                        <div class="modal fade" id="editInventarisModal-<?php echo $row['id_inventaris']; ?>" tabindex="-1" aria-labelledby="editInventarisModalLabel-<?php echo $row['id_inventaris']; ?>" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editInventarisModalLabel-<?php echo $row['id_inventaris']; ?>">Edit Inventaris</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="edit_inventaris.php" method="post">
                    <input type="hidden" name="id_inventaris" value="<?php echo $row['id_inventaris']; ?>">
                    <div class="mb-4">
                        <label for="nama" class="block text-sm font-medium text-gray-700">Nama Barang</label>
                        <input type="text" class="form-control" id="nama" name="nama" value="<?php echo $row['nama']; ?>" required>
                    </div>
                    <div class="mb-4">
                        <label for="kondisi" class="block text-sm font-medium text-gray-700">Kondisi</label>
                        <input type="text" class="form-control" id="kondisi" name="kondisi" value="<?php echo $row['kondisi']; ?>" required>
                    </div>
                    <div class="mb-4">
                        <label for="keterangan" class="block text-sm font-medium text-gray-700">Keterangan</label>
                        <textarea class="form-control" id="keterangan" name="keterangan" required><?php echo $row['keterangan']; ?></textarea>
                    </div>
                    <div class="mb-4">
                        <label for="jumlah" class="block text-sm font-medium text-gray-700">Jumlah</label>
                        <input type="number" class="form-control" id="jumlah" name="jumlah" value="<?php echo $row['jumlah']; ?>" required>
                    </div>
                    <div class="mb-4">
                        <label for="id_jenis" class="block text-sm font-medium text-gray-700">Jenis Barang</label>
                        <select name="id_jenis" class="form-select" required>
                            <?php
                            mysqli_data_seek($datajenis, 0);
                            while ($jenis = mysqli_fetch_assoc($datajenis)) :
                            ?>
                                <option value="<?php echo $jenis['id_jenis']; ?>" <?php if ($jenis['id_jenis'] == $row['id_jenis']) echo 'selected'; ?>>
                                    <?php echo $jenis['nama_jenis']; ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label for="tanggal_register" class="block text-sm font-medium text-gray-700">Tanggal Register</label>
                        <input type="date" class="form-control" name="tanggal_register" value="<?php echo $row['tanggal_register']; ?>" required>
                    </div>
                    <div class="mb-4">
                        <label for="kode_inventaris" class="block text-sm font-medium text-gray-700">Kode Inventaris</label>
                        <select name="kode_inventaris" class="form-select" required>
                            <option value="INV-001" <?php if ($row['kode_inventaris'] == 'INV-001') echo 'selected'; ?>>INV-001 (Khusus Perlengkapan Lab Computer)</option>
                            <option value="INV-002" <?php if ($row['kode_inventaris'] == 'INV-002') echo 'selected'; ?>>INV-002 (Khusus Alat Belajar)</option>
                            <option value="INV-003" <?php if ($row['kode_inventaris'] == 'INV-003') echo 'selected'; ?>>INV-003 (Khusus Alat Kebersihan)</option>
                            <option value="INV-004" <?php if ($row['kode_inventaris'] == 'INV-004') echo 'selected'; ?>>INV-004 (Khusus Alat Informasi)</option>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label for="id_pegawai" class="block text-sm font-medium text-gray-700">Nama Pegawai</label>
                        <select name="id_pegawai" class="form-select" required>
                            <?php
                            mysqli_data_seek($resultPegawai, 0);
                            while ($pegawai = mysqli_fetch_assoc($resultPegawai)) :
                            ?>
                                <option value="<?php echo $pegawai['id_pegawai']; ?>" <?php if ($pegawai['id_pegawai'] == $row['id_pegawai']) echo 'selected'; ?>>
                                    <?php echo $pegawai['nama_pegawai']; ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-md">Simpan Perubahan</button>
                </form>
            </div>
        </div>
    </div>
</div>

                    <?php endwhile; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="10" class="text-center py-4">Tidak ada data inventaris</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    </div>

  
<!-- Tambah Inventaris Modal -->
<div class="modal fade" id="tambahInventarisModal" tabindex="-1" aria-labelledby="tambahInventarisModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="tambahInventarisModalLabel">Tambah Inventaris</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="form_inventaris.php" method="post">
                    <div class="mb-4">
                        <label for="nama" class="block text-sm font-medium text-gray-700">Nama Barang</label>
                        <input type="text" class="form-control" id="nama" name="nama" required>
                    </div>
                    <div class="mb-4">
                        <label for="kondisi" class="block text-sm font-medium text-gray-700">Kondisi</label>
                        <input type="text" class="form-control" id="kondisi" name="kondisi" required>
                    </div>
                    <div class="mb-4">
                        <label for="keterangan" class="block text-sm font-medium text-gray-700">Keterangan</label>
                        <textarea class="form-control" id="keterangan" name="keterangan" required></textarea>
                    </div>
                    <div class="mb-4">
                        <label for="jumlah" class="block text-sm font-medium text-gray-700">Jumlah</label>
                        <input type="number" class="form-control" id="jumlah" name="jumlah" required>
                    </div>
                    <div class="mb-4">
                        <label for="id_jenis" class="block text-sm font-medium text-gray-700">Jenis Barang</label>
                        <select name="id_jenis" class="form-select" required>
                            <?php 
                            mysqli_data_seek($datajenis, 0); // Reset pointer ke awal
                            while ($jenis = mysqli_fetch_assoc($datajenis)) : 
                            ?>
                                <option value="<?php echo $jenis['id_jenis']; ?>"><?php echo $jenis['nama_jenis']; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label for="tanggal_register" class="block text-sm font-medium text-gray-700">Tanggal Register</label>
                        <input type="date" class="form-control" name="tanggal_register" required>
                    </div>
                    <div class="mb-4">
                        <label for="kode_inventaris" class="block text-sm font-medium text-gray-700">Kode Inventaris</label>
                        <select name="kode_inventaris" class="form-select" required>
                            <option value="INV-001">INV-001 (Khusus Perlengkapan Lab Computer)</option>
                            <option value="INV-002">INV-002 (Khusus Alat Belajar)</option>
                            <option value="INV-003">INV-003 (Khusus Alat Kebersihan)</option>
                            <option value="INV-004">INV-004 (Khusus Alat Informasi)</option>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label for="id_pegawai" class="block text-sm font-medium text-gray-700">Nama Pegawai</label>
                        <select name="id_pegawai" class="form-select" required>
                            <?php 
                            mysqli_data_seek($resultPegawai, 0); // Reset pointer ke awal
                            while ($pegawai = mysqli_fetch_assoc($resultPegawai)) : 
                            ?>
                                <option value="<?php echo $pegawai['id_pegawai']; ?>"><?php echo $pegawai['nama_pegawai']; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-md">Tambah Inventaris</button>
                </form>
            </div>
        </div>
    </div>
</div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
