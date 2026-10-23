<?php
require_once '../includes/admin_auth.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT * FROM berita WHERE id = ?");
$stmt->execute([$id]);
$berita = $stmt->fetch();

if (!$berita) {
    header('Location: berita.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = trim($_POST['judul']);
    $slug = strtolower(trim(preg_replace('/[^a-zA-Z0-9-]+/', '-', $judul), '-'));
    $isi = $_POST['isi'];
    $penulis = trim($_POST['penulis']);
    $tanggal_publish = $_POST['tanggal_publish'];
    $status = $_POST['status'];
    
    $gambar = $berita['gambar'];
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, $allowed)) {
            $gambar = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $_FILES['gambar']['name']);
            move_uploaded_file($_FILES['gambar']['tmp_name'], "../uploads/berita/" . $gambar);
        }
    }
    
    $stmt = $pdo->prepare("UPDATE berita SET judul = ?, slug = ?, isi = ?, gambar = ?, penulis = ?, tanggal_publish = ?, status = ? WHERE id = ?");
    if ($stmt->execute([$judul, $slug, $isi, $gambar, $penulis, $tanggal_publish, $status, $id])) {
        header('Location: berita.php?success=' . urlencode('Berita berhasil diperbarui!'));
        exit();
    } else {
        $error = "Gagal memperbarui berita.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Berita - Admin Panel</title>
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
                    <a href="berita.php" class="btn btn-sm btn-outline-secondary rounded-pill px-3 mb-2">
                        <i class="bi bi-arrow-left"></i> Kembali ke Daftar Berita
                    </a>
                    <h3 class="fw-bold font-heading text-dark mb-0">Edit Publikasi Berita</h3>
                </div>
            </div>
            
            <?php if(isset($error)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= htmlspecialchars($error) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>
            
            <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
                <form method="POST" enctype="multipart/form-data">
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Judul Berita *</label>
                        <input type="text" name="judul" class="form-control form-control-lg" value="<?= htmlspecialchars($berita['judul']) ?>" required>
                    </div>
                    
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Nama Penulis *</label>
                            <input type="text" name="penulis" class="form-control" value="<?= htmlspecialchars($berita['penulis']) ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Tanggal Publish *</label>
                            <input type="date" name="tanggal_publish" class="form-control" value="<?= htmlspecialchars($berita['tanggal_publish']) ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Status Publikasi *</label>
                            <select name="status" class="form-select" required>
                                <option value="publish" <?= $berita['status'] == 'publish' ? 'selected' : '' ?>>Publish (Tayang)</option>
                                <option value="draft" <?= $berita['status'] == 'draft' ? 'selected' : '' ?>>Draft (Simpan Sementara)</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Foto / Banner Berita</label>
                        <?php if($berita['gambar']): ?>
                        <div class="mb-2">
                            <img src="../uploads/berita/<?= htmlspecialchars($berita['gambar']) ?>" alt="Preview" class="rounded-3 shadow-sm" style="height: 100px; object-fit: cover;">
                        </div>
                        <?php endif; ?>
                        <input type="file" name="gambar" class="form-control" accept="image/*">
                        <small class="text-muted">Biarkan kosong jika tidak ingin mengubah foto</small>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Isi Lengkap Berita *</label>
                        <textarea name="isi" class="form-control" rows="12" required><?= htmlspecialchars($berita['isi']) ?></textarea>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary-custom px-5 py-2 fw-bold rounded-pill shadow-sm">
                            <i class="bi bi-check-circle me-1"></i> Simpan Perubahan Berita
                        </button>
                        <a href="berita.php" class="btn btn-outline-secondary px-4 rounded-pill">Batal</a>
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