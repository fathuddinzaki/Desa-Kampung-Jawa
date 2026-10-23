<?php
require_once '../includes/masyarakat_auth.php';

$jenis_surat = $pdo->query("SELECT * FROM jenis_surat ORDER BY id ASC")->fetchAll();

$fileMap = [
    'SKD' => 'surat_domisili.php',
    'SPK' => 'surat_ktp_kk.php',
    'SKU' => 'surat_usaha.php',
    'SKTM' => 'surat_tidak_mampu.php'
];

$iconMap = [
    'SKD' => 'bi-house-check-fill',
    'SPK' => 'bi-person-vcard-fill',
    'SKU' => 'bi-shop-window',
    'SKTM' => 'bi-heart-pulse-fill'
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajukan Surat - Panel Warga</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="bg-light">

<div class="container-fluid p-0">
    <div class="row g-0">
        
        <!-- Sidebar Column -->
        <div class="col-lg-2 col-md-3">
            <?php include '../includes/masyarakat_sidebar.php'; ?>
        </div>
        
        <!-- Main Content Column -->
        <div class="col-lg-10 col-md-9 p-4 p-lg-5" style="min-height: 100vh;">
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="fw-bold font-heading text-dark mb-1">Ajukan Permohonan Surat</h3>
                    <p class="text-muted small mb-0">Pilih jenis surat yang ingin Anda buat sesuai kebutuhan Anda</p>
                </div>
            </div>
            
            <div class="row g-4">
                <?php foreach($jenis_surat as $js): 
                    $targetFile = $fileMap[$js['kode']] ?? 'surat_domisili.php';
                    $icon = $iconMap[$js['kode']] ?? 'bi-file-text-fill';
                ?>
                <div class="col-xl-6">
                    <div class="card border-0 shadow-sm rounded-4 p-4 h-100 card-hover-lift" style="border-left: 6px solid var(--primary) !important;">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="stat-card-icon primary">
                                <i class="bi <?= $icon ?>"></i>
                            </div>
                            <div>
                                <span class="badge bg-success bg-opacity-10 text-success fw-bold px-3 py-1 rounded-pill small">Kode: <?= htmlspecialchars($js['kode']) ?></span>
                                <h5 class="fw-bold font-heading text-dark mb-0"><?= htmlspecialchars($js['nama']) ?></h5>
                            </div>
                        </div>
                        
                        <p class="text-muted small mb-4" style="line-height: 1.6;">
                            <?= htmlspecialchars($js['deskripsi']) ?>
                        </p>
                        
                        <div class="pt-3 border-top mt-auto d-flex justify-content-between align-items-center">
                            <small class="text-muted"><i class="bi bi-shield-check text-success"></i> Verifikasi Online</small>
                            <a href="<?= $targetFile ?>?jenis=<?= $js['id'] ?>" class="btn btn-primary-custom btn-sm px-4 rounded-pill">
                                <i class="bi bi-pencil-square me-1"></i> Mulai Isi Formulir
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Information Box -->
            <div class="card border-0 shadow-sm rounded-4 p-4 mt-5 bg-white">
                <div class="d-flex align-items-start gap-3">
                    <div class="stat-card-icon accent" style="width: 48px; height: 48px; font-size: 1.4rem;">
                        <i class="bi bi-info-circle-fill"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold font-heading mb-1 text-dark">Petunjuk & Ketentuan Pengajuan</h6>
                        <ul class="text-muted small mb-0 ps-3" style="line-height: 1.6;">
                            <li>Pastikan NIK dan data diri pada formulir sesuai dengan data Kartu Tanda Penduduk (KTP) Anda.</li>
                            <li>Unggah dokumen pendukung (KTP/KK) dalam format PDF, JPG, atau PNG yang terbaca jelas.</li>
                            <li>Surat yang telah disetujui dapat langsung diunduh secara mandiri dari menu <strong>Riwayat Permohonan</strong>.</li>
                        </ul>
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