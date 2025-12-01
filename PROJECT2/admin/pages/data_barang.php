<?php
// Menghubungkan ke file koneksi database
include_once __DIR__ . '/../../connection.php';
?>

<div class="page-heading mb-4">
    <h3>Data Barang</h3>
</div>

<div class="card">
    <!-- Header card berisi judul dan tombol tambah barang -->
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5>Daftar Barang</h5>
        <a href="index.php?page=tambah_barang" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-circle"></i> Tambah Barang
        </a>
    </div>

    <div class="card-body">
        <?php
        // --- PAGINATION SETUP ---
        $batas = 5;
        $halaman = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
        $halaman_awal = ($halaman > 1) ? ($halaman * $batas) - $batas : 0;

        // Hitung total jumlah data barang di database
        $result_count = $conn->query("SELECT COUNT(*) AS total FROM tb_barang");
        $total_data = $result_count->fetch_assoc()['total'];
        $total_halaman = ceil($total_data / $batas);

        // Query utama untuk menampilkan data barang (tanpa relasi)
        $query = "
            SELECT 
                id, 
                nama_barang, 
                kategori, 
                harga, 
                stok
            FROM tb_barang
            ORDER BY id ASC
            LIMIT $halaman_awal, $batas
        ";

        $result = $conn->query($query);

        if (!$result) {
            die("Query error: " . $conn->error);
        }
        ?>

        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead class="table-dark text-center">
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th style="width: 120px;">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-center">
                    <?php if ($result->num_rows > 0): ?>
                        <?php $no = $halaman_awal + 1; ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= htmlspecialchars($row['nama_barang']); ?></td>
                                <td><?= htmlspecialchars($row['kategori']); ?></td>
                                <td><?= htmlspecialchars($row['harga']); ?></td>
                                <td><?= htmlspecialchars($row['stok']); ?></td>
                                <td>
                                    <a href="index.php?page=edit_barang&id=<?= $row['id']; ?>" 
                                       class="btn btn-warning btn-sm me-1" title="Edit Barang">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="pages/hapus_barang.php?id=<?= $row['id']; ?>" 
                                        class="btn btn-danger btn-sm" title="Hapus Barang"
                                        onclick="return confirm('Yakin ingin menghapus data barang ini?');">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center">Belum ada data barang</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if ($total_halaman > 1): ?>
        <nav aria-label="Page navigation example" class="mt-3">
            <ul class="pagination pagination-primary justify-content-center">
                <li class="page-item <?= ($halaman <= 1) ? 'disabled' : ''; ?>">
                    <a class="page-link" href="<?= ($halaman > 1) ? 'index.php?page=data_barang&halaman=' . ($halaman - 1) : '#'; ?>">
                        Previous
                    </a>
                </li>

                <?php for ($i = 1; $i <= $total_halaman; $i++): ?>
                    <li class="page-item <?= ($i == $halaman) ? 'active' : ''; ?>">
                        <a class="page-link" href="index.php?page=data_barang&halaman=<?= $i; ?>"><?= $i; ?></a>
                    </li>
                <?php endfor; ?>

                <li class="page-item <?= ($halaman >= $total_halaman) ? 'disabled' : ''; ?>">
                    <a class="page-link" href="<?= ($halaman < $total_halaman) ? 'index.php?page=data_barang&halaman=' . ($halaman + 1) : '#'; ?>">
                        Next
                    </a>
                </li>
            </ul>
        </nav>
        <?php endif; ?>
    </div>
</div>