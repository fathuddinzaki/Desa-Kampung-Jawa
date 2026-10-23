<?php
require_once '../includes/admin_auth.php';

$search = trim($_GET['search'] ?? '');
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

$where = "1=1";
$params = [];

if ($search) {
    $where .= " AND (judul LIKE ? OR penulis LIKE ?)";
    $params = ["%$search%", "%$search%"];
}

$countStmt = $pdo->prepare("SELECT COUNT(*) FROM berita WHERE $where");
$countStmt->execute($params);
$total_records = $countStmt->fetchColumn();
$total_pages = ceil($total_records / $limit);

$query = "SELECT * FROM berita WHERE $where ORDER BY id DESC LIMIT " . (int)$limit . " OFFSET " . (int)$offset;
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$berita = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Berita Desa - Admin Panel</title>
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
                    <h3 class="fw-bold font-heading text-dark mb-1">Publikasi & Berita Desa</h3>
                    <p class="text-muted small mb-0">Kelola artikel warta pembangunan dan kegiatan masyarakat</p>
                </div>
                <a href="berita_create.php" class="btn btn-primary-custom rounded-pill px-4">
                    <i class="bi bi-plus-circle me-1"></i> Tulis Berita Baru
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
                                <th>Gambar</th>
                                <th>Judul Berita</th>
                                <th>Penulis</th>
                                <th>Tanggal Publish</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = $offset + 1; foreach($berita as $b): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td>
                                    <img src="../uploads/berita/<?= htmlspecialchars($b['gambar'] ?: 'berita_1.jpg') ?>" 
                                         alt="Thumbnail" class="rounded-3 shadow-sm" style="width: 50px; height: 40px; object-fit: cover;">
                                </td>
                                <td>
                                    <strong class="text-dark d-block"><?= htmlspecialchars($b['judul']) ?></strong>
                                    <small class="text-muted">Slug: <?= htmlspecialchars($b['slug']) ?></small>
                                </td>
                                <td><small class="text-dark fw-semibold"><?= htmlspecialchars($b['penulis']) ?></small></td>
                                <td><small class="text-muted"><i class="bi bi-calendar3"></i> <?= date('d/m/Y', strtotime($b['tanggal_publish'])) ?></small></td>
                                <td>
                                    <span class="badge <?= $b['status'] == 'publish' ? 'bg-success' : 'bg-warning text-dark' ?> px-2 py-1">
                                        <?= ucfirst($b['status']) ?>
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="d-flex justify-content-end gap-1">
                                        <a href="../detail_berita.php?slug=<?= $b['slug'] ?>" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill px-2" title="Lihat di Web">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="berita_edit.php?id=<?= $b['id'] ?>" class="btn btn-sm btn-outline-secondary rounded-pill px-2" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="berita_delete.php?id=<?= $b['id'] ?>" class="btn btn-sm btn-outline-danger rounded-pill px-2 confirm-delete" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            
                            <?php if(count($berita) == 0): ?>
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <i class="bi bi-newspaper text-muted fs-1 d-block mb-2"></i>
                                    <h6 class="fw-bold">Belum Ada Berita</h6>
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