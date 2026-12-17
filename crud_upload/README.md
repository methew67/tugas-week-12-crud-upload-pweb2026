# CRUD Data Siswa dengan Upload Pas Foto (PHP & MySQL)

Aplikasi CRUD sederhana untuk mengelola biodata siswa beserta upload pas foto ukuran 3x4 menggunakan PHP Native (`mysqli`) dan MySQL.

## Struktur Folder

```text
crud_upload/
├── images/
│   └── .gitkeep
├── .gitignore
├── database.sql
├── koneksi.php
├── index.php
├── form_simpan.php
├── proses_simpan.php
├── form_ubah.php
├── proses_ubah.php
├── proses_hapus.php
└── README.md
```

## Cara Menjalankan di XAMPP

1. Salin folder `crud_upload` ke dalam `xampp/htdocs/crud_upload`.
2. Jalankan **Apache** dan **MySQL** melalui XAMPP Control Panel.
3. Buka `http://localhost/phpmyadmin`, lalu import file `database.sql` (otomatis membuat database `db_siswa` dan tabel `siswa`).
4. Sesuaikan konfigurasi di `koneksi.php` jika username/password MySQL berbeda (default XAMPP: user `root`, password kosong).
5. Buka browser dan akses:
   `http://localhost/crud_upload/`

## Cara Push ke GitHub

Masuk ke dalam folder `crud_upload`, lalu jalankan perintah berikut:

```bash
cd crud_upload
git init
git add .
git commit -m "Initial commit: CRUD Data Siswa dengan upload foto"
git branch -M main
git remote add origin https://github.com/USERNAME/NAMA-REPO.git
git push -u origin main
```
