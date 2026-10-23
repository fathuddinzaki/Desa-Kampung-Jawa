<?php
require_once '../includes/admin_auth.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $kode = $_POST['kode'];
    $deskripsi = $_POST['deskripsi'];
    
    // Check if kode exists
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM jenis_surat WHERE kode = ?");
    $stmt->execute([$kode]);
    if ($stmt->fetchColumn() > 0) {
        $error = "Kode sudah digunakan";
    } else {
        $stmt = $pdo->prepare("INSERT INTO jenis_surat (nama, kode, deskripsi) VALUES (?, ?, ?)");
        if ($stmt->execute([$nama, $kode, $deskripsi])) {
            header('Location: jenis_surat.php?success=Jenis surat berhasil ditambahkan');
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Jenis Surat - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-3 col-lg-2 p-0">
            <?php include '../includes/admin_sidebar.php'; ?>
        </div>
        <div class="col-md-9 col-lg-10 p-4">
            <h3 class="mb-4">Tambah Jenis Surat</h3>
            
            <?php if(isset($error)): ?>
            <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>
            
            <div class="card">
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Nama *</label>
                            <input type="text" name="nama" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Kode *</label>
                            <input type="text" name="kode" class="form-control" placeholder="Contoh: SKD" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" rows="3"></textarea>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary-custom">Simpan</button>
                            <a href="jenis_surat.php" class="btn btn-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>