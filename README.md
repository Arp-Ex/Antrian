# Aplikasi Antrian Digital Berbasis Web

Aplikasi sistem antrian sederhana namun handal menggunakan PHP Native (tanpa framework) dan MySQL. Cocok untuk puskesmas, klinik, kantor desa, atau pelayanan publik lainnya.

## 🚀 Fitur Utama
- **Pengunjung**: Ambil antrian berdasarkan layanan dengan nomor otomatis (A001, B001, dll).
- **Admin**: Dashboard kontrol untuk memanggil antrian, melihat sisa antrian, dan reset harian.
- **Display TV**: Tampilan full-screen yang auto-refresh untuk menampilkan nomor yang sedang dipanggil.
- **Teknologi**: PHP Native, PDO, AJAX (Fetch API), CSS Modern (Responsive).

## 📂 Struktur Folder
```
antrian-digital/
├── config/
│   └── database.php       # Koneksi database PDO
├── admin/
│   ├── login.php          # Halaman login admin
│   ├── dashboard.php      # Panel kontrol utama
│   └── action.php         # Logic login/logout
├── api/
│   ├── ambil_antrian.php  # API generate nomor
│   ├── panggil_antrian.php# API panggil nomor (Next)
│   └── antrian_sekarang.php # API data real-time
├── display/
│   └── index.php          # Halaman untuk layar TV
├── assets/
│   └── css/style.css      # Styling utama
├── index.php              # Halaman pengunjung (Kiosk)
└── database.sql           # File import database
```

## 🛠️ Cara Instalasi (XAMPP / Laragon)

1. **Persiapan Database**
   - Buka phpMyAdmin (http://localhost/phpmyadmin).
   - Buat database baru bernama `antrian_db`.
   - Import file `database.sql` ke dalam database tersebut.

2. **Konfigurasi**
   - Pastikan folder project berada di `C:\laragon\www\Antrian` atau `htdocs`.
   - Cek file `config/database.php` jika ada password database (default kosong untuk XAMPP/Laragon).

3. **Menjalankan Aplikasi**
   - **Halaman Pengunjung (Kiosk)**: Buka `http://localhost/Antrian`
   - **Halaman Admin**: Buka `http://localhost/Antrian/admin`
     - **Username**: `admin`
     - **Password**: `admin`
   - **Halaman Display (TV)**: Buka `http://localhost/Antrian/display`

## 📋 Penggunaan

1. **Reset Harian**: Sebelum pelayanan dimulai, Admin bisa menekan tombol "Reset Antrian Harian" di dashboard untuk menghapus data kemarin.
2. **Setup Layanan**: Untuk mengubah nama layanan atau loket, silakan edit tabel `services` dan `counters` di database.

## 🔒 Security Note
Aplikasi ini dibuat untuk penggunaan jaringan lokal (Intranet). Jika ingin dihosting online, pastikan menambahkan fitur keamanan tambahan (CSRF Protection, Strong Password Hashing update, dll).

---
*Dibuat dengan ❤️ menggunakan PHP Native Paling Murni.*
