<?php
// Menghubungkan ke database
include_once __DIR__ . '/../../connection.php'; // pastikan path file koneksi sesuai dengan struktur folder

// ------------------------------------------------------
// Bagian ini digunakan untuk menghitung jumlah user
// yang memiliki role "pengguna" di tabel 'users'.
// Query ini akan mengembalikan total baris pengguna biasa.
// ------------------------------------------------------
$result_count = $conn->query("SELECT COUNT(*) AS total FROM users WHERE role = 'pengguna'");

// Inisialisasi variabel total pengguna
$total_users = 0;

// ------------------------------------------------------
// Jika query berhasil dijalankan dan data ditemukan,
// ambil nilai kolom 'total' dan simpan ke variabel $total_users
// ------------------------------------------------------
if ($result_count && $row = $result_count->fetch_assoc()) {
    $total_users = $row['total'];
}
?>

<!-- ===================================================== -->
<!-- Bagian Tampilan Dashboard (menggunakan Bootstrap card) -->
<!-- ===================================================== -->
<div class="page-heading mb-4">
    <h3>Dashboard</h3> <!-- Judul halaman -->
</div>

<section class="row">
    <div class="col-12">
        <div class="row">

            <!-- ==========================================================
                 Kartu Statistik: Menampilkan jumlah pengguna sistem
                 dengan desain card berwarna hijau (Framework Bootstrap)
                 ========================================================== -->
            <div class="col-6 col-lg-3 col-md-6">
                <div class="card border-start border-4 border-success shadow-sm">
                    <div class="card-body px-4 py-4-5">
                        <h6 class="text-muted font-semibold">Pengguna Sistem</h6>
                        <!-- Menampilkan total pengguna dengan format angka -->
                        <h6 class="font-extrabold mb-0 text-success">
                            <?= number_format($total_users, 0, ',', '.'); ?>
                        </h6>
                    </div>
                </div>
            </div>

            <!-- ==========================================================
                 Kartu Statistik Contoh Tambahan
                 (dapat diganti dengan data dinamis lain seperti total produk,
                 jumlah barang, dll)
                 ========================================================== -->
            <div class="col-6 col-lg-3 col-md-6">
                <div class="card border-start border-4 border-primary shadow-sm">
                    <div class="card-body px-4 py-4-5">
                        <h6 class="text-muted font-semibold">Followers</h6>
                        <!-- Nilai contoh statis (bisa diganti dengan data dari database) 
                        tabel ini belum ada fungsi dan tidak terkoneksi databse 
                        -->
                        <h6 class="font-extrabold mb-0">183,000</h6>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>