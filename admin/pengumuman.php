<?php
require_once '../includes/admin_auth.php';

$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

$countStmt = $pdo->query("SELECT COUNT(*) FROM pengumuman");
$total_records = $countStmt->fetchColumn();
$total_pages = ceil($total_records / $limit);

$query = "SELECT * FROM pengumuman ORDER BY id DESC LIMIT " . (int)$limit . " OFFSET " . (int)$offset;
$stmt = $pdo->query($query);
$pengumuman = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pengumuman - Admin Panel</title>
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
                    <h3 class="fw-bold font-heading text-dark mb-1">Pengumuman & Agenda Desa</h3>
                    <p class="text-muted small mb-0">Kelola pengumuman penting yang ditampilkan kepada warga</p>
                </div>
                <a href="pengumuman_create.php" class="btn btn-primary-custom rounded-pill px-4">
                    <i class="bi bi-plus-circle me-1"></i> Buat Pengumuman Baru
                </a>
            </div>
            
            <?php if(isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 mb-4" role="alert">
                <i class="bi bi-check-circle-fill fs-5"></i>
                <div><?= htmlspecialchars($_GET['success']) ?></div>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>
            
            <!-- Table Card -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4 bg-white">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Judul Pengumuman</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = $offset + 1; foreach($pengumuman as $p): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td>
                                    <strong class="text-dark d-block"><?= htmlspecialchars($p['judul']) ?></strong>
                                    <small class="text-muted"><?= substr(strip_tags($p['isi']), 0, 80) ?>...</small>
                                </td>
                                <td><small class="text-muted"><i class="bi bi-calendar3"></i> <?= date('d/m/Y', strtotime($p['tanggal'])) ?></small></td>
                                <td>
                                    <span class="badge <?= $p['status'] == 'aktif' ? 'bg-success' : 'bg-secondary' ?> px-2 py-1">
                                        <?= ucfirst($p['status']) ?>
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="d-flex justify-content-end gap-1">
                                        <a href="pengumuman_edit.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-secondary rounded-pill px-2" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="pengumuman_delete.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-danger rounded-pill px-2 confirm-delete" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            
                            <?php if(count($pengumuman) == 0): ?>
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <i class="bi bi-megaphone text-muted fs-1 d-block mb-2"></i>
                                    <h6 class="fw-bold">Belum Ada Pengumuman</h6>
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
                               style="width: 40px; height: 40px;" href="?page=<?= $i ?>">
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