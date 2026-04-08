<?php
// ============================================
// tambah.php - Tambah Data Absensi (Create)
// ============================================
require_once 'koneksi.php';

$errors  = [];
$sukses  = false;

// Proses form saat disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 1. Ambil & validasi input teks
    $siswa_id    = isset($_POST['siswa_id'])    ? (int) $_POST['siswa_id']              : 0;
    $tanggal     = isset($_POST['tanggal'])     ? trim($_POST['tanggal'])               : '';
    $status_hadir = isset($_POST['status_hadir']) ? trim($_POST['status_hadir'])        : '';

    if ($siswa_id <= 0) {
        $errors[] = 'Pilih nama siswa terlebih dahulu.';
    }
    if (empty($tanggal)) {
        $errors[] = 'Tanggal tidak boleh kosong.';
    }
    if (!in_array($status_hadir, ['Hadir', 'Tidak Hadir'])) {
        $errors[] = 'Status kehadiran tidak valid.';
    }

    // Cek apakah absensi untuk siswa & tanggal ini sudah ada
    if (empty($errors)) {
        $cek = $koneksi->prepare("SELECT id FROM absensi WHERE siswa_id = ? AND tanggal = ?");
        $cek->bind_param('is', $siswa_id, $tanggal);
        $cek->execute();
        if ($cek->get_result()->num_rows > 0) {
            $errors[] = 'Absensi untuk siswa ini pada tanggal tersebut sudah ada.';
        }
    }

    // 2. Proses upload foto (opsional)
    $nama_file_db = null;

    if (!empty($errors) === false && isset($_FILES['foto']) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE) {
        $file       = $_FILES['foto'];
        $ekstensi_ok = ['jpg', 'jpeg', 'png'];
        $maks_ukuran = 2 * 1024 * 1024; // 2MB

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'Terjadi kesalahan saat mengunggah foto.';
        } else {
            // Cek tipe MIME sungguhan (bukan hanya ekstensi)
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime  = finfo_file($finfo, $file['tmp_name']);
            finfo_close($finfo);

            $mime_ok  = ['image/jpeg', 'image/png'];
            $ekstensi = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

            if (!in_array($mime, $mime_ok) || !in_array($ekstensi, $ekstensi_ok)) {
                $errors[] = 'Format foto tidak valid. Hanya JPG, JPEG, dan PNG yang diperbolehkan.';
            } elseif ($file['size'] > $maks_ukuran) {
                $errors[] = 'Ukuran foto terlalu besar. Maksimal 2MB.';
            } else {
                // Buat nama file unik agar tidak tertimpa
                $nama_file_db = 'abs_' . time() . '_' . uniqid() . '.' . $ekstensi;
                $tujuan       = 'uploads/' . $nama_file_db;

                // Pastikan folder uploads ada
                if (!is_dir('uploads')) {
                    mkdir('uploads', 0755, true);
                }

                if (!move_uploaded_file($file['tmp_name'], $tujuan)) {
                    $errors[] = 'Gagal menyimpan foto. Periksa izin folder uploads/.';
                    $nama_file_db = null;
                }
            }
        }
    }

    // 3. Simpan ke database jika tidak ada error
    if (empty($errors)) {
        $stmt = $koneksi->prepare("
            INSERT INTO absensi (siswa_id, tanggal, status_hadir, foto)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->bind_param('isss', $siswa_id, $tanggal, $status_hadir, $nama_file_db);

        if ($stmt->execute()) {
            header('Location: index.php?pesan=' . urlencode('Absensi berhasil ditambahkan!') . '&tipe=sukses');
            exit;
        } else {
            $errors[] = 'Gagal menyimpan ke database. Coba lagi.';
        }
    }
}

