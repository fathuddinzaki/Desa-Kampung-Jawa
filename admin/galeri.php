<?php
require_once '../includes/admin_auth.php';

$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$limit = 9;
$offset = ($page - 1) * $limit;

$countStmt = $pdo->query("SELECT COUNT(*) FROM galeri");
$total_records = $countStmt->fetchColumn();
$total_pages = ceil($total_records / $limit);

$query = "SELECT * FROM galeri ORDER BY id DESC LIMIT " . (int)$limit . " OFFSET " . (int)$offset;
$stmt = $pdo->query($query);
$galeri = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Galeri Foto - Admin Panel</title>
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
                    <h3 class="fw-bold font-heading text-dark mb-1">Galeri Foto & Dokumentasi</h3>
                    <p class="text-muted small mb-0">Kelola foto dokumentasi kegiatan desa dan keindahan wisata pekon</p>
                </div>
                <a href="galeri_create.php" class="btn btn-primary-custom rounded-pill px-4">
                    <i class="bi bi-cloud-upload-fill me-1"></i> Unggah Foto Baru
                </a>
            </div>
            
            <?php if(isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 mb-4" role="alert">
                <i class="bi bi-check-circle-fill fs-5"></i>
                <div><?= htmlspecialchars($_GET['success']) ?></div>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>
            
            <div class="row g-4">
                <?php foreach($galeri as $g): ?>
                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100 bg-white">
                        <img src="../uploads/galeri/<?= htmlspecialchars($g['gambar']) ?>" 
                             alt="<?= htmlspecialchars($g['judul']) ?>" 
                             class="card-img-top" style="height: 200px; object-fit: cover;">
                        <div class="card-body p-3 d-flex flex-column justify-content-between">
                            <div>
                                <small class="text-muted d-block mb-1"><i class="bi bi-calendar3"></i> <?= date('d/m/Y', strtotime($g['tanggal'])) ?></small>
                                <h6 class="fw-bold text-dark font-heading mb-1"><?= htmlspecialchars($g['judul']) ?></h6>
                                <p class="text-muted small mb-3"><?= htmlspecialchars($g['keterangan']) ?></p>
                            </div>
                            <div class="d-flex justify-content-end gap-1 pt-2 border-top">
                                <a href="galeri_edit.php?id=<?= $g['id'] ?>" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <a href="galeri_delete.php?id=<?= $g['id'] ?>" class="btn btn-sm btn-outline-danger rounded-pill px-3 confirm-delete">
                                    <i class="bi bi-trash"></i> Hapus
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                
                <?php if(count($galeri) == 0): ?>
                <div class="col-12 text-center py-5">
                    <i class="bi bi-images text-muted fs-1 d-block mb-2"></i>
                    <h6 class="fw-bold">Belum Ada Foto dalam Galeri</h6>
                </div>
                <?php endif; ?>
            </div>
            
            <!-- Pagination -->
            <?php if($total_pages > 1): ?>
            <div class="d-flex justify-content-center mt-5">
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