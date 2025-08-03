<?php
// Pengaturan koneksi database
$host = "localhost";
$user = "root"; // User default XAMPP
$pass = "";     // Password default XAMPP kosong
$db   = "pengaduan_warga"; // Pastikan nama database ini benar

// Memulai session di awal agar tersedia di semua halaman
// PERBAIKAN: Memastikan session selalu dimulai saat koneksi disertakan.
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Membuat koneksi
$koneksi = mysqli_connect($host, $user, $pass, $db);

// Memeriksa koneksi
if (!$koneksi) {
    // Menghentikan eksekusi dan memberikan respons JSON jika ini adalah request API
    // agar tidak merusak output di aplikasi mobile/frontend.
    header('Content-Type: application/json');
    http_response_code(500); // Internal Server Error
    echo json_encode(['status' => 'error', 'message' => 'Koneksi ke database gagal: ' . mysqli_connect_error()]);
    die();
}
?>