<?php
include 'fungsi.php';

// Cek login
requireLogin();

// Handle Delete jika ada parameter delete_id
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    $koneksi->query("DELETE FROM barang WHERE id = $id");
    header("Location: index.php");
    exit();
}

// Ambil semua data barang
$items = $koneksi->query("SELECT * FROM barang")->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Daftar Barang</title>
    <link rel="stylesheet" href="styleindex.css">
</head>

<body>
    <div class="container">

        <!-- NAVBAR SIMETRIS -->
        <nav>
            <a href="index.php">📦 Barang</a>
            <a href="transaksi.php">📝 Transaksi</a>
            <?php if (isSuperAdmin()): ?>
                <a href="users.php">👥 Users</a>
            <?php endif; ?>
            <a href="logout.php" style="color: red;">🚪 Logout</a>
        </nav>

        <!-- JUDUL SIMETRIS -->
        <div class="page-title">
            <h2>Daftar Barang</h2>
        </div>

        <!-- TABEL BARANG -->
        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Deskripsi</th>
                    <th>Stok</th>
                    <th>Tersedia</th>
                    <th>Lokasi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td><?= htmlspecialchars($item['nama']) ?></td>
                        <td><?= htmlspecialchars($item['deskripsi']) ?></td>
                        <td><?= htmlspecialchars($item['jumlah']) ?></td>
                        <td><?= htmlspecialchars($item['jumlah_tersedia']) ?></td>
                        <td><?= htmlspecialchars($item['lokasi']) ?></td>
                        <td>
                            <a href="form_barang.php?id=<?= $item['id'] ?>">Edit</a> |
                            <a href="peminjaman.php?action=pinjam&id=<?= $item['id'] ?>">Pinjam</a> |
                            <?php if ($item['jumlah_tersedia'] < $item['jumlah']): ?>
                                <a href="peminjaman.php?action=kembali&id=<?= $item['id'] ?>">Kembalikan</a> |
                            <?php endif; ?>
                            <a href="index.php?delete_id=<?= $item['id'] ?>" onclick="return confirm('Hapus?')">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- TOMBOL TAMBAH BARANG DI BAWAH TABEL -->
        <div class="tambah-container">
            <a class="btn-tambah" href="form_barang.php">+ Tambah Barang</a>
        </div>

    </div>
</body>

</html>