// Ambil daftar siswa untuk dropdown
$siswa_result = $koneksi->query("SELECT id, nama, kelas FROM siswa ORDER BY kelas ASC, nama ASC");
$daftar_siswa = $siswa_result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Absensi - AbsensiKu</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --biru: #2563eb; --biru-tua: #1d4ed8; --biru-muda: #eff6ff;
            --merah: #dc2626; --merah-muda: #fef2f2;
            --hijau: #16a34a; --hijau-muda: #f0fdf4;
            --abu: #6b7280; --abu-muda: #f9fafb;
            --border: #e5e7eb; --teks: #111827; --teks-sub: #6b7280;
            --putih: #ffffff; --shadow: 0 4px 6px -1px rgba(0,0,0,.1);
            --radius: 12px; --radius-sm: 8px;
        }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f1f5f9; color: var(--teks); min-height: 100vh; }
        .header {
            background: linear-gradient(135deg, #1e40af 0%, #2563eb 100%);
            color: white; padding: 0 24px;
            box-shadow: 0 4px 20px rgba(37,99,235,.35);
        }
        .header-inner {
            max-width: 800px; margin: 0 auto;
            display: flex; align-items: center; gap: 16px; height: 68px;
        }
        .back-btn {
            display: flex; align-items: center; justify-content: center;
            width: 38px; height: 38px; border-radius: 10px;
            background: rgba(255,255,255,.2); color: white; text-decoration: none;
            font-size: 16px; transition: background .2s; flex-shrink: 0;
        }
        .back-btn:hover { background: rgba(255,255,255,.35); }
        .header-judul h1 { font-size: 18px; font-weight: 700; }
        .header-judul p  { font-size: 13px; opacity: .75; font-weight: 400; }
        .main { max-width: 800px; margin: 0 auto; padding: 28px 24px; }
        .kartu { background: var(--putih); border-radius: var(--radius); box-shadow: 0 1px 3px rgba(0,0,0,.08); border: 1px solid var(--border); overflow: hidden; }
        .kartu-body { padding: 28px; }
        .error-box {
            background: var(--merah-muda); border: 1px solid #fecaca;
            border-radius: var(--radius-sm); padding: 14px 18px;
            margin-bottom: 24px; color: #b91c1c;
        }
        .error-box ul { margin: 8px 0 0 16px; }
        .error-box li { font-size: 13px; margin-top: 4px; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        @media (max-width: 580px) { .form-grid { grid-template-columns: 1fr; } }
        .form-grup { display: flex; flex-direction: column; gap: 6px; }
        .form-grup.full { grid-column: 1 / -1; }
        label { font-size: 13px; font-weight: 600; color: var(--teks); }
        label .wajib { color: var(--merah); margin-left: 3px; }
        label .opsional { color: var(--abu); font-weight: 400; margin-left: 4px; }
        .form-input, .form-select {
            padding: 11px 14px;
            border: 1.5px solid var(--border);
            border-radius: var(--radius-sm);
            font-size: 14px; font-family: inherit;
            color: var(--teks); background: var(--abu-muda);
            transition: all .2s; width: 100%;
        }
        .form-input:focus, .form-select:focus {
            outline: none; border-color: var(--biru);
            background: white; box-shadow: 0 0 0 3px rgba(37,99,235,.1);
        }
        .form-hint { font-size: 12px; color: var(--teks-sub); }

        /* Upload Foto */
        .upload-area {
            border: 2px dashed var(--border);
            border-radius: var(--radius-sm);
            padding: 30px;
            text-align: center;
            cursor: pointer;
            transition: all .2s;
            background: var(--abu-muda);
            position: relative;
        }
        .upload-area:hover { border-color: var(--biru); background: var(--biru-muda); }
        .upload-area.dragover { border-color: var(--biru); background: var(--biru-muda); }
        .upload-area input[type="file"] {
            position: absolute; inset: 0; opacity: 0; cursor: pointer; width: 100%; height: 100%;
        }
        .upload-icon { font-size: 36px; color: var(--abu); margin-bottom: 10px; }
        .upload-teks { font-size: 14px; font-weight: 600; color: var(--teks-sub); }
        .upload-sub  { font-size: 12px; color: var(--abu); margin-top: 4px; }
        .preview-foto {
            width: 100%; max-height: 200px; object-fit: contain;
            border-radius: var(--radius-sm); display: none; margin-top: 12px;
        }

        /* Status Radio */
        .radio-grup { display: flex; gap: 12px; }
        .radio-item { flex: 1; }
        .radio-item input[type="radio"] { display: none; }
        .radio-label {
            display: flex; align-items: center; justify-content: center; gap: 8px;
            padding: 12px; border: 2px solid var(--border);
            border-radius: var(--radius-sm); cursor: pointer;
            font-size: 14px; font-weight: 600;
            transition: all .2s; background: var(--abu-muda);
        }
        .radio-item input:checked + .radio-label.hadir {
            border-color: #16a34a; background: var(--hijau-muda); color: #15803d;
        }
        .radio-item input:checked + .radio-label.tidak-hadir {
            border-color: var(--merah); background: var(--merah-muda); color: #b91c1c;
        }
        .radio-label:hover { border-color: var(--abu); }

        .form-footer { display: flex; gap: 12px; justify-content: flex-end; margin-top: 28px; padding-top: 20px; border-top: 1px solid var(--border); }
        .btn { display: inline-flex; align-items: center; gap: 8px; padding: 11px 24px; border-radius: var(--radius-sm); font-size: 14px; font-weight: 600; cursor: pointer; text-decoration: none; border: none; font-family: inherit; transition: all .15s; }
        .btn-primer { background: var(--biru); color: white; }
        .btn-primer:hover { background: var(--biru-tua); transform: translateY(-1px); }
        .btn-sekunder { background: var(--abu-muda); color: var(--teks); border: 1.5px solid var(--border); }
        .btn-sekunder:hover { background: var(--border); }

        .info-box {
            background: var(--biru-muda); border: 1px solid #bfdbfe;
            border-radius: var(--radius-sm); padding: 14px 18px;
            margin-bottom: 24px; color: #1e40af;
            font-size: 13px; display: flex; gap: 10px; align-items: flex-start;
        }
        .info-box i { flex-shrink: 0; margin-top: 1px; }
    </style>
</head>
<body>
<header class="header">
    <div class="header-inner">
        <a href="index.php" class="back-btn"><i class="fas fa-arrow-left"></i></a>
        <div class="header-judul">
            <h1>Tambah Absensi</h1>
            <p>Catat kehadiran siswa baru</p>
        </div>
    </div>
</header>

<main class="main">
    <?php if (!empty($errors)): ?>
    <div class="error-box">
        <strong><i class="fas fa-triangle-exclamation"></i> Mohon perbaiki kesalahan berikut:</strong>
        <ul>
            <?php foreach ($errors as $err): ?>
            <li><?= bersihkan($err) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php endif; ?>

    <div class="kartu">
        <div class="kartu-body">
            <div class="info-box">
                <i class="fas fa-circle-info"></i>
                <span>Isi formulir di bawah dengan lengkap. Kolom bertanda <strong>*</strong> wajib diisi. Foto bersifat opsional.</span>
            </div>

            <form method="POST" enctype="multipart/form-data" id="formTambah">
                <div class="form-grid">

                    <!-- Nama Siswa -->
                    <div class="form-grup">
                        <label for="siswa_id">Nama Siswa <span class="wajib">*</span></label>
                        <select name="siswa_id" id="siswa_id" class="form-select" required>
                            <option value="">-- Pilih Siswa --</option>
                            <?php
                            $kelas_sebelumnya = '';
                            foreach ($daftar_siswa as $s):
                                if ($s['kelas'] !== $kelas_sebelumnya) {
                                    if ($kelas_sebelumnya !== '') echo '</optgroup>';
                                    echo '<optgroup label="Kelas ' . bersihkan($s['kelas']) . '">';
                                    $kelas_sebelumnya = $s['kelas'];
                                }
                            ?>
                            <option value="<?= (int)$s['id'] ?>"
                                <?= (isset($_POST['siswa_id']) && $_POST['siswa_id'] == $s['id']) ? 'selected' : '' ?>>
                                <?= bersihkan($s['nama']) ?>
                            </option>
                            <?php
                            endforeach;
                            if ($kelas_sebelumnya !== '') echo '</optgroup>';
                            ?>
                        </select>
                    </div>

                    <!-- Tanggal -->
                    <div class="form-grup">
                        <label for="tanggal">Tanggal <span class="wajib">*</span></label>
                        <input type="date" name="tanggal" id="tanggal" class="form-input"
                               value="<?= isset($_POST['tanggal']) ? bersihkan($_POST['tanggal']) : date('Y-m-d') ?>"
                               max="<?= date('Y-m-d') ?>" required>
                        <span class="form-hint">Otomatis diisi dengan tanggal hari ini</span>
                    </div>

                    <!-- Status Kehadiran -->
                    <div class="form-grup full">
                        <label>Status Kehadiran <span class="wajib">*</span></label>
                        <div class="radio-grup">
                            <div class="radio-item">
                                <input type="radio" name="status_hadir" id="hadir" value="Hadir"
                                    <?= (!isset($_POST['status_hadir']) || $_POST['status_hadir'] === 'Hadir') ? 'checked' : '' ?>>
                                <label for="hadir" class="radio-label hadir">
                                    <i class="fas fa-circle-check"></i> Hadir
                                </label>
                            </div>
                            <div class="radio-item">
                                <input type="radio" name="status_hadir" id="tidak_hadir" value="Tidak Hadir"
                                    <?= (isset($_POST['status_hadir']) && $_POST['status_hadir'] === 'Tidak Hadir') ? 'checked' : '' ?>>
                                <label for="tidak_hadir" class="radio-label tidak-hadir">
                                    <i class="fas fa-circle-xmark"></i> Tidak Hadir
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Upload Foto -->
                    <div class="form-grup full">
                        <label>Foto Bukti <span class="opsional">(opsional)</span></label>
                        <div class="upload-area" id="uploadArea">
                            <input type="file" name="foto" id="foto" accept=".jpg,.jpeg,.png" onchange="previewFoto(this)">
                            <div id="uploadKonten">
                                <div class="upload-icon"><i class="fas fa-cloud-arrow-up"></i></div>
                                <div class="upload-teks">Klik atau seret foto ke sini</div>
                                <div class="upload-sub">JPG, JPEG, PNG — Maks. 2MB</div>
                            </div>
                            <img id="previewGambar" class="preview-foto" alt="Preview foto">
                        </div>
                    </div>

                </div>

                <div class="form-footer">
                    <a href="index.php" class="btn btn-sekunder">
                        <i class="fas fa-times"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-primer">
                        <i class="fas fa-floppy-disk"></i> Simpan Absensi
                    </button>
                </div>
            </form>
        </div>
    </div>
</main>

<script>
function previewFoto(input) {
    const preview = document.getElementById('previewGambar');
    const konten  = document.getElementById('uploadKonten');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            preview.src = e.target.result;
            preview.style.display = 'block';
            konten.style.display  = 'none';
        };
        reader.readAsDataURL(input.files[0]);
    }
}

// Validasi ukuran file sebelum submit
document.getElementById('formTambah').addEventListener('submit', function(e) {
    const foto = document.getElementById('foto');
    if (foto.files.length > 0 && foto.files[0].size > 2 * 1024 * 1024) {
        e.preventDefault();
        alert('❌ Ukuran foto terlalu besar!\nMaksimal ukuran file adalah 2MB.');
    }
});

// Drag & drop
const area = document.getElementById('uploadArea');
area.addEventListener('dragover',  e => { e.preventDefault(); area.classList.add('dragover'); });
area.addEventListener('dragleave', () => area.classList.remove('dragover'));
area.addEventListener('drop', e => {
    e.preventDefault();
    area.classList.remove('dragover');
    const input = document.getElementById('foto');
    input.files = e.dataTransfer.files;
    previewFoto(input);
});
</script>
</body>
</html>
