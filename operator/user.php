<?php
session_start();

if (!isset($_SESSION['id'])) {
    echo "<script>alert('Anda harus login terlebih dahulu.'); window.location='../login.php';</script>";
    exit();
  }
  
include '../koneksi.php';

$sql = "SELECT * FROM petugas";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Daftar Pegawai</title>
    <link rel="stylesheet" href="style/style.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/akar-icons-fonts"></script>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="flex ms-[80px]">

    <?php
    include 'component/navbar.php';
    ?>

        <div class="container mx-auto px-4 py-8 flex-grow">
            <?php
            include 'component/user_card.php';
            ?>
            <h1 class="text-2xl font-bold mb-4 text-center">Daftar User</h1>
            <button type="button" class="bg-blue-500 text-white px-4 py-2 rounded" data-toggle="modal" data-target="#addPegawaiModal">
                Tambah User
            </button>

            <!-- Modal Tambah Pegawai -->
            <div class="modal fade" id="addPegawaiModal" tabindex="-1" role="dialog" aria-labelledby="addPegawaiModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="addPegawaiModalLabel">Tambah Pegawai</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form action="form_user.php" method="POST">
                                <div class="form-group">
                                    <label for="nama_pegawai">Username:</label>
                                    <input type="text" class="form-control" name="username" required>
                                </div>

                                <div class="form-group">
                                    <label for="nip">Password:</label>
                                    <input type="text" class="form-control" name="password" required>
                                </div>

                                <div class="form-group">
                                    <label for="alamat">Nama Petugas:</label>
                                    <textarea class="form-control" name="nama_petugas" required></textarea>
                                </div>

                                <div class="form-group">
                                    <label for="kode_ruang">Level:</label>
                                    <select name="level" class="form-control" required>
                                        <option value="admin">Admin</option>
                                        <option value="operator">Operator</option>
                                    </select>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-primary">Simpan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Edit Pegawai -->
           <!-- Modal Edit Pegawai -->
<div class="modal fade" id="editPegawaiModal" tabindex="-1" role="dialog" aria-labelledby="editPegawaiModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editPegawaiModalLabel">Edit Pegawai</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="editPegawaiForm" action="edit_user.php" method="POST">
                    <input type="hidden" id="edit_id_pegawai" name="id_pegawai">
                    <div class="form-group">
                        <label for="edit_nama_pegawai">Username:</label>
                        <input type="text" class="form-control" id="edit_nama_pegawai" name="username" required>
                    </div>

                    <div class="form-group">
                        <label for="edit_nip">Password:</label>
                        <input type="text" class="form-control" id="edit_nip" name="password" required>
                    </div>

                    <div class="form-group">
                        <label for="edit_alamat">Nama Petugas:</label>
                        <textarea class="form-control" id="edit_alamat" name="nama_petugas" required></textarea>
                    </div>

                    <div class="form-group">
                        <label for="edit_level">Level:</label>
                        <select class="form-control" id="edit_level" name="level" required>
                            <option value="admin">Admin</option>
                            <option value="operator">Operator</option>
                        </select>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


            <table class="min-w-full border-collapse block md:table mt-4">
                <thead class="block md:table-header-group">
                    <tr class="border border-grey-500 md:border-none block md:table-row">
                        <th class="bg-gray-200 p-2 text-gray-600 font-bold md:border md:border-grey-500 text-left">ID Petugas</th>
                        <th class="bg-gray-200 p-2 text-gray-600 font-bold md:border md:border-grey-500 text-left">Username</th>
                        <th class="bg-gray-200 p-2 text-gray-600 font-bold md:border md:border-grey-500 text-left">Password</th>
                        <th class="bg-gray-200 p-2 text-gray-600 font-bold md:border md:border-grey-500 text-left">Nama Petugas</th>
                        <th class="bg-gray-200 p-2 text-gray-600 font-bold md:border md:border-grey-500 text-left">Level</th>
                        <th class="bg-gray-200 p-2 text-gray-600 font-bold md:border md:border-grey-500 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody class="block md:table-row-group">
                    <?php if ($result->num_rows > 0) : ?>
                        <?php while($row = $result->fetch_assoc()) : ?>
                            <tr class="bg-white border border-grey-500 md:border-none block md:table-row">
                                <td class="p-2 md:border md:border-grey-500 text-left"><?php echo $row['id_petugas']; ?></td>
                                <td class="p-2 md:border md:border-grey-500 text-left"><?php echo $row['username']; ?></td>
                                <td class="p-2 md:border md:border-grey-500 text-left"><?php echo $row['password']; ?></td>
                                <td class="p-2 md:border md:border-grey-500 text-left"><?php echo $row['nama_petugas']; ?></td>
                                <td class="p-2 md:border md:border-grey-500 text-left"><?php echo $row['level']; ?></td>
                                <td class="p-2 md:border md:border-grey-500 text-left">
                                    <button class="bg-blue-500 text-white px-2 py-1 rounded" 
                                            data-toggle="modal" 
                                            data-target="#editPegawaiModal" 
                                            data-id="<?php echo $row['id_petugas']; ?>" 
                                            data-nama="<?php echo $row['username']; ?>" 
                                            data-nip="<?php echo $row['password']; ?>" 
                                            data-alamat="<?php echo $row['nama_petugas']; ?>" 
                                            data-level="<?php echo $row['level']; ?>">
                                        Edit
                                    </button>
                                    <a href="delete_user.php?id=<?php echo $row['id_petugas']; ?>" class="bg-red-500 text-white px-2 py-1 rounded">Hapus</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="6" class="p-2 text-center">Tidak ada data pegawai.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <script>
$('#editPegawaiModal').on('show.bs.modal', function (event) {
    var button = $(event.relatedTarget);
    var id = button.data('id');
    var nama = button.data('nama');
    var nip = button.data('nip');
    var alamat = button.data('alamat');
    var level = button.data('level');

    var modal = $(this);
    modal.find('#edit_id_pegawai').val(id);
    modal.find('#edit_nama_pegawai').val(nama);
    modal.find('#edit_nip').val(nip);
    modal.find('#edit_alamat').val(alamat);

    // Atur level yang terpilih sesuai data sebelumnya
    modal.find('#edit_level option').each(function() {
        if ($(this).val() == level) {
            $(this).attr('selected', 'selected');
        } else {
            $(this).removeAttr('selected');
        }
    });
});
</script>

</body>
</html>
