<?php
require_once '../includes/admin_auth.php';

$stmt = $pdo->query("SELECT * FROM profil_desa LIMIT 1");
$profil = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_desa = trim($_POST['nama_desa']);
    $kecamatan = trim($_POST['kecamatan']);
    $kabupaten = trim($_POST['kabupaten']);
    $provinsi = trim($_POST['provinsi']);
    $kode_pos = trim($_POST['kode_pos']);
    $alamat = trim($_POST['alamat']);
    $no_telepon = trim($_POST['no_telepon']);
    $email = trim($_POST['email']);
    $visi = trim($_POST['visi']);
    $misi = trim($_POST['misi']);
    $deskripsi = trim($_POST['deskripsi']);
    
    $stmt = $pdo->prepare("UPDATE profil_desa SET nama_desa = ?, kecamatan = ?, kabupaten = ?, provinsi = ?, 
                          kode_pos = ?, alamat = ?, no_telepon = ?, email = ?, visi = ?, misi = ?, deskripsi = ? 
                          WHERE id = ?");
    if ($stmt->execute([$nama_desa, $kecamatan, $kabupaten, $provinsi, $kode_pos, $alamat, $no_telepon, $email, $visi, $misi, $deskripsi, $profil['id']])) {
        $success = "Profil Pekon Kampung Jawa berhasil diperbarui!";
        $stmt = $pdo->query("SELECT * FROM profil_desa LIMIT 1");
        $profil = $stmt->fetch();
    } else {
        $error = "Gagal memperbarui profil desa.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Profil Desa - Admin Panel</title>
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
                    <h3 class="fw-bold font-heading text-dark mb-1">Pengaturan Profil Desa</h3>
                    <p class="text-muted small mb-0">Ubah informasi wilayah, kontak pekon, dan visi-misi desa</p>
                </div>
            </div>
            
            <?php if(isset($success)): ?>
            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 mb-4" role="alert">
                <i class="bi bi-check-circle-fill fs-5"></i>
                <div><?= htmlspecialchars($success) ?></div>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>
            
            <?php if(isset($error)): ?>
            <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 mb-4" role="alert">
                <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                <div><?= htmlspecialchars($error) ?></div>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>
            
            <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
                <form method="POST">
                    
                    <h5 class="fw-bold font-heading text-primary border-bottom pb-2 mb-4">
                        <i class="bi bi-building me-2"></i> Identitas & Wilayah
                    </h5>
                    
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nama Desa / Pekon *</label>
                            <input type="text" name="nama_desa" class="form-control" value="<?= htmlspecialchars($profil['nama_desa']) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Kecamatan *</label>
                            <input type="text" name="kecamatan" class="form-control" value="<?= htmlspecialchars($profil['kecamatan']) ?>" required>
                        </div>
                    </div>
                    
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Kabupaten *</label>
                            <input type="text" name="kabupaten" class="form-control" value="<?= htmlspecialchars($profil['kabupaten']) ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Provinsi *</label>
                            <input type="text" name="provinsi" class="form-control" value="<?= htmlspecialchars($profil['provinsi']) ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Kode Pos *</label>
                            <input type="text" name="kode_pos" class="form-control" value="<?= htmlspecialchars($profil['kode_pos']) ?>" required>
                        </div>
                    </div>
                    
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nomor Telepon Kantor *</label>
                            <input type="text" name="no_telepon" class="form-control" value="<?= htmlspecialchars($profil['no_telepon']) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Email Resmi *</label>
                            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($profil['email']) ?>" required>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Alamat Lengkap Kantor Pemerintahan *</label>
                        <textarea name="alamat" class="form-control" rows="2" required><?= htmlspecialchars($profil['alamat']) ?></textarea>
                    </div>
                    
                    <h5 class="fw-bold font-heading text-primary border-bottom pb-2 mb-4 mt-4">
                        <i class="bi bi-compass me-2"></i> Visi, Misi, dan Deskripsi
                    </h5>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Visi Desa *</label>
                        <textarea name="visi" class="form-control" rows="2" required><?= htmlspecialchars($profil['visi']) ?></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Misi Desa *</label>
                        <textarea name="misi" class="form-control" rows="4" required><?= htmlspecialchars($profil['misi']) ?></textarea>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Deskripsi Singkat Wilayah *</label>
                        <textarea name="deskripsi" class="form-control" rows="4" required><?= htmlspecialchars($profil['deskripsi']) ?></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary-custom px-5 py-2 fw-bold rounded-pill shadow-sm">
                        <i class="bi bi-check2-circle me-1"></i> Simpan Pengaturan Profil Desa
                    </button>
                </form>
            </div>
            
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/script.js"></script>
</body>
</html>