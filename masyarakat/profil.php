<?php
require_once '../includes/masyarakat_auth.php';

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_lengkap = trim($_POST['nama_lengkap']);
    $no_telepon = trim($_POST['no_telepon']);
    $alamat = trim($_POST['alamat']);
    
    $password_query = "";
    $params = [$nama_lengkap, $no_telepon, $alamat];
    
    if (!empty($_POST['password'])) {
        if ($_POST['password'] === $_POST['confirm_password']) {
            if (strlen($_POST['password']) >= 6) {
                $password_query = ", password = ?";
                $params[] = password_hash($_POST['password'], PASSWORD_DEFAULT);
            } else {
                $error = "Password baru minimal 6 karakter.";
            }
        } else {
            $error = "Konfirmasi password baru tidak cocok.";
        }
    }
    
    if (!isset($error)) {
        $params[] = $user_id;
        $sql = "UPDATE users SET nama_lengkap = ?, no_telepon = ?, alamat = ? $password_query WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        if ($stmt->execute($params)) {
            $_SESSION['nama_lengkap'] = $nama_lengkap;
            $success = "Profil Anda berhasil diperbarui!";
            
            // Refresh
            $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
            $stmt->execute([$user_id]);
            $user = $stmt->fetch();
        } else {
            $error = "Gagal memperbarui data profil.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - Panel Warga</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="bg-light">

<div class="container-fluid p-0">
    <div class="row g-0">
        
        <div class="col-lg-2 col-md-3">
            <?php include '../includes/masyarakat_sidebar.php'; ?>
        </div>
        
        <div class="col-lg-10 col-md-9 p-4 p-lg-5" style="min-height: 100vh;">
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="fw-bold font-heading text-dark mb-1">Pengaturan Profil Warga</h3>
                    <p class="text-muted small mb-0">Kelola data kontak dan kata sandi akun Anda</p>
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
            
            <div class="row g-4">
                
                <!-- Left Profile Summary -->
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm rounded-4 p-4 text-center bg-white h-100">
                        <div class="sidebar-user-avatar mx-auto mb-3" style="width: 80px; height: 80px; font-size: 2rem;">
                            <?= strtoupper(substr($user['nama_lengkap'], 0, 1)) ?>
                        </div>
                        <h5 class="fw-bold font-heading text-dark mb-1"><?= htmlspecialchars($user['nama_lengkap']) ?></h5>
                        <span class="badge bg-success bg-opacity-10 text-success px-3 py-1 rounded-pill mb-3">Warga Terverifikasi</span>
                        
                        <div class="p-3 bg-light rounded-3 text-start small border">
                            <div class="mb-2">
                                <span class="text-muted d-block">NIK:</span>
                                <strong><?= htmlspecialchars($user['nik']) ?></strong>
                            </div>
                            <div class="mb-2">
                                <span class="text-muted d-block">No. KK:</span>
                                <strong><?= htmlspecialchars($user['no_kk']) ?></strong>
                            </div>
                            <div class="mb-0">
                                <span class="text-muted d-block">Email Terdaftar:</span>
                                <strong><?= htmlspecialchars($user['email']) ?></strong>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Right Edit Form -->
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
                        <form method="POST">
                            
                            <h5 class="fw-bold font-heading text-primary border-bottom pb-2 mb-4">
                                <i class="bi bi-pencil-square me-2"></i> Perbarui Data Kontak
                            </h5>
                            
                            <div class="mb-3">
                                <label class="form-label">Nama Lengkap (Sesuai KTP) *</label>
                                <input type="text" name="nama_lengkap" class="form-control" value="<?= htmlspecialchars($user['nama_lengkap']) ?>" required>
                            </div>
                            
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Nomor Induk Kependudukan (NIK)</label>
                                    <input type="text" class="form-control bg-light" value="<?= htmlspecialchars($user['nik']) ?>" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Nomor WhatsApp / Telepon *</label>
                                    <input type="tel" name="no_telepon" class="form-control" value="<?= htmlspecialchars($user['no_telepon']) ?>" required>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label">Alamat Lengkap Domisili *</label>
                                <textarea name="alamat" class="form-control" rows="3" required><?= htmlspecialchars($user['alamat']) ?></textarea>
                            </div>
                            
                            <h5 class="fw-bold font-heading text-primary border-bottom pb-2 mb-4 mt-4">
                                <i class="bi bi-shield-lock-fill me-2"></i> Ganti Kata Sandi (Opsional)
                            </h5>
                            
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label">Kata Sandi Baru</label>
                                    <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin ganti">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Konfirmasi Kata Sandi Baru</label>
                                    <input type="password" name="confirm_password" class="form-control" placeholder="Ulangi kata sandi baru">
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-primary-custom px-5 py-2 fw-bold rounded-pill">
                                <i class="bi bi-check2-circle me-1"></i> Simpan Perubahan Profil
                            </button>
                        </form>
                    </div>
                </div>
                
            </div>
            
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/script.js"></script>
</body>
</html>