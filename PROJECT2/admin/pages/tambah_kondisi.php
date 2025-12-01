<?php
// Menghubungkan file ini dengan koneksi database
include_once __DIR__ . '/../../connection.php';

// Mengecek apakah form dikirim menggunakan metode POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Mengambil nilai input dari form dan menghapus spasi berlebih
    $jenis_kondisi = trim($_POST['jenis_kondisi']);

    // Validasi => pastikan input tidak kosong
    if (!empty($jenis_kondisi)) {

        // Membuat query menggunakan prepared statement untuk mencegah SQL Injection
        $stmt = $conn->prepare("INSERT INTO tb_kondisi (jenis_kondisi) VALUES (?)");

        // Mengikat parameter string (?) ke variabel $jenis_kondisi
        $stmt->bind_param("s", $jenis_kondisi);

        // Menjalankan query dan mengecek hasilnya
        if ($stmt->execute()) {
            // Jika berhasil, tampilkan alert dan kembali ke halaman kondisi_barang
            echo "<script>alert('Kondisi berhasil ditambahkan'); window.location.href='index.php?page=kondisi_barang';</script>";
        } else {
            // Jika gagal menjalankan query
            echo "<script>alert('Gagal menambahkan kondisi');</script>";
        }
    } else {
        // Jika input kosong, tampilkan peringatan
        echo "<script>alert('Nama kondisi tidak boleh kosong');</script>";
    }
}
?>

<!-- Bagian tampilan halaman -->
<div class="page-heading mb-4">
    <h3>Tambah Kondisi Barang</h3> <!-- Judul halaman -->
</div>

<div class="card">
    <div class="card-body">

        <!-- Form untuk menambah data kondisi -->
        <form method="POST" action="">
            <!-- Input Jenis Kondisi -->
            <div class="mb-3">
                <label for="jenis_kondisi" class="form-label">Jenis Kondisi</label>
                <!-- Input wajib diisi (required) -->
                <input type="text" class="form-control" id="jenis_kondisi" name="jenis_kondisi" placeholder="Contoh: Baik, Rusak" required>
            </div>

            <!-- Tombol Simpan (submit form) -->
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Simpan
            </button>

            <!-- Tombol Kembali ke halaman kondisi barang -->
            <a href="index.php?page=kondisi_barang" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </form>
    </div>
</div>