<?php
// Pengaturan Database
$host = 'localhost';
$user = 'root';
$pass = ''; // Kosongkan jika tidak ada password
$db   = 'layanan_pengaduan';

// Membuat koneksi
$koneksi = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (!$koneksi) {
    die("Koneksi Gagal: " . mysqli_connect_error());
}

// Memulai session untuk manajemen login
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>