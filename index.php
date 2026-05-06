<?php
require_once 'config/database.php';

$pesan = $_GET['pesan'] ?? '';

// Mengambil data dari tabel barang
$stmt = $pdo->query("SELECT * FROM barang ORDER BY id DESC");
$barang_list = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Inventaris Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Daftar Inventaris Barang</h2>

    <?php if ($pesan == 'tambah_sukses'): ?>
        <div class="alert alert-success">Data barang berhasil ditambahkan!</div>
    <?php elseif ($pesan == 'edit_sukses'): ?>
        <div class="alert alert-success">Data barang berhasil diubah!</div>
    <?php elseif ($pesan == 'hapus_sukses'): ?>
        <div class="alert alert-success">Data barang berhasil dihapus!</div>
    <?php endif; ?>

    <a href="create.php" class="btn btn-primary mb-3">+ Tambah Barang</a>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Jumlah</th>
                <th>Harga</th>
                <th>Lokasi</th>
                <th width="150">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($barang_list) > 0): ?>
                <?php $no = 1; foreach ($barang_list as $row): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['nama_barang']) ?></td>
                        <td><?= htmlspecialchars($row['kategori']) ?></td>
                        <td><?= htmlspecialchars($row['jumlah']) ?></td>
                        <td>Rp <?= number_format($row['harga'], 2, ',', '.') ?></td>
                        <td><?= htmlspecialchars($row['lokasi']) ?></td>
                        <td>
                            <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus barang ini?');">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" class="text-center">Belum ada data barang.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>