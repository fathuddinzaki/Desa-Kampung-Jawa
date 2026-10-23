<?php
require_once '../includes/masyarakat_auth.php';

$user_id = $_SESSION['user_id'];

// Get statistics
$stats = [
    'total' => 0,
    'menunggu' => 0,
    'diproses' => 0,
    'disetujui' => 0,
    'ditolak' => 0,
    'selesai' => 0
];

$stmt = $pdo->prepare("SELECT status, COUNT(*) as count FROM permohonan WHERE user_id = ? GROUP BY status");
$stmt->execute([$user_id]);
$results = $stmt->fetchAll();

foreach ($results as $row) {
    $stats['total'] += $row['count'];
    if ($row['status'] == 'Menunggu Verifikasi') $stats['menunggu'] = $row['count'];
    if ($row['status'] == 'Diproses') $stats['diproses'] = $row['count'];
    if ($row['status'] == 'Disetujui') $stats['disetujui'] = $row['count'];
    if ($row['status'] == 'Ditolak') $stats['ditolak'] = $row['count'];
    if ($row['status'] == 'Selesai') $stats['selesai'] = $row['count'];
}

// Get 5 latest requests
$stmt = $pdo->prepare("SELECT p.*, js.nama as jenis_surat_nama, js.kode as jenis_surat_kode 
                       FROM permohonan p 
                       JOIN jenis_surat js ON p.jenis_surat_id = js.id 
                       WHERE p.user_id = ? 
                       ORDER BY p.id DESC LIMIT 5");
$stmt->execute([$user_id]);
$recentRequests = $stmt->fetchAll();

function getBadgeClass($status) {
    $badge = [
        'Menunggu Verifikasi' => 'badge-menunggu',
        'Diproses' => 'badge-diproses',
        'Disetujui' => 'badge-disetujui',
        'Ditolak' => 'badge-ditolak',
        'Selesai' => 'badge-selesai'
    ];
    return $badge[$status] ?? 'bg-secondary';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Warga - Desa Kampung Jawa</title>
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
            
            <!-- Welcome Header Card -->
            <div class="card border-0 shadow-sm p-4 rounded-4 mb-4 text-white" 
                 style="background: linear-gradient(135deg, #092416 0%, #0f3923 50%, #165b37 100%);">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div>
                        <span class="badge bg-warning text-dark px-3 py-1 rounded-pill fw-bold mb-2">Portal Layanan Warga</span>
                        <h3 class="fw-bold font-heading text-white mb-1">
                            Selamat Datang, <?= htmlspecialchars($_SESSION['nama_lengkap']) ?>!
                        </h3>
                        <p class="text-white-50 small mb-0">
                            Ajukan dan pantau status permohonan surat administrasi kependudukan Anda secara online.
                        </p>
                    </div>
                    <a href="ajukan_surat.php" class="btn btn-accent btn-lg px-4 rounded-pill shadow">
                        <i class="bi bi-file-earmark-plus-fill me-1"></i> Ajukan Surat Baru
                    </a>
                </div>
            </div>
            
            <!-- Metric Cards -->
            <div class="row g-3 mb-4">
                <div class="col-xl-3 col-sm-6">
                    <div class="stat-card">
                        <div>
                            <div class="stat-number text-dark"><?= $stats['total'] ?></div>
                            <div class="stat-label">Total Permohonan</div>
                        </div>
                        <div class="stat-card-icon primary"><i class="bi bi-folder2-open"></i></div>
                    </div>
                </div>
                <div class="col-xl-3 col-sm-6">
                    <div class="stat-card">
                        <div>
                            <div class="stat-number text-warning"><?= $stats['menunggu'] ?></div>
                            <div class="stat-label">Menunggu Verifikasi</div>
                        </div>
                        <div class="stat-card-icon accent"><i class="bi bi-clock-history"></i></div>
                    </div>
                </div>
                <div class="col-xl-3 col-sm-6">
                    <div class="stat-card">
                        <div>
                            <div class="stat-number text-info"><?= $stats['diproses'] + $stats['disetujui'] ?></div>
                            <div class="stat-label">Sedang Diproses</div>
                        </div>
                        <div class="stat-card-icon blue"><i class="bi bi-arrow-repeat"></i></div>
                    </div>
                </div>
                <div class="col-xl-3 col-sm-6">
                    <div class="stat-card">
                        <div>
                            <div class="stat-number text-success"><?= $stats['selesai'] ?></div>
                            <div class="stat-label">Surat Selesai / Terbit</div>
                        </div>
                        <div class="stat-card-icon green"><i class="bi bi-check-circle-fill"></i></div>
                    </div>
                </div>
            </div>
            
            <!-- Recent Requests Table -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                <div class="card-header bg-white p-4 border-bottom d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="fw-bold font-heading mb-0 text-dark">Permohonan Surat Terkini</h5>
                        <small class="text-muted">Daftar permohonan surat yang diajukan oleh akun Anda</small>
                    </div>
                    <a href="riwayat.php" class="btn btn-outline-custom btn-sm rounded-pill px-3">
                        Lihat Semua Riwayat <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>No. Permohonan</th>
                                <th>Jenis Surat</th>
                                <th>Tanggal Pengajuan</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($recentRequests as $req): ?>
                            <tr>
                                <td>
                                    <strong class="font-heading" style="color: var(--primary);"><?= htmlspecialchars($req['no_permohonan']) ?></strong>
                                </td>
                                <td>
                                    <span class="fw-semibold"><?= htmlspecialchars($req['jenis_surat_nama']) ?></span>
                                    <small class="text-muted d-block">(<?= htmlspecialchars($req['jenis_surat_kode']) ?>)</small>
                                </td>
                                <td>
                                    <i class="bi bi-calendar3 text-muted me-1"></i> <?= date('d/m/Y', strtotime($req['tanggal_pengajuan'])) ?>
                                </td>
                                <td>
                                    <span class="badge <?= getBadgeClass($req['status']) ?> px-3 py-1">
                                        <?= htmlspecialchars($req['status']) ?>
                                    </span>
                                </td>
                                <td class="text-end">
                                    <a href="detail_permohonan.php?id=<?= $req['id'] ?>" class="btn btn-sm btn-outline-secondary rounded-pill px-3 me-1">
                                        <i class="bi bi-eye"></i> Detail
                                    </a>
                                    <?php if($req['status'] == 'Selesai'): ?>
                                    <a href="../cetak_surat.php?id=<?= $req['id'] ?>" class="btn btn-sm btn-success rounded-pill px-3">
                                        <i class="bi bi-printer"></i> Cetak
                                    </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            
                            <?php if(count($recentRequests) == 0): ?>
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <i class="bi bi-file-earmark-text text-muted fs-1 d-block mb-2"></i>
                                    <h6 class="fw-bold">Belum Ada Pengajuan Surat</h6>
                                    <p class="text-muted small mb-3">Anda belum memiliki riwayat pengajuan surat administrasi.</p>
                                    <a href="ajukan_surat.php" class="btn btn-primary-custom btn-sm rounded-pill px-4">
                                        <i class="bi bi-plus-circle"></i> Ajukan Surat Sekarang
                                    </a>
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/script.js"></script>
</body>
</html>