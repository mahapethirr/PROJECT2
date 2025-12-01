<?php
include_once __DIR__ . '/../../connection.php'; // koneksi ke database

// Proses jika form disubmit
if (isset($_POST['simpan'])) {
    $nama_barang = $_POST['nama_barang'];
    $kategori = $_POST['kategori'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    // Query insert data baru
    $insert = $conn->query("INSERT INTO tb_barang (nama_barang, kategori, harga, stok)
                            VALUES ('$nama_barang', '$kategori', '$harga', '$stok')");

    if ($insert) {
        echo "<script>
                alert('Data barang berhasil ditambahkan!');
                window.location='index.php?page=data_barang';
              </script>";
    } else {
        echo "<script>
                alert('Gagal menambah data: " . $conn->error . "');
              </script>";
    }
}
?>

<div class="page-heading mb-4">
    <h3>Tambah Barang</h3>
</div>

<div class="card">
    <div class="card-header bg-primary text-white">
        <h5 class="m-0"><i class="bi bi-plus-circle"></i> Tambah Data Barang</h5>
    </div>
    <div class="card-body">
        <form method="POST">
            <div class="mb-3">
                <label for="nama_barang" class="form-label">Nama Barang</label>
                <input type="text" class="form-control" id="nama_barang" name="nama_barang" required>
            </div>
            <div class="mb-3">
                <label for="kategori" class="form-label">Kategori</label>
                <input type="text" class="form-control" id="kategori" name="kategori" required>
            </div>
            <div class="mb-3">
                <label for="harga" class="form-label">Harga</label>
                <input type="number" class="form-control" id="harga" name="harga" required>
            </div>
            <div class="mb-3">
                <label for="stok" class="form-label">Stok</label>
                <input type="number" class="form-control" id="stok" name="stok" required>
            </div>
            <button type="submit" name="simpan" class="btn btn-success">
                <i class="bi bi-save"></i> Simpan
            </button>
            <a href="index.php?page=data_barang" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </form>
    </div>
</div>
