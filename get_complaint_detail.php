<?php
include '../admin/koneksi.php';
header('Content-Type: application/json');

$id_pengaduan = $_GET['id'] ?? 0;

if (empty($id_pengaduan)) {
    echo json_encode(['status' => 'error', 'message' => 'ID Pengaduan tidak valid.']);
    exit();
}

// Mengambil detail satu pengaduan spesifik
$query = "
    SELECT 
        p.id, p.judul_pengaduan, p.deskripsi, p.status, p.tanggal_lapor, p.file_bukti,
        k.nama_kategori,
        u.nama AS nama_warga,
        t.isi_tanggapan AS tanggapan,
        p.id_warga
    FROM pengaduan p
    JOIN kategori k ON p.id_kategori = k.id
    JOIN users u ON p.id_warga = u.id
    LEFT JOIN tanggapan t ON p.id = t.id_pengaduan
    WHERE p.id = ?
    ORDER BY t.tanggal_tanggapan DESC LIMIT 1
";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, 'i', $id_pengaduan);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if ($complaint = mysqli_fetch_assoc($result)) {
    echo json_encode(['status' => 'success', 'data' => $complaint]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Pengaduan tidak ditemukan.']);
}
?>