<?php 
// Memulai sesi PHP untuk menyimpan data sementara (misalnya pesan error/sukses)
session_start();

// Menghubungkan ke file koneksi database
include 'connection.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <!-- Menentukan pengaturan dasar halaman web -->
  <meta charset="utf-8"> <!-- Mendukung karakter bahasa Indonesia -->
  <meta name="viewport" content="width=device-width,initial-scale=1">
  
  <title>Registrasi Akun</title> <!-- Judul halaman yang muncul di tab browser -->

  <!-- Memanggil file CSS Bootstrap untuk tampilan responsif -->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">

  <!-- Memanggil file CSS tambahan untuk desain halaman login/registrasi -->
  <link rel="stylesheet" href="assets/css/login.css">
</head>

<body>
  <!-- Bagian utama halaman, menempatkan konten di tengah layar -->
  <main class="d-flex align-items-center min-vh-100 py-3 py-md-0">
    <div class="container">
      <!-- Kartu (card) utama yang berisi form registrasi -->
      <div class="card login-card">
        <div class="row no-gutters">
          
          <!-- Kolom kiri menampilkan gambar -->
          <div class="col-md-5">
            <img src="assets/images/image.png" alt="register" class="login-card-img">
          </div>

          <!-- Kolom kanan berisi form registrasi -->
          <div class="col-md-7">
            <div class="card-body">
              <p class="login-card-description">Buat Akun Baru</p>

              <!-- Menampilkan pesan error dari session jika ada -->
              <?php if (!empty($_SESSION['error'])): ?>
                <div class="alert alert-danger">
                  <?= $_SESSION['error']; unset($_SESSION['error']); ?>
                </div>
              <?php endif; ?>

              <!-- Menampilkan pesan sukses dari session jika ada -->
              <?php if (!empty($_SESSION['success'])): ?>
                <div class="alert alert-success">
                  <?= $_SESSION['success']; unset($_SESSION['success']); ?>
                </div>
              <?php endif; ?>

              <!-- Form registrasi untuk mengirim data ke proses_register.php -->
              <form action="proses_register.php" method="POST">
                
                <!-- Input Nama Lengkap -->
                <div class="form-group">
                  <label for="nama_pengguna">Nama Lengkap</label>
                  <input type="text" name="nama_pengguna" id="nama_pengguna" 
                         class="form-control" required>
                </div>

                <!-- Input Username -->
                <div class="form-group">
                  <label for="username">Username</label>
                  <input type="text" name="username" id="username" 
                         class="form-control" required>
                </div>

                <!-- Input Password -->
                <div class="form-group mb-4">
                  <label for="password">Password</label>
                  <input type="password" name="password" id="password" 
                         class="form-control" required>
                </div>

                <!-- Tombol kirim form untuk mendaftarkan akun -->
                <button type="submit" name="register" 
                        class="btn btn-warning w-100">Daftar</button>

                <!-- Tombol kembali ke halaman login -->
                <a href="index.php" class="btn btn-secondary w-100 mt-2">
                  Kembali ke Login
                </a>
              </form>

              <!-- Bagian footer dengan tahun dinamis -->
              <footer class="mt-3 text-center">
                &copy; material store <?= date("Y"); ?>
              </footer>
            </div>
          </div>

        </div>
      </div>
    </div>
  </main>
</body>
</html>