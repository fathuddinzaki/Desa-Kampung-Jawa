<?php
require_once '../includes/admin_auth.php';

// Get statistics
$stats = [
    'penduduk' => 0,
    'masyarakat' => 0,
    'permohonan' => 0,
    'menunggu' => 0,
    'diproses' => 0,
    'disetujui' => 0,
    'selesai' => 0,
    'ditolak' => 0
];

$stats['penduduk'] = 2345;
$stats['masyarakat'] = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'masyarakat'")->fetchColumn();
$stats['permohonan'] = $pdo->query("SELECT COUNT(*) FROM permohonan")->fetchColumn();

$stmt = $pdo->query("SELECT status, COUNT(*) as count FROM permohonan GROUP BY status");
while ($row = $stmt->fetch()) {
    if ($row['status'] == 'Menunggu Verifikasi') $stats['menunggu'] = $row['count'];
    if ($row['status'] == 'Diproses') $stats['diproses'] = $row['count'];
    if ($row['status'] == 'Disetujui') $stats['disetujui'] = $row['count'];
    if ($row['status'] == 'Selesai') $stats['selesai'] = $row['count'];
    if ($row['status'] == 'Ditolak') $stats['ditolak'] = $row['count'];
}

// Get pending applications needing review
$stmt = $pdo->query("SELECT p.*, u.nama_lengkap, u.nik, js.nama as jenis_surat_nama, js.kode as jenis_surat_kode 
                     FROM permohonan p 
                     JOIN users u ON p.user_id = u.id 
                     JOIN jenis_surat js ON p.jenis_surat_id = js.id 
                     WHERE p.status IN ('Menunggu Verifikasi', 'Diproses', 'Disetujui')
                     ORDER BY p.id DESC LIMIT 6");
$pendingRequests = $stmt->fetchAll();

// Get letter type counts for chart
$stmt = $pdo->query("SELECT js.nama, COUNT(p.id) as total 
                     FROM jenis_surat js 
                     LEFT JOIN permohonan p ON p.jenis_surat_id = js.id 
                     GROUP BY js.id");
$chartJenisSurat = $stmt->fetchAll();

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
    <title>Dashboard Admin - Desa Kampung Jawa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
            
            <!-- Dashboard Welcome Banner -->
            <div class="card border-0 shadow-sm p-4 rounded-4 mb-4 text-white" 
                 style="background: linear-gradient(135deg, #092416 0%, #0f3923 50%, #165b37 100%);">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div>
                        <span class="badge bg-warning text-dark px-3 py-1 rounded-pill fw-bold mb-2">Pusat Kendali Administrasi</span>
                        <h3 class="fw-bold font-heading text-white mb-1">
                            Dashboard Administrator Pekon
                        </h3>
                        <p class="text-white-50 small mb-0">
                            Selamat datang, <strong><?= htmlspecialchars($_SESSION['nama_lengkap']) ?></strong>. Pantau permohonan surat masuk dan kelola data pekon secara efisien.
                        </p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="permohonan.php" class="btn btn-accent btn-sm px-3 py-2 rounded-pill shadow">
                            <i class="bi bi-inbox-fill me-1"></i> Permohonan (<?= $stats['menunggu'] ?> Menunggu)
                        </a>
                        <a href="penduduk_create.php" class="btn btn-outline-light btn-sm px-3 py-2 rounded-pill">
                            <i class="bi bi-person-plus-fill me-1"></i> Tambah Penduduk
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- KPI Metric Cards -->
            <div class="row g-3 mb-4">
                <div class="col-xl-3 col-sm-6">
                    <div class="stat-card">
                        <div>
                            <div class="stat-number text-dark"><?= number_format($stats['penduduk'], 0, ',', '.') ?></div>
                            <div class="stat-label">Total Penduduk Terdata</div>
                        </div>
                        <div class="stat-card-icon primary"><i class="bi bi-people-fill"></i></div>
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
                            <div class="stat-label">Sedang Diproses / Disetujui</div>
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
                        <div class="stat-card-icon green"><i class="bi bi-file-earmark-check-fill"></i></div>
                    </div>
                </div>
            </div>
            
            <div class="row g-4 mb-4">
                
                <!-- Left: Actionable Pending Requests Table (Col 8) -->
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100 bg-white">
                        <div class="card-header bg-white p-4 border-bottom d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="fw-bold font-heading mb-0 text-dark">Permohonan Surat Perlu Tindakan</h5>
                                <small class="text-muted">Daftar permohonan yang menunggu verifikasi atau penerbitan surat</small>
                            </div>
                            <a href="permohonan.php" class="btn btn-outline-custom btn-sm rounded-pill px-3">
                                Kelola Semua <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                        
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>No. Permohonan</th>
                                        <th>Pemohon</th>
                                        <th>Jenis Surat</th>
                                        <th>Status</th>
                                        <th class="text-end">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($pendingRequests as $req): ?>
                                    <tr>
                                        <td>
                                            <strong class="font-heading" style="color: var(--primary);"><?= htmlspecialchars($req['no_permohonan']) ?></strong>
                                            <small class="d-block text-muted"><?= date('d/m/Y', strtotime($req['tanggal_pengajuan'])) ?></small>
                                        </td>
                                        <td>
                                            <span class="fw-bold text-dark"><?= htmlspecialchars($req['nama_lengkap']) ?></span>
                                            <small class="text-muted d-block">NIK: <?= htmlspecialchars($req['nik']) ?></small>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-success border px-2 py-1 small"><?= htmlspecialchars($req['jenis_surat_kode']) ?></span>
                                        </td>
                                        <td>
                                            <span class="badge <?= getBadgeClass($req['status']) ?> px-2 py-1">
                                                <?= htmlspecialchars($req['status']) ?>
                                            </span>
                                        </td>
                                        <td class="text-end">
                                            <?php if($req['status'] == 'Menunggu Verifikasi'): ?>
                                            <a href="permohonan_verifikasi.php?id=<?= $req['id'] ?>&action=setuju" class="btn btn-sm btn-success rounded-pill px-3 me-1" title="Verifikasi">
                                                <i class="bi bi-check-lg"></i> Proses
                                            </a>
                                            <?php elseif($req['status'] == 'Disetujui'): ?>
                                            <a href="permohonan_terbit.php?id=<?= $req['id'] ?>" class="btn btn-sm btn-primary-custom rounded-pill px-3 me-1" title="Terbitkan Surat">
                                                <i class="bi bi-award-fill"></i> Terbitkan
                                            </a>
                                            <?php endif; ?>
                                            <a href="permohonan_detail.php?id=<?= $req['id'] ?>" class="btn btn-sm btn-outline-secondary rounded-pill px-2" title="Detail">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                    
                                    <?php if(count($pendingRequests) == 0): ?>
                                    <tr>
                                        <td colspan="5" class="text-center py-4">
                                            <i class="bi bi-check2-all text-success fs-2 d-block mb-1"></i>
                                            <small class="text-muted">Semua permohonan telah selesai diproses!</small>
                                        </td>
                                    </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
                <!-- Right: Chart Summary (Col 4) -->
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm rounded-4 p-4 h-100 bg-white">
                        <h5 class="fw-bold font-heading mb-3 text-dark pb-2 border-bottom">
                            <i class="bi bi-pie-chart-fill text-warning me-1"></i> Distribusi Permohonan
                        </h5>
                        
                        <div class="position-relative" style="height: 220px;">
                            <canvas id="jenisSuratChart"></canvas>
                        </div>
                        
                        <div class="mt-4 pt-3 border-top">
                            <div class="d-flex justify-content-between small text-muted mb-2">
                                <span>Akun Warga Terdaftar:</span>
                                <strong class="text-dark"><?= $stats['masyarakat'] ?> Akun</strong>
                            </div>
                            <div class="d-flex justify-content-between small text-muted">
                                <span>Total Surat Diterbitkan:</span>
                                <strong class="text-success"><?= $stats['selesai'] ?> Berkas</strong>
                            </div>
                        </div>
                    </div>
                </div>
                
            </div>
            
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('jenisSuratChart');
    if (ctx) {
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: <?= json_encode(array_column($chartJenisSurat, 'nama')) ?>,
                datasets: [{
                    data: <?= json_encode(array_map(function($i){ return (int)$i['total']; }, $chartJenisSurat)) ?>,
                    backgroundColor: ['#165b37', '#f59e0b', '#0284c7', '#10b981'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { boxWidth: 12, font: { size: 11 } }
                    }
                },
                cutout: '70%'
            }
        });
    }
});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/script.js"></script>
</body>
</html>