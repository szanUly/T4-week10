<?php
require_once 'config/database.php';
$pesan = '';

$id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("SELECT * FROM barang WHERE id = :id");
$stmt->execute([':id' => $id]);
$barang = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$barang) {
    die("Data barang tidak ditemukan!");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_barang = trim($_POST['nama_barang'] ?? '');
    $kategori    = trim($_POST['kategori'] ?? '');
    $jumlah      = (int)($_POST['jumlah'] ?? 0);
    $harga       = (float)($_POST['harga'] ?? 0);
    $lokasi      = trim($_POST['lokasi'] ?? '');

    if (!empty($nama_barang) && !empty($kategori) && !empty($harga)) {
        $stmt = $pdo->prepare("UPDATE barang SET nama_barang = :nama_barang, kategori = :kategori, jumlah = :jumlah, harga = :harga, lokasi = :lokasi WHERE id = :id");
        $stmt->execute([
            ':nama_barang' => $nama_barang,
            ':kategori'    => $kategori,
            ':jumlah'      => $jumlah,
            ':harga'       => $harga,
            ':lokasi'      => $lokasi,
            ':id'          => $id
        ]);
        
        header("Location: index.php?pesan=edit_sukses");
        exit;
    } else {
        $pesan = "Nama Barang, Kategori, dan Harga wajib diisi!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5" style="max-width: 600px;">
    <h2>Edit Data Barang</h2>

    <?php if ($pesan): ?>
        <div class="alert alert-danger"><?= $pesan ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Nama Barang</label>
            <input type="text" name="nama_barang" class="form-control" value="<?= htmlspecialchars($barang['nama_barang']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Kategori</label>
            <input type="text" name="kategori" class="form-control" value="<?= htmlspecialchars($barang['kategori']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Jumlah</label>
            <input type="number" name="jumlah" class="form-control" value="<?= htmlspecialchars($barang['jumlah']) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Harga</label>
            <input type="number" step="0.01" name="harga" class="form-control" value="<?= htmlspecialchars($barang['harga']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Lokasi</label>
            <input type="text" name="lokasi" class="form-control" value="<?= htmlspecialchars($barang['lokasi']) ?>">
        </div>
        <button type="submit" class="btn btn-primary">Update Data</button>
        <a href="index.php" class="btn btn-secondary"><- Batal</a>
    </form>
</div>
</body>
</html>