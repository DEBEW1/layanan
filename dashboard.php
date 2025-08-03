<?php
require_once 'koneksi.php';
// Cek sesi login
if (!isset($_SESSION['login_admin'])) {
    header("Location: login.php");
    exit;
}
include 'templates/header.php';

// Ambil semua data pengaduan, join dengan tabel warga untuk mendapatkan nama pelapor
$query = "SELECT p.*, w.nama FROM pengaduan p JOIN warga w ON p.id_warga = w.id_warga ORDER BY p.tanggal_lapor DESC";
$result = mysqli_query($koneksi, $query);
?>

<div class="container">
    <h2>Daftar Pengaduan Masuk</h2>
    <p>Berikut adalah daftar semua pengaduan yang telah dikirim oleh pengguna.</p>
    
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal Lapor</th>
                    <th>Judul</th>
                    <th>Pelapor</th>
                    <th>Kategori</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($result) > 0): ?>
                    <?php $no = 1; while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= date('d M Y, H:i', strtotime($row['tanggal_lapor'])) ?></td>
                            <td><?= htmlspecialchars($row['judul_pengaduan']) ?></td>
                            <td><?= htmlspecialchars($row['nama']) ?></td>
                            <td><?= htmlspecialchars($row['kategori']) ?></td>
                            <td><span class="status status-<?= strtolower($row['status']) ?>"><?= ucfirst($row['status']) ?></span></td>
                            <td>
                                <a href="detail_pengaduan.php?id=<?= $row['id_pengaduan'] ?>" class="btn btn-sm">Lihat Detail</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7">Belum ada data pengaduan yang masuk.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'templates/footer.php'; ?>