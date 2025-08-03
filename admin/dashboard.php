<?php
include 'koneksi.php';

// Cek apakah pengguna sudah login, jika tidak, kembalikan ke halaman login
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Mengambil semua data pengaduan dan menggabungkannya dengan tabel user dan kategori
$query_pengaduan = "
    SELECT 
        p.id, 
        p.judul_pengaduan, 
        p.status, 
        p.tanggal_lapor,
        u.nama AS nama_warga,
        k.nama_kategori
    FROM pengaduan p
    JOIN users u ON p.id_warga = u.id
    JOIN kategori k ON p.id_kategori = k.id
    ORDER BY p.tanggal_lapor DESC
";
$result_pengaduan = mysqli_query($koneksi, $query_pengaduan);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Dashboard Admin</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background-color: #f9f9f9; }
        .header { background-color: #333; color: white; padding: 15px 25px; display: flex; justify-content: space-between; align-items: center; }
        .header h1 { margin: 0; font-size: 24px; }
        .header a { color: #ffc107; text-decoration: none; }
        .container { padding: 25px; }
        table { width: 100%; border-collapse: collapse; background-color: white; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        th, td { padding: 15px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #f2f2f2; }
        select { padding: 8px; border-radius: 4px; }
        .status-badge { padding: 5px 12px; color: white; border-radius: 15px; font-size: 12px; display: inline-block; min-width: 70px; text-align: center;}
        .status-Menunggu { background-color: #ffc107; }
        .status-Diproses { background-color: #007bff; }
        .status-Selesai { background-color: #28a745; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Dashboard Pengaduan Warga</h1>
        <div>
            <span>Selamat Datang, <?php echo htmlspecialchars($_SESSION['user_nama']); ?>!</span> |
            <a href="logout.php">Keluar</a>
        </div>
    </div>
    <div class="container">
        <h3>Daftar Semua Pengaduan Masuk</h3>
        <table>
            <thead>
                <tr>
                    <th>ID Laporan</th>
                    <th>Judul Laporan</th>
                    <th>Pelapor</th>
                    <th>Kategori</th>
                    <th>Tanggal Masuk</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result_pengaduan)): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['judul_pengaduan']); ?></td>
                    <td><?php echo htmlspecialchars($row['nama_warga']); ?></td>
                    <td><?php echo htmlspecialchars($row['nama_kategori']); ?></td>
                    <td><?php echo date('d M Y, H:i', strtotime($row['tanggal_lapor'])); ?></td>
                    <td><span class="status-badge status-<?php echo $row['status']; ?>"><?php echo $row['status']; ?></span></td>
                    <td>
                        <form action="update_status.php" method="POST">
                            <input type="hidden" name="id_pengaduan" value="<?php echo $row['id']; ?>">
                            <select name="status" onchange="this.form.submit()">
                                <option value="Menunggu" <?php echo ($row['status'] == 'Menunggu') ? 'selected' : ''; ?>>Menunggu</option>
                                <option value="Diproses" <?php echo ($row['status'] == 'Diproses') ? 'selected' : ''; ?>>Diproses</option>
                                <option value="Selesai" <?php echo ($row['status'] == 'Selesai') ? 'selected' : ''; ?>>Selesai</option>
                            </select>
                        </form>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>