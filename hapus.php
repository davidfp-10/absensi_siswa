<?php
// ============================================
// hapus.php - Hapus Data Absensi (Delete)
// ============================================
require_once 'koneksi.php';

// Ambil ID dari URL dan validasi
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    header('Location: index.php?pesan=' . urlencode('ID tidak valid.') . '&tipe=error');
    exit;
}

// Cari data absensi yang akan dihapus (untuk mengambil nama foto)
$stmt = $koneksi->prepare("
    SELECT a.id, a.foto, s.nama, s.kelas, a.tanggal
    FROM absensi a
    JOIN siswa s ON a.siswa_id = s.id
    WHERE a.id = ?
");
$stmt->bind_param('i', $id);
$stmt->execute();
$absensi = $stmt->get_result()->fetch_assoc();

if (!$absensi) {
    header('Location: index.php?pesan=' . urlencode('Data absensi tidak ditemukan.') . '&tipe=error');
    exit;
}

// Hapus foto dari folder jika ada
if (!empty($absensi['foto'])) {
    $path_foto = 'uploads/' . $absensi['foto'];
    if (file_exists($path_foto)) {
        unlink($path_foto);
    }
}

// Hapus dari database
$stmt = $koneksi->prepare("DELETE FROM absensi WHERE id = ?");
$stmt->bind_param('i', $id);

if ($stmt->execute()) {
    $pesan = 'Absensi ' . $absensi['nama'] . ' pada ' . formatTanggal($absensi['tanggal']) . ' berhasil dihapus.';
    header('Location: index.php?pesan=' . urlencode($pesan) . '&tipe=sukses');
} else {
    header('Location: index.php?pesan=' . urlencode('Gagal menghapus data. Coba lagi.') . '&tipe=error');
}
exit;
?>
