<?php
include 'koneksi.php';

// Memastikan hanya admin atau petugas yang bisa mengakses
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_pengaduan = $_POST['id_pengaduan'] ?? 0;
    $status_baru = $_POST['status'] ?? '';
    
    // Validasi input status
    $allowed_statuses = ['Menunggu', 'Diproses', 'Selesai'];
    if (in_array($status_baru, $allowed_statuses) && !empty($id_pengaduan)) {
        
        // PERBAIKAN: Menggunakan prepared statement untuk semua parameter untuk mencegah SQL Injection.
        $query = "UPDATE pengaduan SET status = ? WHERE id = ?";
        $stmt = mysqli_prepare($koneksi, $query);
        // Bind kedua parameter
        mysqli_stmt_bind_param($stmt, 'si', $status_baru, $id_pengaduan);
        mysqli_stmt_execute($stmt);
    }
}

// Setelah selesai, kembali ke dashboard
header('Location: dashboard.php');
exit();
?>