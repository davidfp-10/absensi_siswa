<?php
// ============================================
// index.php - Halaman Utama (Read)
// ============================================
require_once 'koneksi.php';

// Ambil pesan notifikasi dari URL (jika ada)
$pesan   = isset($_GET['pesan'])  ? bersihkan($_GET['pesan'])  : '';
$tipe    = isset($_GET['tipe'])   ? bersihkan($_GET['tipe'])   : '';

// Filter pencarian
$filter_kelas   = isset($_GET['kelas'])   ? bersihkan($_GET['kelas'])   : '';
$filter_tanggal = isset($_GET['tanggal']) ? bersihkan($_GET['tanggal']) : '';
$filter_status  = isset($_GET['status'])  ? bersihkan($_GET['status'])  : '';

// Query untuk mengambil semua data absensi beserta nama siswa
$sql = "
    SELECT 
        a.id,
        s.nama,
        s.kelas,
        a.tanggal,
        a.status_hadir,
        a.foto,
        a.created_at
    FROM absensi a
    JOIN siswa s ON a.siswa_id = s.id
    WHERE 1=1
";

$params = [];
$types  = '';

if (!empty($filter_kelas)) {
    $sql    .= " AND s.kelas = ?";
    $params[] = $filter_kelas;
    $types   .= 's';
}
if (!empty($filter_tanggal)) {
    $sql    .= " AND a.tanggal = ?";
    $params[] = $filter_tanggal;
    $types   .= 's';
}
if (!empty($filter_status)) {
    $sql    .= " AND a.status_hadir = ?";
    $params[] = $filter_status;
    $types   .= 's';
}

$sql .= " ORDER BY a.tanggal DESC, s.kelas ASC, s.nama ASC";

$stmt = $koneksi->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$hasil = $stmt->get_result();
$data_absensi = $hasil->fetch_all(MYSQLI_ASSOC);

// Ambil daftar kelas unik untuk filter dropdown
$kelas_result = $koneksi->query("SELECT DISTINCT kelas FROM siswa ORDER BY kelas ASC");
$daftar_kelas = $kelas_result->fetch_all(MYSQLI_ASSOC);

