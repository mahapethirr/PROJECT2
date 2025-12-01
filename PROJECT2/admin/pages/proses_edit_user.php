<?php
// Menghubungkan file ke database
include_once __DIR__ . '/../../connection.php';

// Mengecek apakah request datang dari method POST (form submit)
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Mengambil data dari form edit user
    $id_user       = intval($_POST['id_user']);           // Konversi id_user ke integer untuk keamanan
    $nama_pengguna = trim($_POST['nama_pengguna']);       // Menghapus spasi berlebih di awal/akhir input nama
    $username      = trim($_POST['username']);            // Menghapus spasi berlebih pada username
    $password      = trim($_POST['password']);            // Menghapus spasi berlebih pada password (jika diisi)
    $role          = strtolower(trim($_POST['role']));    // Mengubah role ke huruf kecil agar konsisten

    // Validasi input wajib
    if (empty($nama_pengguna) || empty($username) || empty($role)) {
        // Jika ada field yang kosong, tampilkan pesan peringatan dan kembali ke halaman sebelumnya
        echo "<script>alert('Nama, username, dan role wajib diisi!'); window.history.back();</script>";
        exit;
    }

    // Mengecek apakah password diisi atau tidak
    if (!empty($password)) {
        // Jika password diisi, maka lakukan hashing menggunakan password_hash()
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Query update dengan mengganti password
        $stmt = $conn->prepare("UPDATE users SET nama_pengguna=?, username=?, password=?, role=? WHERE id_users=?");
        // Mengikat parameter ke statement (mencegah SQL Injection)
        $stmt->bind_param("ssssi", $nama_pengguna, $username, $hashed_password, $role, $id_user);
    } else {
        // Jika password tidak diisi, update data tanpa mengganti password
        $stmt = $conn->prepare("UPDATE users SET nama_pengguna=?, username=?, role=? WHERE id_users=?");
        $stmt->bind_param("sssi", $nama_pengguna, $username, $role, $id_user);
    }

    // Menjalankan perintah SQL
    if ($stmt->execute()) {
        // Jika berhasil diperbarui, tampilkan notifikasi dan kembali ke halaman manajemen user
        echo "<script>alert('Data user berhasil diperbarui!'); window.location.href='../index.php?page=management_user';</script>";
    } else {
        // Jika gagal, tampilkan pesan error
        echo "<script>alert('Terjadi kesalahan: " . $stmt->error . "'); window.history.back();</script>";
    }

    // Menutup statement dan koneksi database
    $stmt->close();
    $conn->close();

} else {
    // Jika file diakses langsung tanpa form submit, tampilkan pesan error
    echo "<script>alert('Akses tidak valid!'); window.history.back();</script>";
}
?>