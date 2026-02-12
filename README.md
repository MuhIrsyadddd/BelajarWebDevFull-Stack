# 🚀 Aplikasi Manajemen User (PHP Native CRUD)

![PHP](https://img.shields.io/badge/Backend-PHP_Native-blue?style=for-the-badge&logo=php)
![MySQL](https://img.shields.io/badge/Database-MySQL-orange?style=for-the-badge&logo=mysql)
![HTML5](https://img.shields.io/badge/Frontend-HTML5_%26_CSS3-E34F26?style=for-the-badge&logo=html5)
![Status](https://img.shields.io/badge/Status-Selesai-success?style=for-the-badge)

Aplikasi berbasis web sederhana untuk mengelola data user. Project ini dibuat **tanpa framework (Native)** dengan tujuan memahami konsep dasar logika Backend, interaksi Database, dan manipulasi Frontend.

---

## 📸 Tampilan Aplikasi

*(Simpan screenshot dashboard kamu dengan nama `screenshot_dashboard.png` lalu taruh di folder project agar gambar muncul di sini)*

![Tampilan Dashboard](screenshot_dashboard.png)

---

## 🔥 Fitur Utama

Aplikasi ini mencakup siklus lengkap **CRUD** (Create, Read, Update, Delete):

1.  **Create (Tambah Data):** Mendaftarkan user baru ke database dengan validasi input.
2.  **Read (Lihat Data):** Menampilkan data user dari database MySQL ke dalam tabel yang rapi.
3.  **Update (Edit Data):** Mengedit data username dan email user yang sudah ada (Form otomatis terisi data lama).
4.  **Delete (Hapus Data):** Menghapus user secara permanen dari database dengan fitur konfirmasi JavaScript (Alert).
5.  **Status Toggle:** Warna status (Active/Banned) berubah otomatis sesuai data di database.
6.  **Responsive Design:** Tampilan tabel dan menu menyesuaikan layar HP (Mobile Friendly).

---

## 🛠️ Teknologi yang Digunakan

* **Bahasa Program:** PHP (Native)
* **Database:** MySQL (via XAMPP)
* **Frontend:** HTML5, CSS3 (Custom Styling & Flexbox), JavaScript Dasar
* **Server Lokal:** Apache

---

## ⚙️ Cara Menjalankan Project (Instalasi)

Karena aplikasi ini menggunakan PHP, kamu tidak bisa langsung membukanya dengan klik ganda. Ikuti langkah ini:

### 1. Persiapan
Pastikan kamu sudah menginstall **XAMPP** di laptopmu.

### 2. Pasang Project
1.  Download atau Clone repository ini.
2.  Pindahkan folder project ke dalam `C:\xampp\htdocs\`.
3.  Ubah nama foldernya menjadi **`belajarweb`**.

### 3. Setup Database
1.  Buka **XAMPP Control Panel** dan nyalakan **Apache** & **MySQL**.
2.  Buka browser dan akses `http://localhost/phpmyadmin`.
3.  Buat database baru dengan nama: **`db_belajarweb`**.
4.  Klik tab **SQL** dan copy-paste kode berikut untuk membuat tabel:

```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    status VARCHAR(20) DEFAULT 'Active'
);

-- (Opsional) Data Dummy untuk percobaan awal
INSERT INTO users (username, email, status) VALUES 
('IrsyadDev', 'irsyad@gmail.com', 'Active'),
('KotlinMaster', 'kotlin@code.com', 'Banned');