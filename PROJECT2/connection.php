<?php
    // Menentukan informasi server database
    $host = "localhost";   // Alamat server database (biasanya 'localhost' untuk server lokal)
    $user = "root";        // Username untuk login ke database MySQL
    $pass = "";            // Password untuk user database (kosong secara default di XAMPP/Laragon)
    $db   = "si_crud";     // Nama database yang akan digunakan

    // Membuat koneksi ke database menggunakan fungsi mysqli_connect()
    $conn = mysqli_connect($host, $user, $pass, $db);
    
    // Mengecek apakah koneksi berhasil atau gagal
    if(!$conn){
        // Jika koneksi gagal, tampilkan pesan error dan hentikan eksekusi script
        die("Koneksi gagal: " . mysqli_connect_error());
    }
?>