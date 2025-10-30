<?php
require_once 'inc/db.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    die("ID peserta tidak ditemukan!");
}

// Ambil data peserta
$stmt = $koneksi->prepare("SELECT * FROM peserta WHERE id = ?");
$stmt->execute([$id]);
$peserta = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$peserta) {
    die("Data peserta tidak ditemukan!");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Peserta</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f9f9f9; margin: 40px; }
        .container { background: white; padding: 20px; border-radius: 10px; width: 400px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        h2 { text-align: center; }
        .data p { margin: 8px 0; }
        .label { font-weight: bold; }
        .btn { display: inline-block; margin-top: 20px; padding: 10px 15px; text-decoration: none; color: white; background: #007BFF; border-radius: 5px; }
        .btn:hover { background: #0056b3; }
    </style>
</head>
<body>

<div class="container">
    <h2>Detail Peserta</h2>
    <div class="data">
        <p><span class="label">Nama:</span> <?= htmlspecialchars($peserta['nama']); ?></p>
        <p><span class="label">Negara:</span> <?= htmlspecialchars($peserta['negara']); ?></p>
        <p><span class="label">Peringkat:</span> <?= htmlspecialchars($peserta['peringkat']); ?></p>
        <p><span class="label">Status:</span> <?= htmlspecialchars($peserta['status']); ?></p>
        <p><span class="label">Tanggal Lahir:</span> <?= htmlspecialchars($peserta['tanggal_lahir']); ?></p>
        <p><span class="label">Dibuat Pada:</span> <?= htmlspecialchars($peserta['dibuat_pada']); ?></p>
        <p><strong>Diperbarui Pada:</strong> <?= htmlspecialchars($peserta['diperbarui_pada'] ?? 'Belum pernah diperbarui'); ?></p>
    </div>
    <a href="index.php" class="btn">Kembali</a>
</div>

</body>
</html>
