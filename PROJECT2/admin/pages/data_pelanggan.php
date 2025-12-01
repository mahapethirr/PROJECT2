<?php
include_once __DIR__ . '/../../connection.php';

// Tambah pelanggan
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama_pelanggan'];
    $telepon = $_POST['telepon'];
    $alamat = $_POST['alamat'];

    mysqli_query($conn, "INSERT INTO tb_pelanggan (nama_pelanggan, telepon, alamat) VALUES ('$nama', '$telepon', '$alamat')");
    header("Location: data_pelanggan.php");
}

// Edit pelanggan
if (isset($_POST['edit'])) {
    $id = $_POST['id_pelanggan'];
    $nama = $_POST['nama_pelanggan'];
    $telepon = $_POST['telepon'];
    $alamat = $_POST['alamat'];

    mysqli_query($conn, "UPDATE tb_pelanggan SET nama_pelanggan='$nama', telepon='$telepon', alamat='$alamat' WHERE id_pelanggan=$id");
    header("Location: data_pelanggan.php");
}

// Hapus pelanggan
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM tb_pelanggan WHERE id_pelanggan=$id");
    header("Location: data_pelanggan.php");
}

$pelanggan = mysqli_query($conn, "SELECT * FROM tb_pelanggan ORDER BY id_pelanggan DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pelanggan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h3 class="mb-4 fw-bold">Data Pelanggan</h3>

    <!-- Tombol Tambah -->
    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#tambahModal">+ Tambah Pelanggan</button>

    <!-- Tabel Data -->
    <table class="table table-bordered table-hover">
        <thead class="table-primary">
            <tr>
                <th>No</th>
                <th>Nama Pelanggan</th>
                <th>Telepon</th>
                <th>Alamat</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php $no=1; while($row = mysqli_fetch_assoc($pelanggan)) { ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $row['nama_pelanggan'] ?></td>
                <td><?= $row['telepon'] ?></td>
                <td><?= $row['alamat'] ?></td>
                <td>
                    <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal<?= $row['id_pelanggan'] ?>">Edit</button>
                    <a href="?hapus=<?= $row['id_pelanggan'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                </td>
            </tr>

            <!-- Modal Edit -->
            <div class="modal fade" id="editModal<?= $row['id_pelanggan'] ?>" tabindex="-1">
                <div class="modal-dialog">
                    <form method="POST" class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Edit Pelanggan</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" name="id_pelanggan" value="<?= $row['id_pelanggan'] ?>">
                            <div class="mb-3">
                                <label>Nama Pelanggan</label>
                                <input type="text" name="nama_pelanggan" class="form-control" value="<?= $row['nama_pelanggan'] ?>" required>
                            </div>
                            <div class="mb-3">
                                <label>Telepon</label>
                                <input type="text" name="telepon" class="form-control" value="<?= $row['telepon'] ?>" required>
                            </div>
                            <div class="mb-3">
                                <label>Alamat</label>
                                <textarea name="alamat" class="form-control" required><?= $row['alamat'] ?></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" name="edit" class="btn btn-success">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        <?php } ?>
        </tbody>
    </table>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="tambahModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Pelanggan Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label>Nama Pelanggan</label>
                    <input type="text" name="nama_pelanggan" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Telepon</label>
                    <input type="text" name="telepon" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Alamat</label>
                    <textarea name="alamat" class="form-control" required></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" name="tambah" class="btn btn-primary">Tambah</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
