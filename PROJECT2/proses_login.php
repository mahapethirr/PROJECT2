<?php 
// Memulai sesi untuk menyimpan data login seperti username dan role
session_start(); 

// Menghubungkan file ini dengan database (file connection.php berisi koneksi mysqli)
include 'connection.php';

// Mengambil input dari form login dan membersihkan spasi kosong di awal/akhir
// Operator ?? digunakan untuk menghindari error jika key tidak ada di $_POST
$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');

// Validasi awal: pastikan username dan password tidak kosong
if (empty($username) || empty($password)) {
    $_SESSION['error'] = "Username dan password wajib diisi!";
    header("Location: index.php"); // Kembali ke halaman login
    exit();
}

// Menggunakan prepared statement untuk mencegah SQL Injection
// Query mengambil data user berdasarkan username
$stmt = $conn->prepare("SELECT id_users, username, password, role, status_user FROM users WHERE username = ?");
$stmt->bind_param("s", $username); // "s" artinya string
$stmt->execute();
$result = $stmt->get_result(); // Menjalankan query dan mengambil hasilnya

// Mengecek apakah user ditemukan di database
if ($result->num_rows === 1) {
    $data = $result->fetch_assoc(); // Mengambil data user dalam bentuk array asosiatif

    // Cek apakah akun sudah diverifikasi oleh admin
    if ($data['status_user'] !== 'active') {
        $_SESSION['error'] = "Akun Anda belum diverifikasi oleh admin.";
        header("Location: index.php"); // Kembali ke halaman login
        exit();
    }

    // Verifikasi password menggunakan password_verify()
    // Fungsi ini mencocokkan password yang diinput user dengan hash yang disimpan di database
    if (password_verify($password, $data['password'])) {

        // Jika cocok, simpan data user ke dalam session
        $_SESSION['username'] = $data['username'];
        $_SESSION['role'] = $data['role'];

        // Arahkan pengguna berdasarkan role-nya
        if ($data['role'] === 'admin') {
            header("Location: admin/index.php"); // Ke halaman admin
        } else {
            header("Location: pengguna/index.php"); // Ke halaman pengguna
        }
        exit();

    } else {
        // Jika password tidak cocok
        $_SESSION['error'] = "Password salah!";
        header("Location: index.php");
        exit();
    }
} else {
    // Jika username tidak ditemukan di database
    $_SESSION['error'] = "Username tidak ditemukan!";
    header("Location: index.php");
    exit();
}
?>