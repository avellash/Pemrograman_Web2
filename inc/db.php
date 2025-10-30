<?php
// Koneksi ke database menggunakan PDO
$host = 'localhost';
$nama_db = 'webt2_db';
$pengguna = 'root';
$kata_sandi = '';

try {
    // Buat koneksi
    $koneksi = new PDO("mysql:host=$host;dbname=$nama_db;charset=utf8", $pengguna, $kata_sandi);
    // Mode error biar bisa tangani exception
    $koneksi->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Pesan error ramah pengguna
    die("Koneksi ke database gagal. Silakan periksa pengaturan koneksi.");
}
?>
