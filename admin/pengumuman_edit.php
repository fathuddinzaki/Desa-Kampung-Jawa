<?php
require_once '../includes/admin_auth.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT * FROM pengumuman WHERE id = ?");
$stmt->execute([$id]);
$pengumuman = $stmt->fetch();

if (!$pengumuman) {
    header('Location: pengumuman.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = trim($_POST['judul']);
    $isi = $_POST['isi'];
    $tanggal = $_POST['tanggal'];
    $status = $_POST['status'];
    
    $stmt = $pdo->prepare("UPDATE pengumuman SET judul = ?, isi = ?, tanggal = ?, status = ? WHERE id = ?");
    if ($stmt->execute([$judul, $isi, $tanggal, $status, $id])) {
        header('Location: pengumuman.php?success=' . urlencode('Pengumuman berhasil diperbarui!'));
        exit();
    } else {
        $error = "Gagal memperbarui pengumuman.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pengumuman - Admin Panel</title>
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
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <a href="pengumuman.php" class="btn btn-sm btn-outline-secondary rounded-pill px-3 mb-2">
                        <i class="bi bi-arrow-left"></i> Kembali ke Pengumuman
                    </a>
                    <h3 class="fw-bold font-heading text-dark mb-0">Edit Pengumuman</h3>
                </div>
            </div>
            
            <?php if(isset($error)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= htmlspecialchars($error) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>
            
            <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
                <form method="POST">
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Judul Pengumuman *</label>
                        <input type="text" name="judul" class="form-control" value="<?= htmlspecialchars($pengumuman['judul']) ?>" required>
                    </div>
                    
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Tanggal *</label>
                            <input type="date" name="tanggal" class="form-control" value="<?= htmlspecialchars($pengumuman['tanggal']) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Status Pengumuman *</label>
                            <select name="status" class="form-select" required>
                                <option value="aktif" <?= $pengumuman['status'] == 'aktif' ? 'selected' : '' ?>>Aktif (Ditampilkan)</option>
                                <option value="nonaktif" <?= $pengumuman['status'] == 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Isi Pengumuman *</label>
                        <textarea name="isi" class="form-control" rows="8" required><?= htmlspecialchars($pengumuman['isi']) ?></textarea>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary-custom px-5 py-2 fw-bold rounded-pill shadow-sm">
                            <i class="bi bi-check-circle me-1"></i> Simpan Perubahan
                        </button>
                        <a href="pengumuman.php" class="btn btn-outline-secondary px-4 rounded-pill">Batal</a>
                    </div>
                </form>
            </div>
            
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/script.js"></script>
</body>
</html>