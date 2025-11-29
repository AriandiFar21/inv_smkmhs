<?php
session_start();
include '../koneksi.php';

$sql = "SELECT * FROM pegawai";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Daftar Pegawai</title>
    <link rel="stylesheet" href="style/style.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/akar-icons-fonts"></script>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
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
            <h1 class="text-2xl font-bold mb-4 text-center">Daftar Pegawai</h1>
            <button type="button" class="bg-blue-500 text-white px-4 py-2 rounded" data-toggle="modal" data-target="#addPegawaiModal">
                Tambah Pegawai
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
                            <form action="form_pegawai.php" method="POST">
                                <div class="form-group">
                                    <label for="nama_pegawai">Nama Pegawai:</label>
                                    <input type="text" class="form-control" name="nama_pegawai" required>
                                </div>

                                <div class="form-group">
                                    <label for="nip">NIP:</label>
                                    <input type="text" class="form-control" name="nip" required>
                                </div>

                                <div class="form-group">
                                    <label for="alamat">Alamat:</label>
                                    <textarea class="form-control" name="alamat" required></textarea>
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
                            <form id="editPegawaiForm" action="edit_pegawai.php" method="POST">
                                <input type="hidden" id="edit_id_pegawai" name="id_pegawai">
                                <div class="form-group">
                                    <label for="edit_nama_pegawai">Nama Pegawai:</label>
                                    <input type="text" class="form-control" id="edit_nama_pegawai" name="nama_pegawai" required>
                                </div>

                                <div class="form-group">
                                    <label for="edit_nip">NIP:</label>
                                    <input type="text" class="form-control" id="edit_nip" name="nip" required>
                                </div>

                                <div class="form-group">
                                    <label for="edit_alamat">Alamat:</label>
                                    <textarea class="form-control" id="edit_alamat" name="alamat" required></textarea>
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
                        <th class="bg-gray-200 p-2 text-gray-600 font-bold md:border md:border-grey-500 text-left">ID Pegawai</th>
                        <th class="bg-gray-200 p-2 text-gray-600 font-bold md:border md:border-grey-500 text-left">Nama Pegawai</th>
                        <th class="bg-gray-200 p-2 text-gray-600 font-bold md:border md:border-grey-500 text-left">NIP</th>
                        <th class="bg-gray-200 p-2 text-gray-600 font-bold md:border md:border-grey-500 text-left">Alamat</th>
                        <th class="bg-gray-200 p-2 text-gray-600 font-bold md:border md:border-grey-500 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody class="block md:table-row-group">
                    <?php if ($result->num_rows > 0) : ?>
                        <?php while($row = $result->fetch_assoc()) : ?>
                            <tr class="bg-white border border-grey-500 md:border-none block md:table-row">
                                <td class="p-2 md:border md:border-grey-500 text-left"><?php echo $row['id_pegawai']; ?></td>
                                <td class="p-2 md:border md:border-grey-500 text-left"><?php echo $row['nama_pegawai']; ?></td>
                                <td class="p-2 md:border md:border-grey-500 text-left"><?php echo $row['nip']; ?></td>
                                <td class="p-2 md:border md:border-grey-500 text-left"><?php echo $row['alamat']; ?></td>
                                <td class="p-2 md:border md:border-grey-500 text-left">
                                    <button class="bg-blue-500 text-white px-2 py-1 rounded" 
                                            data-toggle="modal" 
                                            data-target="#editPegawaiModal" 
                                            data-id="<?php echo $row['id_pegawai']; ?>" 
                                            data-nama="<?php echo $row['nama_pegawai']; ?>" 
                                            data-nip="<?php echo $row['nip']; ?>" 
                                            data-alamat="<?php echo $row['alamat']; ?>">
                                        Edit
                                    </button>
                                    <a href="delete_pegawai.php?id=<?php echo $row['id_pegawai']; ?>" class="bg-red-500 text-white px-2 py-1 rounded">Hapus</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else : ?>
                        <tr class="bg-white border border-grey-500 md:border-none block md:table-row">
                            <td colspan="5" class="p-2 md:border md:border-grey-500 text-left">Tidak ada data pegawai.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
        $('#editPegawaiModal').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget);
            var id = button.data('id');
            var nama = button.data('nama');
            var nip = button.data('nip');
            var alamat = button.data('alamat');

            var modal = $(this);
            modal.find('#edit_id_pegawai').val(id);
            modal.find('#edit_nama_pegawai').val(nama);
            modal.find('#edit_nip').val(nip);
            modal.find('#edit_alamat').val(alamat);
        });
    </script>
</body>
</html>