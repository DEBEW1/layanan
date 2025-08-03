<?php
include '../admin/koneksi.php';
header('Content-Type: application/json');

// Karena ada upload file, data dikirim melalui form-data, bukan JSON
$id_warga = $_POST['id_warga'] ?? 0;
$id_kategori = $_POST['id_kategori'] ?? 0;
$judul = $_POST['judul_pengaduan'] ?? '';
$deskripsi = $_POST['deskripsi'] ?? '';

// Validasi
if (empty($id_warga) || empty($id_kategori) || empty($judul) || empty($deskripsi)) {
    echo json_encode(['status' => 'error', 'message' => 'Data pengaduan tidak lengkap.']);
    exit();
}

$file_bukti_path = null;
// Proses upload file jika ada
if (isset($_FILES['file_bukti']) && $_FILES['file_bukti']['error'] == 0) {
    
    // PERBAIKAN: Validasi file upload yang lebih aman
    $allowed_types = ['image/jpeg', 'image/png', 'application/pdf'];
    $max_file_size = 5 * 1024 * 1024; // 5 MB

    if (!in_array($_FILES['file_bukti']['type'], $allowed_types)) {
        echo json_encode(['status' => 'error', 'message' => 'Tipe file tidak diizinkan. Hanya JPG, PNG, dan PDF.']);
        exit();
    }
    if ($_FILES['file_bukti']['size'] > $max_file_size) {
        echo json_encode(['status' => 'error', 'message' => 'Ukuran file terlalu besar. Maksimal 5 MB.']);
        exit();
    }

    $target_dir = "../uploads/";
    if (!is_dir($target_dir)) {
        // PERBAIKAN: Menggunakan izin yang lebih aman (0755) daripada 0777.
        mkdir($target_dir, 0755, true);
    }
    
    // PERBAIKAN: Menggunakan pathinfo untuk mendapatkan ekstensi file yang aman.
    $file_extension = pathinfo($_FILES["file_bukti"]["name"], PATHINFO_EXTENSION);
    $file_name = time() . '_' . uniqid() . '.' . $file_extension;
    $target_file = $target_dir . $file_name;

    if (move_uploaded_file($_FILES["file_bukti"]["tmp_name"], $target_file)) {
        $file_bukti_path = 'uploads/' . $file_name; // Simpan path relatif
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Gagal mengunggah file bukti.']);
        exit();
    }
}

// Masukkan data ke database
$query = "INSERT INTO pengaduan (id_warga, id_kategori, judul_pengaduan, deskripsi, file_bukti, status) VALUES (?, ?, ?, ?, ?, 'Menunggu')";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, 'iisss', $id_warga, $id_kategori, $judul, $deskripsi, $file_bukti_path);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode(['status' => 'success', 'message' => 'Pengaduan berhasil dikirim.']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Gagal mengirim pengaduan.']);
}
?>