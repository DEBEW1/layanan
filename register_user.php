<?php
// Menggunakan file koneksi dari folder admin
include '../admin/koneksi.php';

// Mengatur header agar output berupa JSON
header('Content-Type: application/json');

// Membaca data JSON dari body request
$data = json_decode(file_get_contents('php://input'), true);

$nama = $data['nama'] ?? '';
$email = $data['email'] ?? '';
$phone = $data['phone'] ?? '';
$password = $data['password'] ?? '';

// Validasi dasar
if (empty($nama) || empty($email) || empty($phone) || empty($password)) {
    echo json_encode(['status' => 'error', 'message' => 'Semua field harus diisi.']);
    exit();
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['status' => 'error', 'message' => 'Format email tidak valid.']);
    exit();
}

// Cek apakah email sudah terdaftar
$query_cek = "SELECT id FROM users WHERE email = ?";
$stmt_cek = mysqli_prepare($koneksi, $query_cek);
mysqli_stmt_bind_param($stmt_cek, 's', $email);
mysqli_stmt_execute($stmt_cek);
$result_cek = mysqli_stmt_get_result($stmt_cek);

if (mysqli_num_rows($result_cek) > 0) {
    echo json_encode(['status' => 'error', 'message' => 'Email sudah terdaftar.']);
    exit();
}

// PERBAIKAN: Hash password sebelum disimpan ke database untuk keamanan.
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Simpan pengguna baru dengan role 'warga'
$query_insert = "INSERT INTO users (nama, email, phone, password, role) VALUES (?, ?, ?, ?, 'warga')";
$stmt_insert = mysqli_prepare($koneksi, $query_insert);
// PERBAIKAN: Bind parameter password yang sudah di-hash
mysqli_stmt_bind_param($stmt_insert, 'ssss', $nama, $email, $phone, $hashed_password);

if (mysqli_stmt_execute($stmt_insert)) {
    echo json_encode(['status' => 'success', 'message' => 'Registrasi berhasil. Silakan login.']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Registrasi gagal, terjadi kesalahan server.']);
}
?>