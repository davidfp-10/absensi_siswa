<?php
// ============================================
// koneksi.php - Konfigurasi Database
// ============================================

// Pengaturan database - sesuaikan dengan konfigurasi XAMPP kamu
define('DB_HOST', 'localhost');
define('DB_USER', 'root');      // Username MySQL (default XAMPP: root)
define('DB_PASS', '');          // Password MySQL (default XAMPP: kosong)
define('DB_NAME', 'absensi_db');

// Membuat koneksi ke database menggunakan MySQLi
$koneksi = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Cek apakah koneksi berhasil
if ($koneksi->connect_error) {
    die('
        <div style="
            font-family: Arial, sans-serif;
            background: #fee2e2;
            color: #991b1b;
            padding: 20px;
            margin: 20px;
            border-radius: 8px;
            border: 1px solid #fca5a5;
        ">
            <strong>❌ Koneksi Database Gagal!</strong><br>
            Error: ' . $koneksi->connect_error . '<br><br>
            <small>Pastikan XAMPP sudah berjalan dan database sudah dibuat.</small>
        </div>
    ');
}

// Set charset ke UTF-8 agar karakter Indonesia tampil dengan benar
$koneksi->set_charset('utf8mb4');

// Fungsi helper untuk sanitasi input (mencegah XSS)
function bersihkan($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

// Fungsi untuk format tanggal Indonesia
function formatTanggal($tanggal) {
    $bulan = [
        '01' => 'Januari', '02' => 'Februari', '03' => 'Maret',
        '04' => 'April',   '05' => 'Mei',       '06' => 'Juni',
        '07' => 'Juli',    '08' => 'Agustus',   '09' => 'September',
        '10' => 'Oktober', '11' => 'November',  '12' => 'Desember'
    ];
    $t = explode('-', $tanggal);
    return $t[2] . ' ' . $bulan[$t[1]] . ' ' . $t[0];
}
?>
