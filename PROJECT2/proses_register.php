<?php
// Memulai sesi PHP untuk menyimpan data sementara seperti pesan error atau sukses
session_start();

// Menghubungkan file ini ke database melalui file connection.php
include 'connection.php';

// Mengambil input dari form dan menghapus spasi di awal/akhir (trim)
$nama_pengguna = trim($_POST['nama_pengguna'] ?? '');
$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');

// Validasi: pastikan semua field wajib diisi
if (empty($nama_pengguna) || empty($username) || empty($password)) {
    $_SESSION['error'] = "Semua field wajib diisi!"; // simpan pesan error ke session
    header("Location: register.php"); // kembali ke halaman register
    exit(); // hentikan eksekusi script
}

// Mengecek apakah username sudah terdaftar di database
$stmt = $conn->prepare("SELECT id_users FROM users WHERE username = ?"); // gunakan prepared statement agar aman dari SQL Injection
$stmt->bind_param("s", $username); // binding parameter (s = string)
$stmt->execute(); // eksekusi query
$stmt->store_result(); // simpan hasil query ke buffer agar bisa dihitung jumlahnya

// Jika username sudah ada, tampilkan error
if ($stmt->num_rows > 0) {
    $_SESSION['error'] = "Username sudah digunakan!";
    header("Location: register.php");
    exit();
}
$stmt->close(); // tutup statement

// Enkripsi password menggunakan password_hash agar tidak tersimpan dalam bentuk teks asli
$hashed = password_hash($password, PASSWORD_DEFAULT);

// Default role dan status untuk pengguna baru
$role = "pengguna";   // role default user baru
$status = "pending";  // status default menunggu verifikasi admin

// Menyimpan data user baru ke tabel users
$stmt = $conn->prepare("INSERT INTO users (nama_pengguna, username, password, role, status_user) VALUES (?, ?, ?, ?, ?)");
// Binding parameter ke query di atas sesuai urutan kolom
$stmt->bind_param("sssss", $nama_pengguna, $username, $hashed, $role, $status);

// Eksekusi penyimpanan data
if ($stmt->execute()) {
    // Jika berhasil disimpan
    $_SESSION['success'] = "Registrasi berhasil! Tunggu verifikasi admin sebelum login.";
    header("Location: register.php"); // arahkan kembali ke form register
} else {
    // Jika gagal menyimpan
    $_SESSION['error'] = "Gagal menyimpan data: " . $conn->error;
    header("Location: register.php");
}

// Tutup koneksi database dan statement
$stmt->close();
$conn->close();
exit(); // hentikan script
?>