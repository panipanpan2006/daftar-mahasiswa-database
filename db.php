<?php
// Konfigurasi database — ubah jika perlu
$host     = 'localhost';
$user     = 'root';
$pass     = '';         // biasanya kosong di XAMPP
$database = 'kampus';

// Membuat koneksi
$koneksi = mysqli_connect($host, $user, $pass, $database);

// Cek koneksi
if (!$koneksi) {
    // Jika koneksi gagal, tampilkan pesan sederhana dan hentikan skrip
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Set charset agar mendukung karakter Indonesia (accents, emoji)
mysqli_set_charset($koneksi, 'utf8mb4');

?>