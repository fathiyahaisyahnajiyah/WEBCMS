# WEBCMS
Proyek Tugas UAS Mata Kuliah CMS (Content Management System)

# AlumniConnect

**AlumniConnect – Website Direktori dan Pengelolaan Data Alumni**

## 📌 Deskripsi Project

AlumniConnect merupakan aplikasi berbasis web yang dibuat untuk menampilkan dan mengelola informasi data alumni. Website ini memungkinkan pengunjung melihat daftar alumni serta mencari informasi berdasarkan nama atau NIM.

Selain itu, administrator dapat mengelola data alumni melalui halaman khusus admin yang dilengkapi dengan fitur tambah, edit, hapus, dan unggah foto alumni.

## 🎯 Tujuan

- Memudahkan pengunjung dalam mencari informasi alumni.
- Mempermudah administrator dalam mengelola data alumni.
- Menyediakan informasi profil alumni secara terstruktur.
- Menerapkan konsep CRUD menggunakan framework CodeIgniter 3.

## 🛠️ Teknologi yang Digunakan

- **PHP** – Bahasa pemrograman sisi server.
- **CodeIgniter 3** – Framework pengembangan aplikasi web.
- **MySQL** – Database penyimpanan data alumni.
- **HTML** – Struktur halaman website.
- **CSS** – Pengaturan tampilan website.
- **Bootstrap 5.3.3** – Framework antarmuka.
- **JavaScript** – Mendukung fitur pencarian.
- **XAMPP** – Lingkungan pengembangan lokal.
- **phpMyAdmin** – Pengelolaan database.

## ✨ Fitur Website

### 1. Beranda Pengunjung
- Menampilkan daftar alumni.
- Menampilkan informasi alumni.
- Pencarian berdasarkan nama atau NIM.
- Melihat detail profil alumni.

### 2. Login Administrator
- Login menggunakan username dan password.
- Validasi login administrator.
- Pembatasan akses halaman admin.
- Konfirmasi sebelum logout.

### 3. Dashboard Administrator
- Menampilkan jumlah total alumni.
- Menyediakan navigasi pengelolaan data.
- Menampilkan informasi data alumni.

### 4. Pengelolaan Data Alumni (CRUD)
- **Create:** Menambahkan data alumni.
- **Read:** Melihat data alumni.
- **Update:** Mengubah data alumni.
- **Delete:** Menghapus data alumni dengan konfirmasi.

### 5. Pengelolaan Profil Alumni
Data alumni yang dikelola meliputi:
- Nama
- NIM
- Tahun masuk
- Tahun lulus
- Pekerjaan
- Nomor telepon
- Email
- Alamat
- Foto alumni

### 6. Notifikasi
- Pesan setelah berhasil menambahkan data.
- Pesan setelah berhasil mengedit data.
- Pesan setelah berhasil menghapus data.
- Konfirmasi sebelum menghapus data.
- Konfirmasi sebelum logout.

## 📂 Struktur Project

Struktur utama project CodeIgniter 3:

```text
AlumniConnect/
│
├── application/
│   ├── controllers/
│   ├── models/
│   ├── views/
│   │   ├── admin/
│   │   ├── home.php
│   │   └── detail.php
│   └── config/
│
├── assets/
│   ├── css/
│   │   └── style.css
│   └── uploads/
│       └── alumni/
│
├── system/
├── index.php
└── README.md
```

## ⚙️ Cara Menjalankan Project

1. Pastikan XAMPP sudah terinstal.
2. Jalankan Apache dan MySQL melalui XAMPP Control Panel.
3. Letakkan folder AlumniConnect di dalam folder `htdocs`.
4. Buka phpMyAdmin melalui browser.
5. Buat database untuk AlumniConnect.
6. Import file database project ke database tersebut.
7. Sesuaikan konfigurasi database pada file `application/config/database.php`.
8. Sesuaikan konfigurasi base URL pada `application/config/config.php`.
9. Buka website melalui browser menggunakan alamat lokal project.

## 🗄️ Database

Database MySQL digunakan untuk menyimpan informasi administrator dan data alumni.

Tabel utama yang digunakan adalah tabel alumni dengan `id_alumni` sebagai primary key.

## 🎨 Tampilan Website

AlumniConnect menggunakan kombinasi warna:
- Teal Green
- Soft Gray
- White

Desain dibuat sederhana dan responsif agar nyaman digunakan oleh pengunjung maupun administrator.

## 👨‍💻 Pengembang

**Project:** AlumniConnect  
**Jenis Aplikasi:** Website Direktori Alumni  
**Framework:** CodeIgniter 3

---

*AlumniConnect – Menghubungkan Informasi dan Data Alumni dalam Satu Platform.*
