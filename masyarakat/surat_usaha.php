<?php
require_once '../includes/masyarakat_auth.php';

$jenis_id = isset($_GET['jenis']) && (int)$_GET['jenis'] > 0 ? (int)$_GET['jenis'] : 3;

// Get user data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

$stmt = $pdo->prepare("SELECT * FROM penduduk WHERE nik = ? LIMIT 1");
$stmt->execute([$user['nik']]);
$penduduk = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nik = trim($_POST['nik']);
    $nama_lengkap = trim($_POST['nama_lengkap']);
    $tempat_lahir = trim($_POST['tempat_lahir']);
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $agama = $_POST['agama'];
    $pekerjaan = trim($_POST['pekerjaan']);
    $alamat = trim($_POST['alamat']);
    $no_telepon = trim($_POST['no_telepon']);
    
    $nama_usaha = trim($_POST['nama_usaha']);
    $jenis_usaha = trim($_POST['jenis_usaha']);
    $alamat_usaha = trim($_POST['alamat_usaha']);
    $lama_usaha = (int)$_POST['lama_usaha'];
    $keperluan = trim($_POST['keperluan']);
    
    $year = date('Y');
    $stmt = $pdo->query("SELECT COUNT(*) FROM permohonan WHERE YEAR(tanggal_pengajuan) = $year");
    $count = $stmt->fetchColumn() + 1;
    $no_permohonan = "PRM-$year-" . str_pad($count, 4, '0', STR_PAD_LEFT);
    
    try {
        $pdo->beginTransaction();
        
        $stmt = $pdo->prepare("INSERT INTO permohonan (no_permohonan, user_id, jenis_surat_id, status, tanggal_pengajuan) 
                              VALUES (?, ?, ?, 'Menunggu Verifikasi', ?)");
        $stmt->execute([$no_permohonan, $_SESSION['user_id'], $jenis_id, date('Y-m-d')]);
        $permohonan_id = $pdo->lastInsertId();
        
        $data_tambahan = json_encode([
            'nama_usaha' => $nama_usaha,
            'jenis_usaha' => $jenis_usaha,
            'alamat_usaha' => $alamat_usaha,
            'lama_usaha' => $lama_usaha,
            'keperluan' => $keperluan
        ]);
        
        $stmt = $pdo->prepare("INSERT INTO detail_permohonan (permohonan_id, nik, nama_lengkap, tempat_lahir, 
                              tanggal_lahir, jenis_kelamin, agama, pekerjaan, alamat, no_telepon, data_tambahan) 
                              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$permohonan_id, $nik, $nama_lengkap, $tempat_lahir, $tanggal_lahir, 
                       $jenis_kelamin, $agama, $pekerjaan, $alamat, $no_telepon, $data_tambahan]);
        
        if (isset($_FILES['dokumen']) && $_FILES['dokumen']['error'] == 0) {
            $allowed = ['pdf', 'jpg', 'jpeg', 'png'];
            $ext = strtolower(pathinfo($_FILES['dokumen']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, $allowed)) {
                $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $_FILES['dokumen']['name']);
                move_uploaded_file($_FILES['dokumen']['tmp_name'], "../uploads/dokumen/" . $filename);
                
                $stmt = $pdo->prepare("INSERT INTO dokumen_pendukung (permohonan_id, nama_file, file_path, tipe_file, ukuran_file) 
                                      VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$permohonan_id, $_FILES['dokumen']['name'], $filename, $_FILES['dokumen']['type'], $_FILES['dokumen']['size']]);
            }
        }
        
        $pdo->commit();
        header('Location: riwayat.php?success=' . urlencode("Permohonan Surat Keterangan Usaha ($no_permohonan) berhasil diajukan!"));
        exit();
    } catch(Exception $e) {
        $pdo->rollBack();
        $error = "Gagal mengajukan permohonan: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Keterangan Usaha - Panel Warga</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="bg-light">

<div class="container-fluid p-0">
    <div class="row g-0">
        <div class="col-lg-2 col-md-3">
            <?php include '../includes/masyarakat_sidebar.php'; ?>
        </div>
        
        <div class="col-lg-10 col-md-9 p-4 p-lg-5" style="min-height: 100vh;">
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <a href="ajukan_surat.php" class="btn btn-sm btn-outline-secondary rounded-pill px-3 mb-2">
                        <i class="bi bi-arrow-left"></i> Kembali ke Pilihan Surat
                    </a>
                    <h3 class="fw-bold font-heading text-dark mb-0">Formulir Surat Keterangan Usaha (SKU)</h3>
                </div>
            </div>
            
            <?php if(isset($error)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= htmlspecialchars($error) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>
            
            <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
                <form method="POST" enctype="multipart/form-data">
                    
                    <h5 class="fw-bold font-heading text-primary border-bottom pb-2 mb-4">
                        <i class="bi bi-person-lines-fill me-2"></i> Data Identitas Pemilik Usaha
                    </h5>
                    
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Nomor Induk Kependudukan (NIK) *</label>
                            <input type="text" name="nik" class="form-control" value="<?= htmlspecialchars($user['nik']) ?>" required readonly style="background-color: #f1f5f9;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nama Lengkap Pemilik (Sesuai KTP) *</label>
                            <input type="text" name="nama_lengkap" class="form-control" value="<?= htmlspecialchars($user['nama_lengkap']) ?>" required>
                        </div>
                    </div>
                    
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Tempat Lahir *</label>
                            <input type="text" name="tempat_lahir" class="form-control" value="<?= htmlspecialchars($penduduk['tempat_lahir'] ?? 'Krui') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tanggal Lahir *</label>
                            <input type="date" name="tanggal_lahir" class="form-control" value="<?= htmlspecialchars($penduduk['tanggal_lahir'] ?? '1992-04-15') ?>" required>
                        </div>
                    </div>
                    
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Jenis Kelamin *</label>
                            <select name="jenis_kelamin" class="form-select" required>
                                <option value="L" <?= ($penduduk['jenis_kelamin'] ?? 'L') == 'L' ? 'selected' : '' ?>>Laki-laki</option>
                                <option value="P" <?= ($penduduk['jenis_kelamin'] ?? '') == 'P' ? 'selected' : '' ?>>Perempuan</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Agama *</label>
                            <select name="agama" class="form-select" required>
                                <option value="Islam" <?= ($penduduk['agama'] ?? 'Islam') == 'Islam' ? 'selected' : '' ?>>Islam</option>
                                <option value="Kristen" <?= ($penduduk['agama'] ?? '') == 'Kristen' ? 'selected' : '' ?>>Kristen</option>
                                <option value="Katolik" <?= ($penduduk['agama'] ?? '') == 'Katolik' ? 'selected' : '' ?>>Katolik</option>
                                <option value="Hindu" <?= ($penduduk['agama'] ?? '') == 'Hindu' ? 'selected' : '' ?>>Hindu</option>
                                <option value="Buddha" <?= ($penduduk['agama'] ?? '') == 'Buddha' ? 'selected' : '' ?>>Buddha</option>
                                <option value="Konghucu" <?= ($penduduk['agama'] ?? '') == 'Konghucu' ? 'selected' : '' ?>>Konghucu</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Pekerjaan *</label>
                            <input type="text" name="pekerjaan" class="form-control" value="<?= htmlspecialchars($penduduk['pekerjaan'] ?? 'Wiraswasta') ?>" required>
                        </div>
                    </div>
                    
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Nomor WhatsApp / Telepon *</label>
                            <input type="tel" name="no_telepon" class="form-control" value="<?= htmlspecialchars($user['no_telepon']) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Alamat Domisili Pemilik *</label>
                            <input type="text" name="alamat" class="form-control" value="<?= htmlspecialchars($user['alamat']) ?>" required>
                        </div>
                    </div>
                    
                    <h5 class="fw-bold font-heading text-primary border-bottom pb-2 mb-4 mt-4">
                        <i class="bi bi-shop-window me-2"></i> Rincian Usaha Warga
                    </h5>
                    
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Nama Usaha / Toko / Brand *</label>
                            <input type="text" name="nama_usaha" class="form-control" placeholder="Contoh: Kopi Pesisir Mandiri" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Jenis / Bidang Usaha *</label>
                            <input type="text" name="jenis_usaha" class="form-control" placeholder="Contoh: Pengolahan Kopi Bubuk & Kuliner" required>
                        </div>
                    </div>
                    
                    <div class="row g-3 mb-3">
                        <div class="col-md-8">
                            <label class="form-label">Alamat Lengkap Tempat Usaha *</label>
                            <input type="text" name="alamat_usaha" class="form-control" placeholder="Contoh: Jl. Lintas Barat No. 20, Pekon Kampung Jawa" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Lama Usaha Berjalan (Tahun) *</label>
                            <input type="number" name="lama_usaha" class="form-control" min="1" max="50" value="2" required>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label">Keperluan Pengajuan Surat Usaha *</label>
                        <textarea name="keperluan" class="form-control" rows="2" placeholder="Contoh: Pengajuan Kredit Usaha Rakyat (KUR) Bank BRI / Pembukaan Rekening Usaha" required></textarea>
                    </div>
                    
                    <div class="mb-4 p-3 bg-light rounded-3 border">
                        <label class="form-label fw-bold"><i class="bi bi-paperclip text-success me-1"></i> Unggah Dokumen Pendukung (Foto Tempat Usaha / Scan KTP)</label>
                        <input type="file" name="dokumen" class="form-control bg-white" accept=".pdf,.jpg,.jpeg,.png">
                        <small class="text-muted d-block mt-1">Format yang didukung: PDF, JPG, JPEG, PNG (Maksimal 5MB)</small>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary-custom px-5 py-2 fw-bold rounded-pill">
                            <i class="bi bi-send-fill me-1"></i> Kirim Permohonan
                        </button>
                        <a href="ajukan_surat.php" class="btn btn-outline-secondary px-4 rounded-pill">Batal</a>
                    </div>
                </form>
            </div>
            
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/script.js"></script>
</body>
</html>