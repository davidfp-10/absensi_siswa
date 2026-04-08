# 📋 AbsensiKu — Sistem Absensi Siswa PHP Native

Aplikasi web sederhana untuk manajemen absensi siswa menggunakan PHP Native + MySQL.

---

## 📁 Struktur File

```
absensi_siswa/
├── index.php        ← Halaman utama (daftar absensi)
├── tambah.php       ← Form tambah absensi
├── edit.php         ← Form edit absensi
├── hapus.php        ← Script hapus absensi
├── koneksi.php      ← Konfigurasi database
├── database.sql     ← Script SQL untuk membuat database
├── uploads/         ← Folder penyimpanan foto
│   └── .htaccess    ← Keamanan folder uploads
└── README.md        ← Panduan ini
```

---

## 🚀 Cara Menjalankan di Localhost (XAMPP)

### Langkah 1 — Install & Jalankan XAMPP
1. Download XAMPP dari https://www.apachefriends.org
2. Install dan buka **XAMPP Control Panel**
3. Klik **Start** pada **Apache** dan **MySQL**
4. Pastikan keduanya berwarna **hijau** (running)

### Langkah 2 — Salin File ke XAMPP
1. Buka folder instalasi XAMPP (biasanya `C:\xampp\htdocs\` di Windows)
2. Buat folder baru bernama `absensi_siswa`
3. Salin **semua file** dari project ini ke dalam folder tersebut
4. Pastikan folder `uploads/` ikut tersalin (boleh kosong)

### Langkah 3 — Buat Database
1. Buka browser dan pergi ke http://localhost/phpmyadmin
2. Klik tab **SQL** di bagian atas
3. Salin isi file `database.sql` dan tempel ke kolom SQL
4. Klik tombol **Go** / **Eksekusi**
5. Seharusnya database `absensi_db` dengan 2 tabel berhasil dibuat

**Atau cara alternatif:**
- Klik **Import** di phpMyAdmin
- Pilih file `database.sql` dari komputer kamu
- Klik **Go**

### Langkah 4 — Jalankan Aplikasi
1. Buka browser dan pergi ke: http://localhost/absensi_siswa/
2. Aplikasi siap digunakan! 🎉

---

## ⚙️ Konfigurasi Database

Jika username/password MySQL kamu berbeda dari default, edit file `koneksi.php`:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');    // Ganti jika berbeda
define('DB_PASS', '');        // Ganti jika kamu punya password
define('DB_NAME', 'absensi_db');
```

---

## ✨ Fitur Aplikasi

| Fitur              | Deskripsi |
|--------------------|-----------|
| 📊 Lihat Absensi   | Tabel lengkap dengan filter kelas, tanggal, dan status |
| ➕ Tambah Absensi  | Form dengan dropdown siswa, tanggal otomatis, upload foto |
| ✏️ Edit Absensi    | Ubah data termasuk ganti/hapus foto |
| 🗑️ Hapus Absensi   | Hapus data + foto otomatis ikut terhapus |
| 🖼️ Preview Foto    | Klik foto di tabel untuk lihat ukuran penuh |
| 🔍 Filter Data     | Filter berdasarkan kelas, tanggal, atau status |
| 📈 Statistik       | Ringkasan total, hadir, dan tidak hadir |

---

## 🔒 Keamanan yang Diterapkan

- **Prepared Statements** — Mencegah SQL Injection
- **htmlspecialchars** — Mencegah XSS
- **MIME Type Validation** — Validasi sungguhan tipe file gambar
- **Batas ukuran file** — Maksimal 2MB
- **htaccess di /uploads** — Mencegah eksekusi PHP di folder uploads
- **Nama file unik** — Nama foto di-generate otomatis (tidak bisa ditebak)

---

## 🛠️ Teknologi

- **PHP** 7.4+ (Native, tanpa framework)
- **MySQL** 5.7+ / MariaDB
- **MySQLi** dengan Prepared Statements
- **HTML5** + **CSS3** (tanpa framework CSS eksternal)
- **Font Awesome** 6 (CDN)
- **Google Fonts** — Plus Jakarta Sans

---

## 📝 Catatan untuk Pemula

- File `koneksi.php` adalah jantung dari aplikasi — di sinilah koneksi database dibuat
- Setiap file PHP menggunakan `require_once 'koneksi.php'` untuk mengakses database
- Folder `uploads/` harus bisa ditulis oleh web server (chmod 755)
- Jangan hapus file `.htaccess` di dalam folder `uploads/`

---

Dibuat dengan ❤️ untuk belajar PHP Native
