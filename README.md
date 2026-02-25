# Gym Membership Website

Aplikasi manajemen keanggotaan gym sederhana berbasis web dengan PHP Native dan MySQL.

## Fitur
- **Login Admin** (Keamanan Session)
- **Dashboard** Statistik Ringkas
- **Kelola Data Member** (Tambah, Edit, Hapus, Cetak Kartu*)
- **Kelola Paket Membership** (CRUD)
- **Transaksi Pembayaran**
- **Laporan Pendapatan & Transaksi**
- **Desain Modern** (Glassmorphism Dark UI)

## Persyaratan
- XAMPP (PHP 7.4 atau lebih baru)
- Web Browser (Chrome/Firefox/Edge)

## Cara Instalasi
1.  **Extract Folder**
    - Salin folder project `gym_membership` ke dalam folder `htdocs` di instalasi XAMPP Anda (biasanya di `C:\xampp\htdocs\`).

2.  **Buat Database**
    - Buka **XAMPP Control Panel** dan start **Apache** & **MySQL**.
    - Buka browser dan akses `http://localhost/phpmyadmin`.
    - Buat database baru dengan nama `gym_membership`.
    - Klik tab **Import**, pilih file `database.sql` yang ada di dalam folder project, lalu klik **Go/Kirim**.

3.  **Akses Aplikasi**
    - Buka browser dan kunjungi: `http://localhost/gym_membership/`
    - Login dengan akun default:
        - **Username**: `admin`
        - **Password**: `admin123`

## Struktur Folder
- `assets/` - File CSS, JS, dan Gambar
- `auth/` - Script untuk Login/Logout
- `config/` - Koneksi Database
- `includes/` - Header, Sidebar, Footer (Layout)
- `modules/` - Fitur utama (Member, Paket, Pembayaran, Laporan)

## Catatan Pengembang
- Password admin disimpan menggunakan hash `password_hash()` (PHP Default).
- Untuk mengubah password default, silakan generate hash baru atau buat fitur ubah password.
