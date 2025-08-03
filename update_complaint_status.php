<?php
include '../admin/koneksi.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

$id_pengaduan = $data['id_pengaduan'] ?? 0;
// AMBIL ID PETUGAS DARI SESSION, BUKAN DARI INPUT UNTUK KEAMANAN
session_start();
$id_petugas = $_SESSION['user_id'] ?? $data['id_petugas'] ?? 0; // Ambil dari session jika ada
$status_baru = $data['status'] ?? '';
$tanggapan = $data['tanggapan'] ?? '';

if (empty($id_pengaduan) || empty($id_petugas) || empty($status_baru)) {
    echo json_encode(['status' => 'error', 'message' => 'Data tidak lengkap.']);
    exit();
}

// 1. Update status di tabel pengaduan
$query_update = "UPDATE pengaduan SET status = ? WHERE id = ?";
$stmt_update = mysqli_prepare($koneksi, $query_update);
mysqli_stmt_bind_param($stmt_update, 'si', $status_baru, $id_pengaduan);
mysqli_stmt_execute($stmt_update);

// 2. Simpan atau update tanggapan
if (!empty($tanggapan)) {
    $query_tanggapan = "INSERT INTO tanggapan (id_pengaduan, id_petugas, isi_tanggapan, status_update) VALUES (?, ?, ?, ?)";
    $stmt_tanggapan = mysqli_prepare($koneksi, $query_tanggapan);
    mysqli_stmt_bind_param($stmt_tanggapan, 'iiss', $id_pengaduan, $id_petugas, $tanggapan, $status_baru);
    mysqli_stmt_execute($stmt_tanggapan);
}

echo json_encode(['status' => 'success', 'message' => 'Status berhasil diperbarui.']);
?>