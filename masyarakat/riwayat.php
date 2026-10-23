<?php
require_once '../includes/masyarakat_auth.php';

$user_id = $_SESSION['user_id'];
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$limit = 10;
$offset = ($page - 1) * $limit;
$statusFilter = trim($_GET['status'] ?? '');

$where = "p.user_id = ?";
$params = [$user_id];

if ($statusFilter) {
    $where .= " AND p.status = ?";
    $params[] = $statusFilter;
}

// Count total
$countStmt = $pdo->prepare("SELECT COUNT(*) FROM permohonan p WHERE $where");
$countStmt->execute($params);
$total_records = $countStmt->fetchColumn();
$total_pages = ceil($total_records / $limit);

// Fetch data with safe integer casting
$query = "SELECT p.*, js.nama as jenis_surat_nama, js.kode as jenis_surat_kode,
                 st.no_surat, st.tanggal_terbit 
          FROM permohonan p 
          JOIN jenis_surat js ON p.jenis_surat_id = js.id 
          LEFT JOIN surat_terbit st ON st.permohonan_id = p.id
          WHERE $where 
          ORDER BY p.id DESC LIMIT " . (int)$limit . " OFFSET " . (int)$offset;

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$permohonan = $stmt->fetchAll();

function getStatusBadge($status) {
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
    <title>Riwayat Permohonan - Panel Warga</title>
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
            
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
                <div>
                    <h3 class="fw-bold font-heading text-dark mb-1">Riwayat Pengajuan Surat</h3>
                    <p class="text-muted small mb-0">Pantau perkembangan status berkas dan unduh surat yang telah disetujui</p>
                </div>
                <a href="ajukan_surat.php" class="btn btn-primary-custom btn-sm px-4 rounded-pill">
                    <i class="bi bi-file-earmark-plus-fill me-1"></i> Ajukan Surat Baru
                </a>
            </div>
            
            <?php if(isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 mb-4" role="alert">
                <i class="bi bi-check-circle-fill fs-5"></i>
                <div><?= htmlspecialchars($_GET['success']) ?></div>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>
            
            <!-- Filter Bar -->
            <div class="card border-0 shadow-sm rounded-4 p-3 mb-4 bg-white">
                <div class="d-flex flex-wrap gap-2 align-items-center">
                    <span class="small fw-bold text-muted me-2"><i class="bi bi-funnel-fill"></i> Filter Status:</span>
                    <a href="riwayat.php" class="btn btn-sm rounded-pill px-3 <?= empty($statusFilter) ? 'btn-primary-custom' : 'btn-outline-secondary' ?>">
                        Semua Status
                    </a>
                    <a href="riwayat.php?status=Menunggu Verifikasi" class="btn btn-sm rounded-pill px-3 <?= $statusFilter == 'Menunggu Verifikasi' ? 'btn-warning text-dark' : 'btn-outline-secondary' ?>">
                        Menunggu
                    </a>
                    <a href="riwayat.php?status=Diproses" class="btn btn-sm rounded-pill px-3 <?= $statusFilter == 'Diproses' ? 'btn-info text-dark' : 'btn-outline-secondary' ?>">
                        Diproses
                    </a>
                    <a href="riwayat.php?status=Disetujui" class="btn btn-sm rounded-pill px-3 <?= $statusFilter == 'Disetujui' ? 'btn-success' : 'btn-outline-secondary' ?>">
                        Disetujui
                    </a>
                    <a href="riwayat.php?status=Selesai" class="btn btn-sm rounded-pill px-3 <?= $statusFilter == 'Selesai' ? 'btn-dark' : 'btn-outline-secondary' ?>">
                        Selesai
                    </a>
                    <a href="riwayat.php?status=Ditolak" class="btn btn-sm rounded-pill px-3 <?= $statusFilter == 'Ditolak' ? 'btn-danger' : 'btn-outline-secondary' ?>">
                        Ditolak
                    </a>
                </div>
            </div>
            
            <!-- Requests Table -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>No. Permohonan</th>
                                <th>Jenis Surat</th>
                                <th>Tanggal Pengajuan</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = $offset + 1; foreach($permohonan as $p): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td>
                                    <strong class="font-heading" style="color: var(--primary);"><?= htmlspecialchars($p['no_permohonan']) ?></strong>
                                    <?php if($p['no_surat']): ?>
                                    <small class="d-block text-success fw-semibold"><i class="bi bi-award-fill"></i> <?= htmlspecialchars($p['no_surat']) ?></small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="fw-semibold"><?= htmlspecialchars($p['jenis_surat_nama']) ?></span>
                                    <small class="text-muted d-block">(<?= htmlspecialchars($p['jenis_surat_kode']) ?>)</small>
                                </td>
                                <td>
                                    <i class="bi bi-calendar3 text-muted me-1"></i> <?= date('d/m/Y', strtotime($p['tanggal_pengajuan'])) ?>
                                </td>
                                <td>
                                    <span class="badge <?= getStatusBadge($p['status']) ?> px-3 py-1">
                                        <?= htmlspecialchars($p['status']) ?>
                                    </span>
                                    
                                    <?php if($p['status'] == 'Ditolak' && $p['alasan_penolakan']): ?>
                                    <button class="btn btn-sm btn-link text-danger p-0 ms-1" data-bs-toggle="modal" data-bs-target="#alasanModal<?= $p['id'] ?>" title="Lihat Alasan Penolakan">
                                        <i class="bi bi-info-circle-fill"></i>
                                    </button>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end">
                                    <div class="d-flex justify-content-end gap-1">
                                        <a href="detail_permohonan.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                                            <i class="bi bi-eye"></i> Detail
                                        </a>
                                        <?php if($p['status'] == 'Selesai'): ?>
                                        <a href="../cetak_surat.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-success rounded-pill px-3" target="_blank">
                                            <i class="bi bi-printer-fill"></i> Cetak Surat
                                        </a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                            
                            <!-- Modal Alasan Penolakan -->
                            <?php if($p['status'] == 'Ditolak' && $p['alasan_penolakan']): ?>
                            <div class="modal fade" id="alasanModal<?= $p['id'] ?>" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content border-0 rounded-4 shadow">
                                        <div class="modal-header bg-danger text-white border-0 p-3">
                                            <h6 class="modal-title fw-bold font-heading text-white">
                                                <i class="bi bi-exclamation-triangle-fill me-2"></i> Alasan Penolakan Permohonan
                                            </h6>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body p-4">
                                            <div class="small text-muted mb-2">Nomor Permohonan: <strong><?= htmlspecialchars($p['no_permohonan']) ?></strong></div>
                                            <div class="p-3 bg-danger bg-opacity-10 border border-danger border-opacity-25 rounded-3 text-danger">
                                                <?= nl2br(htmlspecialchars($p['alasan_penolakan'])) ?>
                                            </div>
                                            <p class="small text-muted mt-3 mb-0">Silakan perbaiki data atau dokumen Anda dan ajukan kembali permohonan baru.</p>
                                        </div>
                                        <div class="modal-footer border-0 p-3">
                                            <button type="button" class="btn btn-secondary btn-sm rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
                                            <a href="ajukan_surat.php" class="btn btn-primary-custom btn-sm rounded-pill px-4">Ajukan Ulang</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>
                            
                            <?php endforeach; ?>
                            
                            <?php if(count($permohonan) == 0): ?>
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <i class="bi bi-inbox text-muted fs-1 d-block mb-2"></i>
                                    <h6 class="fw-bold">Tidak Ada Data Permohonan</h6>
                                    <p class="text-muted small">Belum ada permohonan surat sesuai filter yang dipilih.</p>
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- Pagination -->
            <?php if($total_pages > 1): ?>
            <div class="d-flex justify-content-center mt-4">
                <nav aria-label="Page navigation">
                    <ul class="pagination gap-1">
                        <?php for($i = 1; $i <= $total_pages; $i++): ?>
                        <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                            <a class="page-link rounded-circle d-flex align-items-center justify-content-center" 
                               style="width: 40px; height: 40px;" href="?page=<?= $i ?>&status=<?= urlencode($statusFilter) ?>">
                                <?= $i ?>
                            </a>
                        </li>
                        <?php endfor; ?>
                    </ul>
                </nav>
            </div>
            <?php endif; ?>
            
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/script.js"></script>
</body>
</html>