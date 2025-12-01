<?php
// Debug page for pengguna role - run this after logging in as a pengguna
session_start();
header('Content-Type: text/plain; charset=utf-8');

// Session info
echo "-- SESSION --\n";
echo 'username: ' . ($_SESSION['username'] ?? '(not set)') . "\n";
echo 'role: ' . ($_SESSION['role'] ?? '(not set)') . "\n\n";

// include DB connection
require_once __DIR__ . '/../connection.php';
if (!isset($conn) || !$conn) {
    echo "DB: connection not available\n";
    exit;
}

echo "-- DB CONNECTION --\n";
// version
$v = mysqli_get_server_info($conn);
echo "MySQL server: $v\n";

// check users table for current username
$username = $_SESSION['username'] ?? '';
if ($username) {
    $stmt = $conn->prepare('SELECT id_users, username, role, status_user FROM users WHERE username = ?');
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res && $res->num_rows) {
        echo "User row found:\n";
        print_r($res->fetch_assoc());
    } else {
        echo "User row NOT found for username: $username\n";
    }
    $stmt->close();
} else {
    echo "No username in session - please login as pengguna and retry.\n";
}

// check tb_barang
echo "\n-- tb_barang sample --\n";
$r = $conn->query('SELECT id, nama_barang, harga, stok FROM tb_barang LIMIT 5');
if ($r) {
    while ($row = $r->fetch_assoc()) {
        echo "- " . $row['id'] . " | " . $row['nama_barang'] . " | " . $row['harga'] . " | " . $row['stok'] . "\n";
    }
} else {
    echo "Query tb_barang failed: " . $conn->error . "\n";
}

// check tb_pelanggan
echo "\n-- tb_pelanggan count --\n";
$r = $conn->query('SELECT COUNT(*) AS c FROM tb_pelanggan');
if ($r) {
    $c = $r->fetch_assoc();
    echo "tb_pelanggan count: " . $c['c'] . "\n";
} else {
    echo "Query tb_pelanggan failed: " . $conn->error . "\n";
}

echo "\n-- END DEBUG --\n";

?>