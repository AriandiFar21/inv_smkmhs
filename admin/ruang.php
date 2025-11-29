<?php
session_start();
include '../koneksi.php';

$sql = "SELECT * FROM ruang";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Daftar Ruangan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/akar-icons-fonts"></script>
    <link rel="stylesheet" href="style/style.css">
</head> 
<body>
    <div class="flex ms-[80px]">
       <?php
        include 'component/navbar.php';
       ?>
        <div class="container flex-grow-1 p-4">
            <?php
            include 'component/user_card.php';
            ?>
            <h1 class="text-2xl font-bold mb-4 text-center">Daftar Ruangan</h1>
            
            <button type="button" class="btn btn-primary mb-4" data-bs-toggle="modal" data-bs-target="#addRoomModal">
                Tambah Ruang
            </button>

            <table class="min-w-full border-collapse block md:table mt-4">
                <thead class="block md:table-header-group">
                    <tr class="border border-grey-500 md:border-none block md:table-row">
                        <th class="bg-gray-200 p-2 text-gray-600 font-bold md:border md:border-grey-500 text-left">ID Ruang</th>
                        <th class="bg-gray-200 p-2 text-gray-600 font-bold md:border md:border-grey-500 text-left">Nama Ruang</th>
                        <th class="bg-gray-200 p-2 text-gray-600 font-bold md:border md:border-grey-500 text-left">Kode Ruang</th>
                        <th class="bg-gray-200 p-2 text-gray-600 font-bold md:border md:border-grey-500 text-left">Keterangan</th>
                        <th class="bg-gray-200 p-2 text-gray-600 font-bold md:border md:border-grey-500 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0) : ?>
                        <?php while ($row = $result->fetch_assoc()) : ?>
                            <tr>
                                <td><?php echo $row['id_ruang']; ?></td>
                                <td><?php echo $row['nama_ruang']; ?></td>
                                <td><?php echo $row['kode_ruang']; ?></td>
                                <td><?php echo $row['keterangan']; ?></td>
                                <td>
                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $row['id_ruang']; ?>">Edit</button>

                                    <!-- Edit Modal -->
                                    <div class="modal fade" id="editModal<?php echo $row['id_ruang']; ?>" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Edit Ruangan</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <form action="update_ruang.php" method="POST">
                                                        <input type="hidden" name="id_ruang" value="<?php echo $row['id_ruang']; ?>">
                                                        <div class="form-group">
                                                            <label for="nama_ruang">Nama Ruang:</label>
                                                            <input type="text" class="form-control" name="nama_ruang" value="<?php echo $row['nama_ruang']; ?>" required>
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="kode_ruang">Kode Ruang:</label>
                                                            <select name="kode_ruang" class="form-control" required>
                                                                <option value="PPLG" <?php if ($row['kode_ruang'] == 'PPLG') echo 'selected'; ?>>PPLG (Khusus PPLG)</option>
                                                                <option value="DKV" <?php if ($row['kode_ruang'] == 'DKV') echo 'selected'; ?>>DKV (Khusus DKV)</option>
                                                                <option value="TJKT" <?php if ($row['kode_ruang'] == 'TJKT') echo 'selected'; ?>>TJKT (Khusus TJKT)</option>
                                                                <option value="AKL" <?php if ($row['kode_ruang'] == 'AKL') echo 'selected'; ?>>AKL (Khusus AKL)</option>
                                                                <option value="SENI TARI" <?php if ($row['kode_ruang'] == 'SENI TARI') echo 'selected'; ?>>SENI TARI (Khusus SENI TARI)</option>
                                                            </select>
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="keterangan">Keterangan:</label>
                                                            <textarea class="form-control" name="keterangan" required><?php echo $row['keterangan']; ?></textarea>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                            <button type="submit" class="btn btn-primary">Save changes</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <a href="delete_ruang.php?id_ruang=<?php echo $row['id_ruang']; ?>" class="btn btn-danger">Delete</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="5">Tidak ada data ruangan.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add Room Modal -->
    <div class="modal fade" id="addRoomModal" tabindex="-1" aria-labelledby="addRoomModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Ruang</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="tambah_ruang.php" method="POST">
                        <div class="form-group">
                            <label for="nama_ruang">Nama Ruang:</label>
                            <input type="text" class="form-control" name="nama_ruang" required>
                        </div>
                        <div class="form-group">
                            <label for="kode_ruang">Kode Ruang:</label>
                            <select name="kode_ruang" class="form-control" required>
                                <option value="PPLG">PPLG (Khusus PPLG)</option>
                                <option value="DKV">DKV (Khusus DKV)</option>
                                <option value="TJKT">TJKT (Khusus TJKT)</option>
                                <option value="AKL">AKL (Khusus AKL)</option>
                                <option value="SENI TARI">SENI TARI (Khusus SENI TARI)</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="keterangan">Keterangan:</label>
                            <textarea class="form-control" name="keterangan" required></textarea>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-success">Tambah Ruang</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
$conn->close();
?>
