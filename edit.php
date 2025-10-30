<?php
require_once 'inc/db.php';

$pesan = "";
$id = $_GET['id'] ?? null;

if (!$id) {
    die("ID peserta tidak ditemukan!");
}

// Ambil data peserta
$sql = "SELECT * FROM peserta WHERE id = :id";
$stmt = $koneksi->prepare($sql);
$stmt->execute([':id' => $id]);
$peserta = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$peserta) {
    die("Data peserta tidak ditemukan!");
}

// Jika form disubmit (tombol Simpan diklik)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = trim($_POST['nama']);
    $negara = trim($_POST['negara']);
    $peringkat = trim($_POST['peringkat']);
    $status = $_POST['status'];
    $tanggal_lahir = $_POST['tanggal_lahir'];

    if ($nama == "") {
        $pesan = "Nama wajib diisi!";
    } else {
        try {
            // Simpan data baru (salinan hasil edit)
            $sql_insert = "INSERT INTO peserta (nama, negara, peringkat, status, tanggal_lahir)
                           VALUES (:nama, :negara, :peringkat, :status, :tanggal_lahir)";
            $stmt_insert = $koneksi->prepare($sql_insert);
            $stmt_insert->execute([
                ':nama' => $nama,
                ':negara' => $negara,
                ':peringkat' => $peringkat,
                ':status' => $status,
                ':tanggal_lahir' => $tanggal_lahir
            ]);

            // Hapus data lama
            $sql_delete = "DELETE FROM peserta WHERE id = :id";
            $stmt_delete = $koneksi->prepare($sql_delete);
            $stmt_delete->execute([':id' => $id]);

            $pesan = "Data berhasil diperbarui!";
        } catch (PDOException $e) {
            $pesan = "Terjadi kesalahan saat menyimpan perubahan.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Peserta</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f9f9f9; padding: 20px; }
        h1 { text-align: center; }
        form {
            background-color: white;
            width: 400px;
            margin: 0 auto;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        label { font-weight: bold; }
        input, select {
            width: 100%; padding: 8px; margin: 6px 0 12px 0;
        }
        .btn {
            padding: 10px; background-color: #4CAF50; color: white;
            border: none; border-radius: 6px; cursor: pointer;
        }
        .btn:hover { background-color: #45a049; }
        .pesan { text-align: center; color: #d9534f; margin-bottom: 15px; }
    </style>
</head>
<body>

<h1>Edit Peserta</h1>

<?php if ($pesan): ?>
    <p class="pesan"><?= htmlspecialchars($pesan); ?></p>
<?php endif; ?>

<form method="POST" action="">
    <label>Nama:</label>
    <input type="text" name="nama" value="<?= htmlspecialchars($peserta['nama']); ?>" required>

    <label>Negara:</label>
    <input type="text" name="negara" value="<?= htmlspecialchars($peserta['negara']); ?>" required>

    <label>Peringkat:</label>
    <input type="number" name="peringkat" value="<?= htmlspecialchars($peserta['peringkat']); ?>">

    <label>Status:</label>
    <select name="status">
        <option value="aktif" <?= $peserta['status'] == 'aktif' ? 'selected' : ''; ?>>Aktif</option>
        <option value="eliminasi" <?= $peserta['status'] == 'eliminasi' ? 'selected' : ''; ?>>Eliminasi</option>
    </select>

    <label>Tanggal Lahir:</label>
    <input type="date" name="tanggal_lahir" value="<?= htmlspecialchars($peserta['tanggal_lahir']); ?>">

    <button type="submit" class="btn">Simpan Perubahan</button>
    <a href="index.php" class="btn" style="background-color: gray;">Kembali</a>
</form>

</body>
</html>
