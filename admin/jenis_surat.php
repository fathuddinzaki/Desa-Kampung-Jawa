<?php
require_once '../includes/admin_auth.php';

$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

$countStmt = $pdo->query("SELECT COUNT(*) FROM jenis_surat");
$total_records = $countStmt->fetchColumn();
$total_pages = ceil($total_records / $limit);

$query = "SELECT * FROM jenis_surat ORDER BY id ASC LIMIT " . (int)$limit . " OFFSET " . (int)$offset;
$stmt = $pdo->query($query);
$jenis_surat = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jenis Layanan Surat - Admin Panel</title>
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
                    <h3 class="fw-bold font-heading text-dark mb-1">Master Jenis Layanan Surat</h3>
                    <p class="text-muted small mb-0">Daftar klasifikasi surat yang dapat diajukan secara online oleh warga</p>
                </div>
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
                                <th>Kode Surat</th>
                                <th>Nama Layanan Surat</th>
                                <th>Deskripsi & Keperluan</th>
                                <th>Status Layanan</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = $offset + 1; foreach($jenis_surat as $js): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td>
                                    <span class="badge bg-success bg-opacity-10 text-success fw-bold px-3 py-1 rounded-pill">
                                        <?= htmlspecialchars($js['kode']) ?>
                                    </span>
                                </td>
                                <td><strong class="text-dark font-heading"><?= htmlspecialchars($js['nama']) ?></strong></td>
                                <td><small class="text-muted"><?= htmlspecialchars($js['deskripsi']) ?></small></td>
                                <td>
                                    <span class="badge bg-success px-2 py-1">Aktif</span>
                                </td>
                                <td class="text-end">
                                    <a href="jenis_surat_edit.php?id=<?= $js['id'] ?>" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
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