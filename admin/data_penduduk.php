<?php
require_once '../includes/admin_auth.php';

$search = trim($_GET['search'] ?? '');
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

$where = "1=1";
$params = [];

if ($search) {
    $where .= " AND (nik LIKE ? OR no_kk LIKE ? OR nama_lengkap LIKE ? OR alamat LIKE ?)";
    $params = ["%$search%", "%$search%", "%$search%", "%$search%"];
}

$countStmt = $pdo->prepare("SELECT COUNT(*) FROM penduduk WHERE $where");
$countStmt->execute($params);
$total_records = $countStmt->fetchColumn();
$total_pages = ceil($total_records / $limit);

$query = "SELECT * FROM penduduk WHERE $where ORDER BY id DESC LIMIT " . (int)$limit . " OFFSET " . (int)$offset;
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$penduduk = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Penduduk - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="bg-light">

<div class="container-fluid p-0">
    <div class="row g-0">
        
        <div class="col-lg-2 col-md-3">
            <?php include '../includes/admin_sidebar.php'; ?>
        </div>
        
        <div class="col-lg-10 col-md-9 p-4 p-lg-5" style="min-height: 100vh;">
            
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
                <div>
                    <h3 class="fw-bold font-heading text-dark mb-1">Master Data Kependudukan</h3>
                    <p class="text-muted small mb-0">Kelola data identitas seluruh penduduk Pekon Kampung Jawa</p>
                </div>
                <a href="penduduk_create.php" class="btn btn-primary-custom rounded-pill px-4">
                    <i class="bi bi-person-plus-fill me-1"></i> Tambah Penduduk
                </a>
            </div>
            
            <?php if(isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 mb-4" role="alert">
                <i class="bi bi-check-circle-fill fs-5"></i>
                <div><?= htmlspecialchars($_GET['success']) ?></div>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>
            
            <!-- Search -->
            <div class="card border-0 shadow-sm rounded-4 p-3 mb-4 bg-white">
                <form method="GET" class="row g-2 align-items-center">
                    <div class="col-md-6 col-lg-5">
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                            <input type="text" name="search" class="form-control" placeholder="Cari NIK / No. KK / Nama / Alamat..." value="<?= htmlspecialchars($search) ?>">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary-custom rounded-pill px-4">Cari</button>
                        <?php if($search): ?>
                        <a href="data_penduduk.php" class="btn btn-outline-secondary rounded-pill px-3">Reset</a>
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
                                <th>NIK</th>
                                <th>No. KK</th>
                                <th>Nama Lengkap</th>
                                <th>L/P</th>
                                <th>Tempat, Tanggal Lahir</th>
                                <th>Pekerjaan</th>
                                <th>Status Kawin</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = $offset + 1; foreach($penduduk as $p): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><strong class="font-heading text-primary"><?= htmlspecialchars($p['nik']) ?></strong></td>
                                <td><span class="text-muted small"><?= htmlspecialchars($p['no_kk']) ?></span></td>
                                <td><strong class="text-dark"><?= htmlspecialchars($p['nama_lengkap']) ?></strong></td>
                                <td>
                                    <span class="badge <?= $p['jenis_kelamin'] == 'L' ? 'bg-primary' : 'bg-danger' ?> px-2 py-1">
                                        <?= $p['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan' ?>
                                    </span>
                                </td>
                                <td><small class="text-muted"><?= htmlspecialchars($p['tempat_lahir']) ?>, <?= date('d/m/Y', strtotime($p['tanggal_lahir'])) ?></small></td>
                                <td><small class="text-dark"><?= htmlspecialchars($p['pekerjaan']) ?></small></td>
                                <td><small class="text-muted"><?= htmlspecialchars($p['status_perkawinan']) ?></small></td>
                                <td class="text-end">
                                    <div class="d-flex justify-content-end gap-1">
                                        <a href="penduduk_edit.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-secondary rounded-pill px-2" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="penduduk_delete.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-danger rounded-pill px-2 confirm-delete" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            
                            <?php if(count($penduduk) == 0): ?>
                            <tr>
                                <td colspan="9" class="text-center py-5">
                                    <i class="bi bi-people text-muted fs-1 d-block mb-2"></i>
                                    <h6 class="fw-bold">Belum Ada Data Penduduk</h6>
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