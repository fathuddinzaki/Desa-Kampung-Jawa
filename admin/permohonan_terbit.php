<?php
require_once '../includes/admin_auth.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $pdo->prepare("SELECT p.*, u.nama_lengkap, u.nik, u.no_kk, u.no_telepon, u.alamat, 
                              js.nama as jenis_surat_nama, js.kode as jenis_surat_kode 
                       FROM permohonan p 
                       JOIN users u ON p.user_id = u.id 
                       JOIN jenis_surat js ON p.jenis_surat_id = js.id 
                       WHERE p.id = ?");
$stmt->execute([$id]);
$permohonan = $stmt->fetch();

if (!$permohonan) {
    header('Location: permohonan.php');
    exit();
}

// Generate default nomor surat
$year = date('Y');
$stmt = $pdo->query("SELECT COUNT(*) FROM surat_terbit WHERE YEAR(tanggal_terbit) = $year");
$count = $stmt->fetchColumn() + 1;
$defaultNoSurat = sprintf("470/%03d/%s/PKJ/%d", $count, $permohonan['jenis_surat_kode'], $year);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $no_surat = trim($_POST['no_surat']);
    $tanggal_terbit = $_POST['tanggal_terbit'];
    $penandatangan = trim($_POST['penandatangan']);
    $jabatan = trim($_POST['jabatan']);
    
    $filename = 'surat/Surat_' . $permohonan['jenis_surat_kode'] . '_' . $permohonan['no_permohonan'] . '.html';
    
    // Check if record already exists in surat_terbit
    $stmt = $pdo->prepare("SELECT id FROM surat_terbit WHERE permohonan_id = ?");
    $stmt->execute([$id]);
    $existing = $stmt->fetch();
    
    if ($existing) {
        $stmt = $pdo->prepare("UPDATE surat_terbit SET no_surat = ?, tanggal_terbit = ?, penandatangan = ?, jabatan = ?, file_path = ? WHERE permohonan_id = ?");
        $stmt->execute([$no_surat, $tanggal_terbit, $penandatangan, $jabatan, $filename, $id]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO surat_terbit (permohonan_id, no_surat, tanggal_terbit, penandatangan, jabatan, file_path) 
                              VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$id, $no_surat, $tanggal_terbit, $penandatangan, $jabatan, $filename]);
    }
    
    // Update status permohonan to Selesai
    $stmt = $pdo->prepare("UPDATE permohonan SET status = 'Selesai', alasan_penolakan = NULL WHERE id = ?");
    $stmt->execute([$id]);
    
    header('Location: ../cetak_surat.php?id=' . $id);
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penerbitan Surat Resmi - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="bg-light">

<div class="container-fluid p-0">
    <div class="row g-0">
        
        <!-- Sidebar Column -->
        <div class="col-lg-2 col-md-3">
            <?php include '../includes/admin_sidebar.php'; ?>
        </div>
        
        <!-- Main Content Column -->
        <div class="col-lg-10 col-md-9 p-4 p-lg-5" style="min-height: 100vh;">
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <a href="permohonan_detail.php?id=<?= $id ?>" class="btn btn-sm btn-outline-secondary rounded-pill px-3 mb-2">
                        <i class="bi bi-arrow-left"></i> Batal & Kembali ke Detail
                    </a>
                    <h3 class="fw-bold font-heading text-dark mb-0">Penerbitan Surat Resmi Pekon</h3>
                </div>
            </div>
            
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
                        
                        <div class="p-3 bg-light rounded-3 mb-4 border">
                            <div class="row g-2 small">
                                <div class="col-sm-6">
                                    <span class="text-muted d-block">No. Permohonan:</span>
                                    <strong class="text-primary"><?= htmlspecialchars($permohonan['no_permohonan']) ?></strong>
                                </div>
                                <div class="col-sm-6">
                                    <span class="text-muted d-block">Pemohon:</span>
                                    <strong><?= htmlspecialchars($permohonan['nama_lengkap']) ?> (NIK: <?= htmlspecialchars($permohonan['nik']) ?>)</strong>
                                </div>
                                <div class="col-sm-6">
                                    <span class="text-muted d-block">Jenis Dokumen:</span>
                                    <span class="badge bg-success bg-opacity-10 text-success fw-bold px-2 py-1"><?= htmlspecialchars($permohonan['jenis_surat_nama']) ?></span>
                                </div>
                                <div class="col-sm-6">
                                    <span class="text-muted d-block">Status Permohonan:</span>
                                    <span class="badge badge-disetujui px-2 py-1">Disetujui</span>
                                </div>
                            </div>
                        </div>
                        
                        <form method="POST">
                            <h5 class="fw-bold font-heading text-primary border-bottom pb-2 mb-4">
                                <i class="bi bi-pencil-square me-2"></i> Nomor & Pengesahan Surat
                            </h5>
                            
                            <div class="mb-3">
                                <label class="form-label text-dark fw-semibold">Nomor Surat Resmi Dinas *</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="bi bi-hash"></i></span>
                                    <input type="text" name="no_surat" class="form-control fw-bold text-dark" value="<?= htmlspecialchars($defaultNoSurat) ?>" required>
                                </div>
                                <small class="text-muted">Format standar pekon: <code>470/[Nomor]/[Kode]/PKJ/[Tahun]</code></small>
                            </div>
                            
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label text-dark fw-semibold">Tanggal Terbit *</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="bi bi-calendar-check"></i></span>
                                        <input type="date" name="tanggal_terbit" class="form-control" value="<?= date('Y-m-d') ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label text-dark fw-semibold">Jabatan Penandatangan *</label>
                                    <input type="text" name="jabatan" class="form-control" value="Kepala Pekon Kampung Jawa" required>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label text-dark fw-semibold">Nama Pejabat Penandatangan *</label>
                                <input type="text" name="penandatangan" class="form-control" value="Rudi Yanto" required>
                            </div>
                            
                            <div class="p-3 bg-success bg-opacity-10 border border-success border-opacity-25 rounded-3 mb-4">
                                <div class="d-flex align-items-center gap-2 text-success fw-bold small mb-1">
                                    <i class="bi bi-qr-code-scan"></i> QR Code Digital Otomatis Aktif
                                </div>
                                <small class="text-dark">Sistem akan menyematkan kode validasi digital, stempel resmi dinas, dan QR code yang dapat dipindai untuk verifikasi keaslian dokumen.</small>
                            </div>
                            
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary-custom px-5 py-2 fw-bold rounded-pill shadow-sm">
                                    <i class="bi bi-award-fill me-1"></i> Terbitkan & Buka Surat
                                </button>
                                <a href="permohonan_detail.php?id=<?= $id ?>" class="btn btn-outline-secondary px-4 rounded-pill">Batal</a>
                            </div>
                        </form>
                        
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/script.js"></script>
</body>
</html>