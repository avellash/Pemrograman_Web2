<?php
require_once 'inc/db.php';

// Ambil semua data peserta
$sql = "SELECT * FROM peserta ORDER BY id DESC";
$stmt = $koneksi->query($sql);
$peserta = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Cek pesan sukses dari URL
$pesan = "";
if (isset($_GET['pesan'])) {
    switch ($_GET['pesan']) {
        case 'tambah_sukses': $pesan = "Peserta berhasil ditambahkan!"; break;
        case 'edit_sukses': $pesan = "Data peserta berhasil diperbarui!"; break;
        case 'hapus_sukses': $pesan = "Data peserta berhasil dihapus!"; break;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Peserta</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            padding: 20px;
        }
        h1 {
            text-align: center;
        }
        table {
            width: 90%;
            margin: 20px auto;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #4CAF50;
            color: white;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
        .btn {
            padding: 6px 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            color: white;
        }
        .btn-edit { background-color: #007bff; }
        .btn-hapus { background-color: #dc3545; }
        .btn-detail { background-color: #17a2b8; }
        .btn-tambah {
            display: inline-block;
            margin: 10px auto;
            background-color: #28a745;
            padding: 10px 14px;
            color: white;
            border-radius: 6px;
            text-decoration: none;
        }
        .pesan {
            text-align: center;
            color: green;
            font-weight: bold;
        }
    </style>
</head>
<body>

<h1>Data Peserta</h1>

<?php if ($pesan): ?>
    <p class="pesan"><?= htmlspecialchars($pesan); ?></p>
<?php endif; ?>

<a href="create.php" class="btn-tambah">+ Tambah Peserta Baru</a>

<table>
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>Negara</th>
        <th>Peringkat</th>
        <th>Status</th>
        <th>Tanggal Lahir</th>
        <th>Aksi</th>
    </tr>

    <?php if (count($peserta) > 0): ?>
        <?php foreach ($peserta as $row): ?>
            <tr>
                <td><?= $row['id']; ?></td>
                <td><?= htmlspecialchars($row['nama']); ?></td>
                <td><?= htmlspecialchars($row['negara']); ?></td>
                <td><?= htmlspecialchars($row['peringkat']); ?></td>
                <td><?= htmlspecialchars($row['status']); ?></td>
                <td><?= htmlspecialchars($row['tanggal_lahir']); ?></td>
                <td>
                    <a href="detail.php?id=<?= $row['id']; ?>" class="btn btn-detail">Detail</a>
                    <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-edit">Edit</a>
                    <a href="delete.php?id=<?= $row['id']; ?>" class="btn btn-hapus" onclick="return confirm('Yakin mau hapus data ini?')">Hapus</a>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr><td colspan="7">Belum ada data peserta.</td></tr>
    <?php endif; ?>
</table>

</body>
</html>
