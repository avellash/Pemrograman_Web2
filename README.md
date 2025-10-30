# Aplikasi Manajemen Data Peserta

Aplikasi ini dibuat menggunakan **PHP Native** dan **MySQL** untuk mengelola data peserta dengan fitur CRUD lengkap (Create, Read, Update, Delete), pencarian, dan pagination.

---

## 📋 Fitur yang Tersedia
- **Create** – Menambah data peserta baru dengan validasi server-side.  
- **Read (Daftar)** – Menampilkan tabel daftar peserta, urut berdasarkan waktu dibuat (terbaru di atas).  
- **Read (Detail)** – Melihat detail lengkap tiap peserta.  
- **Update** – Mengubah data peserta dengan prefill form otomatis.  
- **Delete** – Menghapus data peserta dengan konfirmasi sebelum dihapus.  
- **Pencarian** – Mencari peserta berdasarkan nama atau negara.  
- **Pagination** – Menampilkan 5 data per halaman.  
- **Validasi & Sanitasi** – Semua input divalidasi untuk mencegah SQL Injection dan XSS.  
- **Pesan Error Informatif** – Menampilkan pesan ramah tanpa stack trace.

---

## ⚙️ Kebutuhan Sistem
- PHP **versi 8.0 atau lebih baru**
- MySQL / MariaDB
- Server lokal seperti **XAMPP** atau **Laragon**
- Browser modern (Chrome, Edge, Firefox, dll)

---

## 🚀 Cara Instalasi & Konfigurasi
1. Salin folder proyek ke direktori server lokal:
   - XAMPP → `htdocs/webt2`
   - Laragon → `www/webt2`
2. Buat database baru dengan nama **webt2_db**
3. Jalankan perintah SQL berikut di phpMyAdmin:

   ```sql
   CREATE TABLE peserta (
     id INT AUTO_INCREMENT PRIMARY KEY,
     nama VARCHAR(150) NOT NULL,
     negara VARCHAR(100),
     peringkat INT,
     status ENUM('aktif','eliminasi') DEFAULT 'aktif',
     tanggal_lahir DATE,
     dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
     diperbarui_pada TIMESTAMP NULL ON UPDATE CURRENT_TIMESTAMP
   );
