<?php
require_once 'koneksi.php';

// Cek sesi login
if (!isset($_SESSION['login_admin'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_pengaduan = (int)$_POST['id_pengaduan'];
    $status = $_POST['status'];
    $tanggapan_text = $_POST['tanggapan'];
    $id_petugas = $_SESSION['admin_id'];

    // Validasi input
    if (empty($id_pengaduan) || empty($status) || empty($tanggapan_text)) {
        // Sebaiknya ada notifikasi error
        header("Location: detail_pengaduan.php?id=$id_pengaduan&error=1");
        exit;
    }

    // 1. Update status di tabel pengaduan
    $stmt_update = $koneksi->prepare("UPDATE pengaduan SET status = ? WHERE id_pengaduan = ?");
    $stmt_update->bind_param("si", $status, $id_pengaduan);
    $stmt_update->execute();

    // 2. Cek apakah sudah ada tanggapan sebelumnya
    $stmt_cek = $koneksi->prepare("SELECT id_tanggapan FROM tanggapan WHERE id_pengaduan = ?");
    $stmt_cek->bind_param("i", $id_pengaduan);
    $stmt_cek->execute();
    $result_cek = $stmt_cek->get_result();

    if ($result_cek->num_rows > 0) {
        // Jika sudah ada, UPDATE tanggapan yang ada
        $tanggapan = $result_cek->fetch_assoc();
        $id_tanggapan = $tanggapan['id_tanggapan'];

        $stmt_tanggapan = $koneksi->prepare("UPDATE tanggapan SET tanggapan = ?, id_petugas = ?, tanggal_tanggapan = NOW() WHERE id_tanggapan = ?");
        $stmt_tanggapan->bind_param("sii", $tanggapan_text, $id_petugas, $id_tanggapan);
    } else {
        // Jika belum ada, INSERT tanggapan baru
        $stmt_tanggapan = $koneksi->prepare("INSERT INTO tanggapan (id_pengaduan, tanggapan, id_petugas) VALUES (?, ?, ?)");
        $stmt_tanggapan->bind_param("isi", $id_pengaduan, $tanggapan_text, $id_petugas);
    }
    
    $stmt_tanggapan->execute();
    $stmt_update->close();
    $stmt_cek->close();
    $stmt_tanggapan->close();

    // Redirect kembali ke halaman detail dengan pesan sukses
    header("Location: detail_pengaduan.php?id=$id_pengaduan&success=1");
    exit;
} else {
    header("Location: dashboard.php");
    exit;
}
?>