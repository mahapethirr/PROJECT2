<?php
include '../../connection.php'; // koneksi database

// Pastikan ada ID di URL
if (!isset($_GET['id'])) {
    echo "<script>alert('ID barang tidak ditemukan!'); window.location='index.php?page=data_barang';</script>";
    exit;
}

$id = $_GET['id'];

// Ambil data barang berdasarkan ID
$query = $conn->query("SELECT * FROM tb_barang WHERE id='$id'");
if ($query->num_rows == 0) {
    echo "<script>alert('Data barang tidak ditemukan!'); window.location='index.php?page=data_barang';</script>";
    exit;
}
$data = $query->fetch_assoc();

// Proses update jika form disubmit
if (isset($_POST['update'])) {
    $nama_barang = $_POST['nama_barang'];
    $kategori = $_POST['kategori'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    $update = $conn->query("UPDATE tb_barang SET 
        nama_barang='$nama_barang', 
        kategori='$kategori', 
        harga='$harga', 
        stok='$stok' 
        WHERE id='$id'
    ");

    if ($update) {
        echo "<script>alert('Data berhasil diperbarui!'); window.location='index.php?page=data_barang';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui data: " . $conn->error . "');</script>";
    }
}
?>

<div class="page-heading mb-4">
    <h3>Edit Barang</h3>
</div>

<div class="card">
    <div class="card-header bg-warning text-white">
        <h5 class="m-0"><i class="bi bi-pencil-square"></i> Edit Data Barang</h5>
    </div>
    <div class="card-body">
        <form method="POST">
            <div class="mb-3">
                <label for="nama_barang" class="form-label">Nama Barang</label>
                <input type="text" class="form-control" id="nama_barang" name="nama_barang" 
                    value="<?= htmlspecialchars($data['nama_barang']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="kategori" class="form-label">Kategori</label>
                <input type="text" class="form-control" id="kategori" name="kategori" 
                    value="<?= htmlspecialchars($data['kategori']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="harga" class="form-label">Harga</label>
                <input type="number" class="form-control" id="harga" name="harga" 
                    value="<?= htmlspecialchars($data['harga']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="stok" class="form-label">Stok</label>
                <input type="number" class="form-control" id="stok" name="stok" 
                    value="<?= htmlspecialchars($data['stok']); ?>" required>
            </div>
            <button type="submit" name="update" class="btn btn-success">
                <i class="bi bi-save"></i> Simpan Perubahan
            </button>
            <a href="index.php?page=data_barang" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </form>
    </div>
</div>
