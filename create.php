<?php
require_once 'inc/db.php'; // koneksi database

$pesan = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = trim($_POST['nama']);
    $negara = trim($_POST['negara']);
    $peringkat = trim($_POST['peringkat']);
    $status = $_POST['status'] ?? 'aktif';
    $tanggal_lahir = $_POST['tanggal_lahir'] ?? null;

    // Validasi sederhana
    if ($nama == "") {
        $pesan = "Nama wajib diisi!";
    } else {
        try {
            $sql = "INSERT INTO peserta (nama, negara, peringkat, status, tanggal_lahir)
                    VALUES (:nama, :negara, :peringkat, :status, :tanggal_lahir)";
            $stmt = $koneksi->prepare($sql);
            $stmt->execute([
                ':nama' => $nama,
                ':negara' => $negara,
                ':peringkat' => $peringkat,
                ':status' => $status,
                ':tanggal_lahir' => $tanggal_lahir
            ]);
            $pesan = "Data peserta berhasil ditambahkan!";
        } catch (PDOException $e) {
            $pesan = "Terjadi kesalahan saat menyimpan data.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Peserta - WebT2</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
            padding: 20px;
        }
        h1 {
            text-align: center;
        }
        form {
            background-color: white;
            width: 400px;
            margin: 0 auto;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        label {
            font-weight: bold;
        }
        input, textarea, select {
            width: 100%;
            padding: 8px;
            margin: 6px 0 12px 0;
        }
        .btn {
            display: inline-block;
            padding: 10px;
            background-color: #4CAF50;
            color: white;
            text-decoration: none;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        .btn:hover {
            background-color: #45a049;
        }
        .pesan {
            text-align: center;
            color: #d9534f;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<h1>Tambah Peserta</h1>

<?php if ($pesan): ?>
    <p class="pesan"><?= htmlspecialchars($pesan); ?></p>
<?php endif; ?>

<form method="POST" action="">
    <label>Nama:</label>
    <input type="text" name="nama" required>

    <label>Negara:</label>
    <input type="text" name="negara" placeholder="Masukkan nama negara" required>

    <label>Peringkat:</label>
    <input type="number" name="peringkat" min="1">

    <label>Status:</label>
    <select name="status">
        <option value="aktif">Aktif</option>
        <option value="eliminasi">Eliminasi</option>
    </select>

    <label>Tanggal Lahir:</label>
    <input type="date" name="tanggal_lahir">

    <button type="submit" class="btn">Simpan</button>
    <a href="index.php" class="btn" style="background-color: gray;">Kembali</a>
</form>

</body>
</html>
