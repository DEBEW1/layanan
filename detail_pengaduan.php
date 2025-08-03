<?php
require_once 'koneksi.php';
// Cek sesi login
if (!isset($_SESSION['login_admin'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: dashboard.php");
    exit;
}

$id_pengaduan = (int)$_GET['id'];
include 'templates/header.php';

// Ambil data pengaduan spesifik
$stmt = $koneksi->prepare("SELECT p.*, w.nama, w.email, w.telepon FROM pengaduan p JOIN warga w ON p.id_warga = w.id_warga WHERE p.id_pengaduan = ?");
$stmt->bind_param("i", $id_pengaduan);
$stmt->execute();
$result = $stmt->get_result();
$pengaduan = $result->fetch_assoc();

// Ambil data tanggapan jika ada
$stmt_tanggapan = $koneksi->prepare("SELECT t.*, a.nama_petugas FROM tanggapan t JOIN admin a ON t.id_petugas = a.id_petugas WHERE t.id_pengaduan = ?");
$stmt_tanggapan->bind_param("i", $id_pengaduan);
$stmt_tanggapan->execute();
$result_tanggapan = $stmt_tanggapan->get_result();
$tanggapan = $result_tanggapan->fetch_assoc();
?>

<div class="container">
    <a href="dashboard.php" class="btn btn-secondary mb-3">&larr; Kembali ke Dashboard</a>
    
    <?php if ($pengaduan): ?>
        <h2>Detail Pengaduan #<?= $pengaduan['id_pengaduan'] ?></h2>
        <div class="detail-grid">
            <div class="card">
                <h3>Informasi Pengaduan</h3>
                <p><strong>Judul:</strong> <?= htmlspecialchars($pengaduan['judul_pengaduan']) ?></p>
                <p><strong>Tanggal Lapor:</strong> <?= date('d M Y, H:i', strtotime($pengaduan['tanggal_lapor'])) ?></p>
                <p><strong>Kategori:</strong> <?= ucfirst(htmlspecialchars($pengaduan['kategori'])) ?></p>
                <p><strong>Status:</strong> <span class="status status-<?= strtolower($pengaduan['status']) ?>"><?= ucfirst($pengaduan['status']) ?></span></p>
                <hr>
                <h4>Deskripsi:</h4>
                <p><?= nl2br(htmlspecialchars($pengaduan['deskripsi'])) ?></p>

                <?php if (!empty($pengaduan['file_bukti'])): ?>
                    <h4>Bukti Foto:</h4>
                    <a href="../uploads/<?= htmlspecialchars($pengaduan['file_bukti']) ?>" target="_blank">
                        <img src="../uploads/<?= htmlspecialchars($pengaduan['file_bukti']) ?>" alt="Bukti Pengaduan" class="evidence-img">
                    </a>
                <?php endif; ?>
            </div>

            <div class="card">
                <h3>Informasi Pelapor</h3>
                <p><strong>Nama:</strong> <?= htmlspecialchars($pengaduan['nama']) ?></p>
                <p><strong>Email:</strong> <?= htmlspecialchars($pengaduan['email']) ?></p>
                <p><strong>Telepon:</strong> <?= htmlspecialchars($pengaduan['telepon']) ?></p>
                
                <hr>

                <h3>Tanggapan & Aksi</h3>
                <?php if ($tanggapan): ?>
                    <div class="alert alert-info">
                        <strong>Tanggapan oleh <?= htmlspecialchars($tanggapan['nama_petugas']) ?> pada <?= date('d M Y', strtotime($tanggapan['tanggal_tanggapan'])) ?>:</strong>
                        <p><?= nl2br(htmlspecialchars($tanggapan['tanggapan'])) ?></p>
                    </div>
                <?php endif; ?>

                <form action="proses_update.php" method="POST">
                    <input type="hidden" name="id_pengaduan" value="<?= $id_pengaduan ?>">
                    <div class="form-group">
                        <label for="status">Ubah Status</label>
                        <select name="status" id="status" required>
                            <option value="menunggu" <?= $pengaduan['status'] == 'menunggu' ? 'selected' : '' ?>>Menunggu</option>
                            <option value="diproses" <?= $pengaduan['status'] == 'diproses' ? 'selected' : '' ?>>Diproses</option>
                            <option value="selesai" <?= $pengaduan['status'] == 'selesai' ? 'selected' : '' ?>>Selesai</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="tanggapan">Tulis Tanggapan</label>
                        <textarea name="tanggapan" id="tanggapan" rows="5" required><?= htmlspecialchars($tanggapan['tanggapan'] ?? '') ?></textarea>
                    </div>
                    <button type="submit" class="btn">Simpan Perubahan</button>
                </form>
            </div>
        </div>
    <?php else: ?>
        <div class="alert alert-danger">Pengaduan tidak ditemukan.</div>
    <?php endif; ?>
</div>

<?php 
$stmt->close();
$stmt_tanggapan->close();
include 'templates/footer.php'; 
?>