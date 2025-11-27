<?php
include('../connection.php');
$mulai = $_GET['mulai'];
$selesai = $_GET['selesai'];

$query = "SELECT * FROM penjualan WHERE tanggal BETWEEN '$mulai' AND '$selesai'";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Cetak Laporan Penjualan</title>
  <style>
    body { font-family: Arial; }
    table { border-collapse: collapse; width: 100%; }
    th, td { border: 1px solid black; padding: 8px; text-align: center; }
  </style>
</head>
<body onload="window.print()">
  <h3>Laporan Penjualan</h3>
  <p>Periode: <?= $mulai ?> - <?= $selesai ?></p>
  <table>
    <tr>
      <th>No</th>
      <th>Tanggal</th>
      <th>Nama Barang</th>
      <th>Jumlah</th>
      <th>Harga</th>
      <th>Total</th>
    </tr>
    <?php 
    $no = 1;
    $totalPendapatan = 0;
    while ($row = $result->fetch_assoc()) {
      $totalPendapatan += $row['total'];
      echo "<tr>
        <td>{$no}</td>
        <td>{$row['tanggal']}</td>
        <td>{$row['nama_barang']}</td>
        <td>{$row['jumlah']}</td>
        <td>Rp ".number_format($row['harga'], 0, ',', '.')."</td>
        <td>Rp ".number_format($row['total'], 0, ',', '.')."</td>
      </tr>";
      $no++;
    }
    ?>
  </table>
  <h4>Total Pendapatan: Rp <?= number_format($totalPendapatan, 0, ',', '.') ?></h4>
</body>
</html>