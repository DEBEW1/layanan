<?php
include '../admin/koneksi.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);
$email = $data['email'] ?? '';
$password = $data['password'] ?? '';

if (empty($email) || empty($password)) {
    echo json_encode(['status' => 'error', 'message' => 'Email dan password harus diisi.']);
    exit();
}

// Cari pengguna berdasarkan email
$query = "SELECT id, nama, email, phone, password, role FROM users WHERE email = ?";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, 's', $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if ($user = mysqli_fetch_assoc($result)) {
    // PERBAIKAN: Verifikasi password yang diinput dengan hash yang ada di database.
    if (password_verify($password, $user['password'])) {
        // Jangan kirim password ke client
        unset($user['password']);
        echo json_encode(['status' => 'success', 'message' => 'Login berhasil.', 'user' => $user]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Password salah.']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Email tidak ditemukan.']);
}
?>