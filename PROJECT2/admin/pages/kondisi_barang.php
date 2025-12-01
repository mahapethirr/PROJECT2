<?php
// Menghubungkan file ini dengan database melalui connection.php
include_once __DIR__ . '/../../connection.php';
?>

<div class="page-heading mb-4">
    <h3>Kondisi Barang</h3>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5>Daftar Kondisi Barang</h5>
        <!-- Tombol untuk menambah data kondisi barang -->
        <a href="index.php?page=tambah_kondisi" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-circle"></i> Tambah Kondisi
        </a>
    </div>

    <div class="card-body">
        <?php
        // --- Pagination setup (pengaturan halaman) ---
        $batas = 5; // Jumlah data yang ditampilkan per halaman
        $halaman = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1; // Halaman aktif (default = 1)
        $halaman_awal = ($halaman > 1) ? ($halaman * $batas) - $batas : 0; // Menentukan posisi data awal untuk query

        // Menghitung total jumlah data dari tabel tb_kondisi
        $result_count = $conn->query("SELECT COUNT(*) AS total FROM tb_kondisi");
        $total_data = $result_count->fetch_assoc()['total']; // Total data kondisi barang
        $total_halaman = ceil($total_data / $batas); // Menghitung jumlah halaman

        // Mengambil data kondisi dari database sesuai batas dan halaman aktif
        $query = "SELECT * FROM tb_kondisi ORDER BY id_kondisi ASC LIMIT $halaman_awal, $batas";
        $result = $conn->query($query);
        ?>

        <!-- Menampilkan tabel data kondisi -->
        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Nama Kondisi</th>
                        <th style="width: 120px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php $no = $halaman_awal + 1; // Nomor urut berdasarkan halaman ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= $no++; ?></td>

                                <!-- Menampilkan kondisi barang dengan warna badge sesuai jenis -->
                                <td>
                                    <?php if (strtolower($row['jenis_kondisi']) == 'baik'): ?>
                                        <span class="badge bg-success">Baik</span>
                                    <?php elseif (strtolower($row['jenis_kondisi']) == 'rusak'): ?>
                                        <span class="badge bg-danger">Rusak</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary"><?= htmlspecialchars($row['nama_kondisi']); ?></span>
                                    <?php endif; ?>
                                </td>

                                <!-- Tombol Aksi => Edit dan Hapus -->
                                <td>
                                    <!-- Tombol Edit -->
                                    <a href="index.php?page=edit_kondisi&id=<?= $row['id_kondisi']; ?>" 
                                       class="btn btn-warning btn-sm me-1" 
                                       title="Edit Kondisi">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <!-- Tombol Hapus -->
                                    <a href="pages/hapus_kondisi.php?id=<?= $row['id_kondisi']; ?>" 
                                       class="btn btn-danger btn-sm" 
                                       title="Hapus Kondisi"
                                       onclick="return confirm('Yakin ingin menghapus kondisi ini?');">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <!-- Pesan jika belum ada data -->
                        <tr><td colspan="3" class="text-center">Belum ada data kondisi</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination Navigasi -->
        <?php if ($total_halaman > 1): ?>
        <nav aria-label="Page navigation example" class="mt-3">
            <ul class="pagination pagination-primary justify-content-center">

                <!-- Tombol Previous -->
                <li class="page-item <?= ($halaman <= 1) ? 'disabled' : ''; ?>">
                    <a class="page-link" 
                       href="<?= ($halaman > 1) ? 'index.php?page=kondisi_barang&halaman=' . ($halaman - 1) : '#'; ?>">
                       Previous
                    </a>
                </li>

                <!-- Tombol Nomor Halaman -->
                <?php for ($i = 1; $i <= $total_halaman; $i++): ?>
                    <li class="page-item <?= ($i == $halaman) ? 'active' : ''; ?>">
                        <a class="page-link" href="index.php?page=kondisi_barang&halaman=<?= $i; ?>"><?= $i; ?></a>
                    </li>
                <?php endfor; ?>

                <!-- Tombol Next -->
                <li class="page-item <?= ($halaman >= $total_halaman) ? 'disabled' : ''; ?>">
                    <a class="page-link" 
                       href="<?= ($halaman < $total_halaman) ? 'index.php?page=kondisi_barang&halaman=' . ($halaman + 1) : '#'; ?>">
                       Next
                    </a>
                </li>
            </ul>
        </nav>
        <?php endif; ?>
    </div>
</div>