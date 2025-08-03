<?php
include '../admin/koneksi.php';
header('Content-Type: application/json');

$id_warga = $_GET['id_warga'] ?? 0;

if (empty($id_warga)) {
    echo json_encode(['status' => 'error', 'message' => 'ID Warga tidak valid.']);
    exit();
}

$query = "
    SELECT 
        p.id, 
        p.judul_pengaduan, 
        p.deskripsi,
        p.status, 
        p.tanggal_lapor,
        p.file_bukti,
        k.nama_kategori
    FROM pengaduan p
    JOIN kategori k ON p.id_kategori = k.id
    WHERE p.id_warga = ?
    ORDER BY p.tanggal_lapor DESC
";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, 'i', $id_warga);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$pengaduan = [];
while ($row = mysqli_fetch_assoc($result)) {
    $pengaduan[] = $row;
}

echo json_encode(['status' => 'success', 'data' => $pengaduan]);
?>