// Hitung statistik
$total      = count($data_absensi);
$hadir      = count(array_filter($data_absensi, fn($r) => $r['status_hadir'] === 'Hadir'));
$tidak_hadir = $total - $hadir;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Absensi Siswa</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        /* ===== RESET & VARIABEL ===== */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --biru:       #2563eb;
            --biru-tua:   #1d4ed8;
            --biru-muda:  #eff6ff;
            --hijau:      #16a34a;
            --hijau-muda: #f0fdf4;
            --merah:      #dc2626;
            --merah-muda: #fef2f2;
            --kuning:     #d97706;
            --kuning-muda:#fffbeb;
            --abu:        #6b7280;
            --abu-muda:   #f9fafb;
            --border:     #e5e7eb;
            --teks:       #111827;
            --teks-sub:   #6b7280;
            --putih:      #ffffff;
            --shadow-sm:  0 1px 2px rgba(0,0,0,.05);
            --shadow:     0 4px 6px -1px rgba(0,0,0,.1), 0 2px 4px -2px rgba(0,0,0,.1);
            --shadow-lg:  0 10px 15px -3px rgba(0,0,0,.1), 0 4px 6px -4px rgba(0,0,0,.1);
            --radius:     12px;
            --radius-sm:  8px;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f1f5f9;
            color: var(--teks);
            min-height: 100vh;
        }

        /* ===== HEADER ===== */
        .header {
            background: linear-gradient(135deg, #1e40af 0%, #2563eb 60%, #3b82f6 100%);
            color: white;
            padding: 0 24px;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 4px 20px rgba(37,99,235,.35);
        }
        .header-inner {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 68px;
            gap: 16px;
        }
        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: white;
        }
        .logo-icon {
            width: 42px; height: 42px;
            background: rgba(255,255,255,.2);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px;
            backdrop-filter: blur(4px);
        }
        .logo-teks h1 { font-size: 17px; font-weight: 700; line-height: 1.2; }
        .logo-teks span { font-size: 12px; opacity: .75; font-weight: 400; }
        .btn-tambah {
            display: flex; align-items: center; gap: 8px;
            background: white; color: var(--biru);
            padding: 9px 20px; border-radius: 50px;
            font-weight: 700; font-size: 14px;
            text-decoration: none;
            box-shadow: 0 2px 10px rgba(0,0,0,.15);
            transition: all .2s;
            white-space: nowrap;
        }
        .btn-tambah:hover { transform: translateY(-1px); box-shadow: 0 4px 16px rgba(0,0,0,.2); }

        /* ===== MAIN ===== */
        .main { max-width: 1200px; margin: 0 auto; padding: 28px 24px; }

        /* ===== NOTIFIKASI ===== */
        .notif {
            display: flex; align-items: center; gap: 12px;
            padding: 14px 18px; border-radius: var(--radius-sm);
            margin-bottom: 24px; font-size: 14px; font-weight: 500;
            animation: slideDown .3s ease;
        }
        @keyframes slideDown { from { opacity:0; transform:translateY(-10px); } to { opacity:1; transform:translateY(0); } }
        .notif-sukses { background: var(--hijau-muda); color: #15803d; border: 1px solid #bbf7d0; }
        .notif-error  { background: var(--merah-muda);  color: #b91c1c; border: 1px solid #fecaca; }
        .notif-icon { font-size: 18px; }

        /* ===== STATISTIK ===== */
        .stat-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }
        .stat-card {
            background: var(--putih);
            border-radius: var(--radius);
            padding: 20px;
            display: flex; align-items: center; gap: 16px;
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--border);
            transition: transform .2s, box-shadow .2s;
        }
        .stat-card:hover { transform: translateY(-2px); box-shadow: var(--shadow); }
        .stat-icon {
            width: 52px; height: 52px; border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            font-size: 22px; flex-shrink: 0;
        }
        .stat-icon.biru   { background: var(--biru-muda); color: var(--biru); }
        .stat-icon.hijau  { background: var(--hijau-muda); color: var(--hijau); }
        .stat-icon.merah  { background: var(--merah-muda); color: var(--merah); }
        .stat-angka { font-size: 28px; font-weight: 800; line-height: 1; }
        .stat-label { font-size: 13px; color: var(--teks-sub); font-weight: 500; margin-top: 4px; }

        /* ===== KARTU KONTEN ===== */
        .kartu {
            background: var(--putih);
            border-radius: var(--radius);
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--border);
            overflow: hidden;
        }
        .kartu-header {
            padding: 18px 24px;
            border-bottom: 1px solid var(--border);
            display: flex; align-items: center; justify-content: space-between;
            flex-wrap: wrap; gap: 12px;
        }
        .kartu-judul {
            font-size: 16px; font-weight: 700;
            display: flex; align-items: center; gap: 8px;
        }
        .kartu-judul i { color: var(--biru); }

        /* ===== FILTER ===== */
        .filter-form {
            display: flex; flex-wrap: wrap; gap: 10px; align-items: flex-end;
        }
        .filter-grup { display: flex; flex-direction: column; gap: 4px; }
        .filter-grup label { font-size: 11px; font-weight: 600; color: var(--teks-sub); text-transform: uppercase; letter-spacing: .5px; }
        .filter-input {
            padding: 8px 12px;
            border: 1.5px solid var(--border);
            border-radius: var(--radius-sm);
            font-size: 13px;
            font-family: inherit;
            background: var(--abu-muda);
            color: var(--teks);
            transition: border-color .2s;
            cursor: pointer;
        }
        .filter-input:focus { outline: none; border-color: var(--biru); background: white; }
        .btn { display: inline-flex; align-items: center; gap: 6px; padding: 8px 16px; border-radius: var(--radius-sm); font-size: 13px; font-weight: 600; cursor: pointer; text-decoration: none; border: none; transition: all .15s; font-family: inherit; }
        .btn-primer  { background: var(--biru); color: white; }
        .btn-primer:hover  { background: var(--biru-tua); }
        .btn-sekunder { background: var(--abu-muda); color: var(--teks); border: 1.5px solid var(--border); }
        .btn-sekunder:hover { background: var(--border); }
        .btn-edit    { background: var(--kuning-muda); color: var(--kuning); border: 1px solid #fde68a; font-size: 12px; padding: 5px 10px; }
        .btn-edit:hover { background: #fde68a; }
        .btn-hapus   { background: var(--merah-muda); color: var(--merah); border: 1px solid #fecaca; font-size: 12px; padding: 5px 10px; }
        .btn-hapus:hover { background: #fecaca; }

        /* ===== TABEL ===== */
        .tabel-wrapper { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        thead { background: var(--abu-muda); }
        thead th {
            padding: 12px 16px;
            text-align: left;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .6px;
            color: var(--teks-sub);
            border-bottom: 1.5px solid var(--border);
            white-space: nowrap;
        }
        tbody tr { border-bottom: 1px solid var(--border); transition: background .15s; }
        tbody tr:last-child { border-bottom: none; }
        tbody tr:hover { background: #f8fafc; }
        td { padding: 14px 16px; vertical-align: middle; }
        .td-no { color: var(--teks-sub); font-size: 13px; width: 48px; }

        /* ===== BADGE ===== */
        .badge {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 4px 10px; border-radius: 50px;
            font-size: 12px; font-weight: 600; white-space: nowrap;
        }
        .badge-hadir      { background: var(--hijau-muda); color: #15803d; }
        .badge-tidak-hadir { background: var(--merah-muda);  color: #b91c1c; }
        .badge-kelas      { background: var(--biru-muda); color: var(--biru); }

        /* ===== FOTO ===== */
        .foto-absensi {
            width: 50px; height: 50px;
            border-radius: 8px;
            object-fit: cover;
            border: 2px solid var(--border);
            cursor: pointer;
            transition: transform .2s, box-shadow .2s;
        }
        .foto-absensi:hover { transform: scale(1.05); box-shadow: var(--shadow); }
        .no-foto {
            width: 50px; height: 50px;
            border-radius: 8px;
            background: var(--abu-muda);
            display: flex; align-items: center; justify-content: center;
            color: var(--abu);
            font-size: 18px;
            border: 2px dashed var(--border);
        }

        /* ===== KOSONG ===== */
        .kosong {
            padding: 60px 20px;
            text-align: center;
            color: var(--teks-sub);
        }
        .kosong i { font-size: 48px; opacity: .3; display: block; margin-bottom: 16px; }
        .kosong p { font-size: 15px; font-weight: 500; }
        .kosong small { font-size: 13px; display: block; margin-top: 6px; }

        /* ===== AKSI ===== */
        .aksi { display: flex; gap: 6px; }

        /* ===== MODAL FOTO ===== */
        .modal-overlay {
            display: none;
            position: fixed; inset: 0;
            background: rgba(0,0,0,.8);
            z-index: 999;
            align-items: center; justify-content: center;
            backdrop-filter: blur(4px);
        }
        .modal-overlay.aktif { display: flex; animation: fadeIn .2s ease; }
        @keyframes fadeIn { from {opacity:0} to {opacity:1} }
        .modal-gambar {
            max-width: 90vw; max-height: 90vh;
            border-radius: var(--radius);
            box-shadow: 0 25px 50px rgba(0,0,0,.5);
        }
        .modal-tutup {
            position: absolute; top: 20px; right: 20px;
            background: white; border: none; border-radius: 50%;
            width: 40px; height: 40px;
            font-size: 18px; cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            box-shadow: var(--shadow);
        }

        /* ===== FOOTER ===== */
        .footer {
            text-align: center;
            padding: 24px;
            color: var(--teks-sub);
            font-size: 13px;
            border-top: 1px solid var(--border);
            margin-top: 32px;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 640px) {
            .main { padding: 16px; }
            .logo-teks span { display: none; }
            .btn-tambah span { display: none; }
            thead th:nth-child(6), td:nth-child(6) { display: none; }
        }
    </style>
</head>
<body>

<!-- HEADER -->
<header class="header">
    <div class="header-inner">
        <a href="index.php" class="logo">
            <div class="logo-icon"><i class="fas fa-clipboard-check"></i></div>
            <div class="logo-teks">
                <h1>AbsensiKu</h1>
                <span>Sistem Manajemen Kehadiran</span>
            </div>
        </a>
        <a href="tambah.php" class="btn-tambah">
            <i class="fas fa-plus"></i>
            <span>Tambah Absensi</span>
        </a>
    </div>
</header>

<!-- KONTEN UTAMA -->
<main class="main">

    <!-- NOTIFIKASI -->
    <?php if (!empty($pesan)): ?>
    <div class="notif <?= $tipe === 'sukses' ? 'notif-sukses' : 'notif-error' ?>">
        <span class="notif-icon">
            <?= $tipe === 'sukses' ? '✅' : '❌' ?>
        </span>
        <?= $pesan ?>
    </div>
    <?php endif; ?>

    <!-- STATISTIK -->
    <div class="stat-grid">
        <div class="stat-card">
            <div class="stat-icon biru"><i class="fas fa-list-check"></i></div>
            <div>
                <div class="stat-angka"><?= $total ?></div>
                <div class="stat-label">Total Absensi</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon hijau"><i class="fas fa-user-check"></i></div>
            <div>
                <div class="stat-angka"><?= $hadir ?></div>
                <div class="stat-label">Hadir</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon merah"><i class="fas fa-user-times"></i></div>
            <div>
                <div class="stat-angka"><?= $tidak_hadir ?></div>
                <div class="stat-label">Tidak Hadir</div>
            </div>
        </div>
    </div>

    <!-- TABEL ABSENSI -->
    <div class="kartu">
        <div class="kartu-header">
            <div class="kartu-judul">
                <i class="fas fa-table"></i>
                Data Absensi Siswa
            </div>
            <!-- FORM FILTER -->
            <form method="GET" class="filter-form">
                <div class="filter-grup">
                    <label>Kelas</label>
                    <select name="kelas" class="filter-input">
                        <option value="">Semua Kelas</option>
                        <?php foreach ($daftar_kelas as $k): ?>
                        <option value="<?= bersihkan($k['kelas']) ?>"
                            <?= $filter_kelas === $k['kelas'] ? 'selected' : '' ?>>
                            <?= bersihkan($k['kelas']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="filter-grup">
                    <label>Tanggal</label>
                    <input type="date" name="tanggal" class="filter-input"
                           value="<?= $filter_tanggal ?>">
                </div>
                <div class="filter-grup">
                    <label>Status</label>
                    <select name="status" class="filter-input">
                        <option value="">Semua Status</option>
                        <option value="Hadir"       <?= $filter_status === 'Hadir'       ? 'selected' : '' ?>>Hadir</option>
                        <option value="Tidak Hadir" <?= $filter_status === 'Tidak Hadir' ? 'selected' : '' ?>>Tidak Hadir</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primer">
                    <i class="fas fa-filter"></i> Filter
                </button>
                <a href="index.php" class="btn btn-sekunder">
                    <i class="fas fa-rotate-left"></i> Reset
                </a>
            </form>
        </div>

        <div class="tabel-wrapper">
            <?php if (count($data_absensi) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th class="td-no">No</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Foto</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($data_absensi as $i => $baris): ?>
                    <tr>
                        <td class="td-no"><?= $i + 1 ?></td>
                        <td>
                            <div style="font-weight:600;"><?= bersihkan($baris['nama']) ?></div>
                        </td>
                        <td>
                            <span class="badge badge-kelas"><?= bersihkan($baris['kelas']) ?></span>
                        </td>
                        <td style="white-space:nowrap; color:var(--teks-sub); font-size:13px;">
                            <i class="far fa-calendar" style="margin-right:4px;"></i>
                            <?= formatTanggal($baris['tanggal']) ?>
                        </td>
                        <td>
                            <?php if ($baris['status_hadir'] === 'Hadir'): ?>
                            <span class="badge badge-hadir">
                                <i class="fas fa-circle" style="font-size:7px;"></i> Hadir
                            </span>
                            <?php else: ?>
                            <span class="badge badge-tidak-hadir">
                                <i class="fas fa-circle" style="font-size:7px;"></i> Tidak Hadir
                            </span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if (!empty($baris['foto']) && file_exists('uploads/' . $baris['foto'])): ?>
                            <img src="uploads/<?= bersihkan($baris['foto']) ?>"
                                 alt="Foto absensi"
                                 class="foto-absensi"
                                 onclick="lihatFoto(this.src)">
                            <?php else: ?>
                            <div class="no-foto" title="Tidak ada foto">
                                <i class="far fa-image"></i>
                            </div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="aksi">
                                <a href="edit.php?id=<?= (int)$baris['id'] ?>" class="btn btn-edit">
                                    <i class="fas fa-pen"></i> Edit
                                </a>
                                <a href="hapus.php?id=<?= (int)$baris['id'] ?>"
                                   class="btn btn-hapus"
                                   onclick="return konfirmasiHapus()">
                                    <i class="fas fa-trash"></i> Hapus
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php else: ?>
            <div class="kosong">
                <i class="fas fa-inbox"></i>
                <p>Belum ada data absensi</p>
                <small>Klik tombol "+ Tambah Absensi" untuk memulai</small>
            </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<!-- FOOTER -->
<footer class="footer">
    <p>© <?= date('Y') ?> AbsensiKu &mdash; Sistem Absensi Siswa Sederhana</p>
</footer>

<!-- MODAL FOTO -->
<div class="modal-overlay" id="modalFoto" onclick="tutupModal()">
    <button class="modal-tutup" onclick="tutupModal()">
        <i class="fas fa-times"></i>
    </button>
    <img src="" id="modalGambar" class="modal-gambar" alt="Foto Absensi">
</div>

<script>
function lihatFoto(src) {
    document.getElementById('modalGambar').src = src;
    document.getElementById('modalFoto').classList.add('aktif');
}
function tutupModal() {
    document.getElementById('modalFoto').classList.remove('aktif');
}
function konfirmasiHapus() {
    return confirm('⚠️ Hapus data absensi ini?\n\nData yang dihapus tidak dapat dikembalikan.');
}
// Tutup modal dengan tombol Escape
document.addEventListener('keydown', e => { if (e.key === 'Escape') tutupModal(); });
// Auto-sembunyikan notifikasi setelah 5 detik
setTimeout(() => {
    const notif = document.querySelector('.notif');
    if (notif) { notif.style.opacity = '0'; notif.style.transition = 'opacity .5s'; setTimeout(() => notif.remove(), 500); }
}, 5000);
</script>
</body>
</html>
