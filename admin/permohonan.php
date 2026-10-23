<?php
require_once '../includes/admin_auth.php';

// Filters
$search = trim($_GET['search'] ?? '');
$status = trim($_GET['status'] ?? '');
$jenis_surat = (int)($_GET['jenis_surat'] ?? 0);

$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

// Build query
$where = [];
$params = [];

if ($search) {
    $where[] = "(p.no_permohonan LIKE ? OR u.nama_lengkap LIKE ? OR u.nik LIKE ?)";
    $params = array_merge($params, ["%$search%", "%$search%", "%$search%"]);
}
if ($status) {
    $where[] = "p.status = ?";
    $params[] = $status;
}
if ($jenis_surat > 0) {
    $where[] = "p.jenis_surat_id = ?";
    $params[] = $jenis_surat;
}

$where_clause = $where ? "WHERE " . implode(" AND ", $where) : "";

// Count total
$countQuery = "SELECT COUNT(*) FROM permohonan p 
               JOIN users u ON p.user_id = u.id 
               $where_clause";
$stmt = $pdo->prepare($countQuery);
$stmt->execute($params);
$total_records = $stmt->fetchColumn();
$total_pages = ceil($total_records / $limit);

// Get data with safe integer limits
$query = "SELECT p.*, u.nama_lengkap, u.nik, u.no_telepon, js.nama as jenis_surat_nama, js.kode as jenis_surat_kode,
                 st.no_surat, st.tanggal_terbit 
          FROM permohonan p 
          JOIN users u ON p.user_id = u.id 
          JOIN jenis_surat js ON p.jenis_surat_id = js.id 
          LEFT JOIN surat_terbit st ON st.permohonan_id = p.id
          $where_clause 
          ORDER BY p.id DESC LIMIT " . (int)$limit . " OFFSET " . (int)$offset;

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$permohonan = $stmt->fetchAll();

// Get jenis surat for filter dropdown
$jenis_surat_list = $pdo->query("SELECT * FROM jenis_surat ORDER BY id ASC")->fetchAll();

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
    <title>Permohonan Surat - Admin Panel</title>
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
                    <h3 class="fw-bold font-heading text-dark mb-1">Manajemen Permohonan Surat</h3>
                    <p class="text-muted small mb-0">Verifikasi berkas persyaratan dan terbitkan surat resmi pekon</p>
                </div>
            </div>
            
            <!-- Filters Card -->
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
                <form method="GET" class="row g-3 align-items-end">
                    <div class="col-lg-4 col-md-6">
                        <label class="form-label small fw-semibold">Pencarian</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                            <input type="text" name="search" class="form-control" placeholder="Cari No. Permohonan / NIK / Nama" value="<?= htmlspecialchars($search) ?>">
                        </div>
                    </div>
                    
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label small fw-semibold">Status Permohonan</label>
                        <select name="status" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="Menunggu Verifikasi" <?= $status == 'Menunggu Verifikasi' ? 'selected' : '' ?>>Menunggu Verifikasi</option>
                            <option value="Diproses" <?= $status == 'Diproses' ? 'selected' : '' ?>>Diproses</option>
                            <option value="Disetujui" <?= $status == 'Disetujui' ? 'selected' : '' ?>>Disetujui</option>
                            <option value="Selesai" <?= $status == 'Selesai' ? 'selected' : '' ?>>Selesai</option>
                            <option value="Ditolak" <?= $status == 'Ditolak' ? 'selected' : '' ?>>Ditolak</option>
                        </select>
                    </div>
                    
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label small fw-semibold">Jenis Surat</label>
                        <select name="jenis_surat" class="form-select">
                            <option value="0">Semua Jenis Surat</option>
                            <?php foreach($jenis_surat_list as $js): ?>
                            <option value="<?= $js['id'] ?>" <?= $jenis_surat == $js['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($js['nama']) ?> (<?= htmlspecialchars($js['kode']) ?>)
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="col-lg-2 col-md-6 d-flex gap-2">
                        <button type="submit" class="btn btn-primary-custom w-100 rounded-pill py-2">
                            <i class="bi bi-funnel-fill"></i> Filter
                        </button>
                        <?php if($search || $status || $jenis_surat): ?>
                        <a href="permohonan.php" class="btn btn-outline-secondary rounded-pill py-2" title="Reset">
                            <i class="bi bi-x-lg"></i>
                        </a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
            
            <!-- Table Card -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>No. Permohonan</th>
                                <th>Pemohon</th>
                                <th>Jenis Surat</th>
                                <th>Tanggal Masuk</th>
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
                                    <div class="fw-bold text-dark"><?= htmlspecialchars($p['nama_lengkap']) ?></div>
                                    <small class="text-muted">NIK: <?= htmlspecialchars($p['nik']) ?></small>
                                </td>
                                <td>
                                    <span class="fw-semibold text-dark"><?= htmlspecialchars($p['jenis_surat_nama']) ?></span>
                                    <small class="text-muted d-block">(<?= htmlspecialchars($p['jenis_surat_kode']) ?>)</small>
                                </td>
                                <td>
                                    <i class="bi bi-calendar3 text-muted me-1"></i> <?= date('d/m/Y', strtotime($p['tanggal_pengajuan'])) ?>
                                </td>
                                <td>
                                    <span class="badge <?= getStatusBadge($p['status']) ?> px-3 py-1">
                                        <?= htmlspecialchars($p['status']) ?>
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="d-flex justify-content-end gap-1">
                                        <?php if($p['status'] == 'Menunggu Verifikasi'): ?>
                                        <a href="permohonan_verifikasi.php?id=<?= $p['id'] ?>&action=setuju" class="btn btn-sm btn-success rounded-pill px-3" title="Verifikasi">
                                            <i class="bi bi-check-lg"></i> Proses
                                        </a>
                                        <?php elseif($p['status'] == 'Disetujui'): ?>
                                        <a href="permohonan_terbit.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-primary-custom rounded-pill px-3" title="Terbitkan Surat">
                                            <i class="bi bi-award-fill"></i> Terbitkan
                                        </a>
                                        <?php elseif($p['status'] == 'Selesai'): ?>
                                        <a href="../cetak_surat.php?id=<?= $p['id'] ?>" target="_blank" class="btn btn-sm btn-success rounded-pill px-3" title="Cetak Surat">
                                            <i class="bi bi-printer-fill"></i> Cetak
                                        </a>
                                        <?php endif; ?>
                                        <a href="permohonan_detail.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                                            <i class="bi bi-eye"></i> Detail
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            
                            <?php if(count($permohonan) == 0): ?>
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <i class="bi bi-inbox text-muted fs-1 d-block mb-2"></i>
                                    <h6 class="fw-bold">Tidak Ada Data Permohonan</h6>
                                    <p class="text-muted small mb-0">Tidak ada permohonan surat yang cocok dengan kriteria filter.</p>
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
                               style="width: 40px; height: 40px;" 
                               href="?page=<?= $i ?>&search=<?= urlencode($search) ?>&status=<?= urlencode($status) ?>&jenis_surat=<?= $jenis_surat ?>">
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