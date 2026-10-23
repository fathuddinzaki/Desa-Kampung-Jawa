<?php
require_once '../includes/admin_auth.php';

$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$limit = 10;
$offset = ($page - 1) * $limit;
$search = trim($_GET['search'] ?? '');

$where = "1=1";
$params = [];

if ($search) {
    $where .= " AND (st.no_surat LIKE ? OR p.no_permohonan LIKE ? OR u.nama_lengkap LIKE ? OR u.nik LIKE ?)";
    $params = ["%$search%", "%$search%", "%$search%", "%$search%"];
}

$countStmt = $pdo->prepare("SELECT COUNT(*) FROM surat_terbit st 
                            JOIN permohonan p ON st.permohonan_id = p.id 
                            JOIN users u ON p.user_id = u.id 
                            WHERE $where");
$countStmt->execute($params);
$total_records = $countStmt->fetchColumn();
$total_pages = ceil($total_records / $limit);

$query = "SELECT st.*, p.no_permohonan, u.nama_lengkap, u.nik, js.nama as jenis_surat_nama, js.kode as jenis_surat_kode 
          FROM surat_terbit st 
          JOIN permohonan p ON st.permohonan_id = p.id 
          JOIN users u ON p.user_id = u.id 
          JOIN jenis_surat js ON p.jenis_surat_id = js.id 
          WHERE $where 
          ORDER BY st.id DESC LIMIT " . (int)$limit . " OFFSET " . (int)$offset;

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$surat = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arsip Surat Terbit - Admin Panel</title>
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
                    <h3 class="fw-bold font-heading text-dark mb-1">Arsip Surat Resmi Terbit</h3>
                    <p class="text-muted small mb-0">Daftar seluruh surat dinas pekon yang telah diverifikasi dan diterbitkan</p>
                </div>
            </div>
            
            <!-- Search Filter -->
            <div class="card border-0 shadow-sm rounded-4 p-3 mb-4 bg-white">
                <form method="GET" class="row g-2 align-items-center">
                    <div class="col-md-6 col-lg-5">
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                            <input type="text" name="search" class="form-control" placeholder="Cari No. Surat / Pemohon / NIK" value="<?= htmlspecialchars($search) ?>">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary-custom rounded-pill px-4">Cari Arsip</button>
                        <?php if($search): ?>
                        <a href="arsip_surat.php" class="btn btn-outline-secondary rounded-pill px-3">Reset</a>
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
                                <th>No. Surat Resmi</th>
                                <th>No. Permohonan</th>
                                <th>Pemohon</th>
                                <th>Jenis Dokumen</th>
                                <th>Tanggal Terbit</th>
                                <th>Penandatangan</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = $offset + 1; foreach($surat as $s): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td>
                                    <strong class="font-heading text-success"><?= htmlspecialchars($s['no_surat']) ?></strong>
                                </td>
                                <td>
                                    <span class="text-muted small"><?= htmlspecialchars($s['no_permohonan']) ?></span>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark"><?= htmlspecialchars($s['nama_lengkap']) ?></div>
                                    <small class="text-muted">NIK: <?= htmlspecialchars($s['nik']) ?></small>
                                </td>
                                <td>
                                    <span class="badge bg-light text-success border px-2 py-1 small"><?= htmlspecialchars($s['jenis_surat_kode']) ?></span>
                                </td>
                                <td>
                                    <i class="bi bi-calendar-check text-muted me-1"></i> <?= date('d/m/Y', strtotime($s['tanggal_terbit'])) ?>
                                </td>
                                <td>
                                    <small class="text-dark fw-semibold"><?= htmlspecialchars($s['penandatangan']) ?></small>
                                </td>
                                <td class="text-end">
                                    <a href="../cetak_surat.php?id=<?= $s['permohonan_id'] ?>" target="_blank" class="btn btn-sm btn-success rounded-pill px-3">
                                        <i class="bi bi-printer-fill me-1"></i> Cetak Surat
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            
                            <?php if(count($surat) == 0): ?>
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <i class="bi bi-archive text-muted fs-1 d-block mb-2"></i>
                                    <h6 class="fw-bold">Belum Ada Arsip Surat Terbit</h6>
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
                               style="width: 40px; height: 40px;" href="?page=<?= $i ?>&search=<?= urlencode($search) ?>">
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