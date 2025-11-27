<?php
include('../connection.php');

// Inisialisasi variabel
$mulai = isset($_GET['mulai']) ? $_GET['mulai'] : '';
$selesai = isset($_GET['selesai']) ? $_GET['selesai'] : '';
$data = [];
$totalPendapatan = 0;

// Query dasar
$sql = "SELECT * FROM tb_penjualan";

// Tambahkan filter tanggal jika ada
if (!empty($mulai) && !empty($selesai)) {
    $sql .= " WHERE tanggal BETWEEN ? AND ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $mulai, $selesai);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query($sql);
}

// Ambil data dan hitung total
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
        $totalPendapatan += $row['total'];
    }
}
?>

<h2>Laporan Penjualan</h2>
<form method="GET" action="laporan_penjualan.php" class="mb-3">
  <div class="row">
    <div class="col-md-4">
      <label>Tanggal Mulai</label>
      <input type="date" name="mulai" value="<?= htmlspecialchars($mulai) ?>" class="form-control">
    </div>
    <div class="col-md-4">
      <label>Tanggal Selesai</label>
      <input type="date" name="selesai" value="<?= htmlspecialchars($selesai) ?>" class="form-control">
    </div>
    <div class="col-md-4">
      <label>&nbsp;</label>
      <button type="submit" class="btn btn-primary form-control">Tampilkan</button>
    </div>
  </div>
</form>

<table class="table table-bordered">
  <tr>
    <th>No</th>
    <th>Tanggal</th>
    <th>Nama Barang</th>
    <th>Jumlah</th>
    <th>Harga</th>
    <th>Total</th>
  </tr>
  <?php if (!empty($data)): ?>
    <?php $no = 1; foreach ($data as $row): ?>
      <tr>
        <td><?= $no++ ?></td>
        <td><?= htmlspecialchars($row['tanggal']) ?></td>
        <td><?= htmlspecialchars($row['nama_barang']) ?></td>
        <td><?= htmlspecialchars($row['jumlah']) ?></td>
        <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
        <td>Rp <?= number_format($row['total'], 0, ',', '.') ?></td>
      </tr>
    <?php endforeach; ?>
  <?php else: ?>
    <tr><td colspan="6" class="text-center">Tidak ada data</td></tr>
  <?php endif; ?>
</table>

<h4>Total Pendapatan: <b>Rp <?= number_format($totalPendapatan, 0, ',', '.') ?></b></h4>

<a href="cetak_laporan.php?mulai=<?= urlencode($mulai) ?>&selesai=<?= urlencode($selesai) ?>" class="btn btn-success mt-3" target="_blank">🖨 Cetak Laporan</a>