<?php
session_start();
include '../koneksi.php';

$sql = "SELECT * FROM jenis";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Daftar Jenis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/akar-icons-fonts"></script>
    <link rel="stylesheet" href="style/style.css">
</head>
<body>
    <div class="flex ms-[100px]">
        <?php
        include 'component/navbar.php';
        ?>
        <div class="container my-5">
            <?php
            include 'component/user_card.php';
            ?>  
            <h1 class="text-2xl font-bold mb-4 text-center">Daftar Jenis</h1>

            <!-- Tombol untuk membuka modal tambah jenis -->
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahJenisModal">
                Tambah Jenis
            </button>

            <!-- Tabel data jenis -->
            <table class="min-w-full border-collapse block md:table mt-4">
                <thead class="block md:table-header-group">
                    <tr class="border border-grey-500 md:border-none block md:table-row">
                        <th class="bg-gray-200 p-2 text-gray-600 font-bold md:border md:border-grey-500 text-left">ID Jenis</th>
                        <th class="bg-gray-200 p-2 text-gray-600 font-bold md:border md:border-grey-500 text-left">Nama Jenis</th>
                        <th class="bg-gray-200 p-2 text-gray-600 font-bold md:border md:border-grey-500 text-left">Kode Jenis</th>
                        <th class="bg-gray-200 p-2 text-gray-600 font-bold md:border md:border-grey-500 text-left">Keterangan</th>
                        <th class="bg-gray-200 p-2 text-gray-600 font-bold md:border md:border-grey-500 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0) : ?>
                        <?php while ($row = $result->fetch_assoc()) : ?>
                            <tr>
                                <td><?php echo $row['id_jenis']; ?></td>
                                <td><?php echo $row['nama_jenis']; ?></td>
                                <td><?php echo $row['kode_jenis']; ?></td>
                                <td><?php echo $row['keterangan']; ?></td>
                                <td>
                                    <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#editJenisModal-<?php echo $row['id_jenis']; ?>">
                                        Edit
                                    </button>
                                    <a href="delete_jenis.php?id=<?php echo $row['id_jenis']; ?>" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                                </td>
                            </tr>

                            <!-- Modal Edit Jenis -->
                            <div class="modal fade" id="editJenisModal-<?php echo $row['id_jenis']; ?>" tabindex="-1" aria-labelledby="editJenisModalLabel-<?php echo $row['id_jenis']; ?>" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="editJenisModalLabel-<?php echo $row['id_jenis']; ?>">Edit Jenis</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <form action="edit_jenis.php" method="post">
                                                <input type="hidden" name="id_jenis" value="<?php echo $row['id_jenis']; ?>">
                                                <div class="mb-3">
                                                    <label for="nama_jenis" class="form-label">Nama Jenis</label>
                                                    <input type="text" class="form-control" id="nama_jenis" name="nama_jenis" value="<?php echo $row['nama_jenis']; ?>">
                                                </div>
                                                <div class="mb-3">
                                                    <label for="kode_jenis" class="form-label">Kode Jenis</label>
                                                    <input type="text" class="form-control" id="kode_jenis" name="kode_jenis" value="<?php echo $row['kode_jenis']; ?>">
                                                </div>
                                                <div class="mb-3">
                                                    <label for="keterangan" class="form-label">Keterangan</label>
                                                    <textarea class="form-control" id="keterangan" name="keterangan"><?php echo $row['keterangan']; ?></textarea>
                                                </div>
                                                <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="5">Tidak ada data jenis.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <!-- Modal Tambah Jenis -->
            <div class="modal fade" id="tambahJenisModal" tabindex="-1" aria-labelledby="tambahJenisModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="tambahJenisModalLabel">Tambah Jenis</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form action="tambah_jenis.php" method="post">
                                <div class="mb-3">
                                    <label for="nama_jenis" class="form-label">Nama Jenis</label>
                                    <input type="text" class="form-control" id="nama_jenis" name="nama_jenis" required>
                                </div>
                                <div class="mb-3">
                                    <label for="kode_jenis" class="form-label">Kode Jenis</label>
                                    <input type="text" class="form-control" id="kode_jenis" name="kode_jenis" required>
                                </div>
                                <div class="mb-3">
                                    <label for="keterangan" class="form-label">Keterangan</label>
                                    <textarea class="form-control" id="keterangan" name="keterangan" required></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary">Tambah Jenis</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
$conn->close();
?>
