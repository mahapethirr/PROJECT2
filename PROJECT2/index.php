<?php 
// Mohon perhatikan fungsi-fungsinya
// ----------------------
// Memulai session PHP
// ----------------------
// Fungsi session_start() digunakan untuk memulai sesi.
// Sesi diperlukan agar data pengguna (seperti username dan role) dapat disimpan 
// dan diakses antar halaman setelah login berhasil.
session_start();

// ----------------------------------------------------
// Mencegah caching halaman login oleh browser
// ----------------------------------------------------
// Baris ini memastikan halaman login tidak disimpan di cache browser.
// Tujuannya agar pengguna tidak bisa kembali ke halaman login setelah logout 
// dengan menekan tombol "Back" di browser.
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

// ------------------------------------------------------
// Mengecek apakah user sudah login sebelumnya
// ------------------------------------------------------
// Jika user sudah memiliki session username & role, 
// maka user langsung diarahkan ke dashboard sesuai dengan rolenya.
if (isset($_SESSION['username']) && isset($_SESSION['role'])) {
    if ($_SESSION['role'] == 'admin') {
        // Jika role = admin => masuk ke folder admin
        header("Location: admin/index.php");
        exit();
    } elseif ($_SESSION['role'] == 'pengguna') {
        // Jika role = pengguna => masuk ke folder pengguna
        header("Location: pengguna/index.php");
        exit();
    }
}
?>

<!-- =============================== -->
<!-- Bagian Halaman Login (HTML) -->
<!-- =============================== -->
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Login</title>

  <!-- Mengimpor Bootstrap untuk tampilan form yang rapi disini kita pakai CDN -->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">

  <!-- File CSS tambahan khusus untuk desain login -->
  <link rel="stylesheet" href="assets/css/login.css">
</head>

<body>
  <!-- Update kecil dari Developer 2 -->
  <main class="d-flex align-items-center min-vh-100 py-3 py-md-0">
    <div class="container">
      <div class="card login-card">
        <div class="row no-gutters">

          <!-- Kolom kiri berisi gambar ilustrasi -->
          <div class="col-md-5">
            <img src="assets/images/image.png" alt="login" class="login-card-img">
          </div>

          <!-- Kolom kanan berisi form login -->
          <div class="col-md-7">
            <div class="card-body">
              <p class="login-card-description">Silakan masuk dengan akun anda</p>

              <!-- Menampilkan pesan error (jika ada) -->
              <!-- Jika session error terisi, tampilkan pesan lalu hapus session tersebut -->
              <?php if (!empty($_SESSION['error'])): ?>
                <div class="alert alert-danger">
                    <?php 
                        echo $_SESSION['error']; 
                        unset($_SESSION['error']); 
                    ?>
                </div>
              <?php endif; ?>

              <!-- Form Login -->
              <!-- Data dikirim ke proses_login.php untuk divalidasi -->
              <form action="proses_login.php" method="POST">
              <!--
              Fungsi method GET dan POST dalam PHP adalah untuk mengirim data dari 
              form HTML ke server agar dapat diproses oleh script PHP. Method GET 
              mengirim data melalui URL, sehingga informasi yang dikirim terlihat 
              di address bar dan cocok digunakan untuk permintaan yang tidak bersifat 
              rahasia, seperti pencarian atau filter data. Sementara itu, method POST 
              mengirim data melalui body permintaan HTTP sehingga tidak terlihat di URL, 
              membuatnya lebih aman untuk mengirimkan data sensitif seperti username, 
              password, atau data formulir pendaftaran. Keduanya dapat diakses menggunakan 
              variabel superglobal $_GET dan $_POST untuk mengambil nilai input dari 
              pengguna di sisi server.
              -->
                <!-- Input Username -->
                <div class="form-group">
                  <label for="username" class="sr-only">Username</label>
                  <input type="text" name="username" id="username" 
                         class="form-control" placeholder="Username" 
                         required autofocus>
                </div>

                <!-- Input Password -->
                <div class="form-group mb-4">
                  <label for="password" class="sr-only">Password</label>
                  <input type="password" name="password" id="password" 
                         class="form-control" placeholder="Password" 
                         required>
                </div>

                <!-- Tombol Login -->
                <button type="submit" name="login" class="btn btn-primary">
                    Login
                </button>

                <!-- Tombol menuju halaman Registrasi -->
                <a href="register.php" class="btn btn-warning">
                    Registration
                </a>
              </form>

              <!-- Bagian Footer / echo date untuk memanggil tahun di PC/Server -->
              <br>
              <footer>
                  &copy; material store<?php echo date("Y"); ?>
              </footer>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>
</body>
</html>