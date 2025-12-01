<?php
    // Menentukan informasi server database
    // Fall back to defaults for local XAMPP if env vars are not set
    $host = getenv('DB_HOST') ?: 'localhost';
    $user = getenv('DB_USER') ?: 'root';
    $pass = getenv('DB_PASS') ?: '';
    $db   = getenv('DB_NAME') ?: 'si_crud';
    $port = getenv('DB_PORT') ?: 3306;

    // Membuat koneksi ke database menggunakan fungsi mysqli_connect()
    $conn = mysqli_connect($host, $user, $pass, $db, (int)$port);
    
    // Mengecek apakah koneksi berhasil atau gagal
    if(!$conn){
        // Jika koneksi gagal, tampilkan pesan error dan hentikan eksekusi script
        die("Koneksi gagal: " . mysqli_connect_error());
    }
?>