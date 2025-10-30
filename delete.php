<?php
require_once 'inc/db.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    die("ID peserta tidak ditemukan!");
}

try {
    $stmt = $koneksi->prepare("DELETE FROM peserta WHERE id = ?");
    $stmt->execute([$id]);

    header("Location: index.php?pesan=hapus_sukses");
    exit;
} catch (PDOException $e) {
    die("Gagal menghapus data: " . $e->getMessage());
}
?>
