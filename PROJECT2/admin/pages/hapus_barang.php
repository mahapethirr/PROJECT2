<?php
// Koneksi ke database
include_once __DIR__ . '/../../connection.php';

// Cek apakah ada parameter 'id' di URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Siapkan query untuk hapus data berdasarkan ID
    $query = "DELETE FROM tb_barang WHERE id = '$id'";

    if ($conn->query($query) === TRUE) {
        // Jika sukses, redirect kembali ke halaman data barang
        echo "<script>
                alert('Data barang berhasil dihapus!');
                window.location.href = '../index.php?page=data_barang';
              </script>";
    } else {
        // Kalau gagal hapus
        echo "<script>
                alert('Gagal menghapus data: " . addslashes($conn->error) . "');
                window.location.href = '../index.php?page=data_barang';
              </script>";
    }
} else {
    // Kalau gak ada ID di URL
    echo "<script>
            alert('ID barang tidak ditemukan!');
            window.location.href = '../index.php?page=data_barang';
          </script>";
}

$conn->close();
?>