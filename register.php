<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Akun Warga - Desa Kampung Jawa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-light py-5">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">
            
            <div class="text-center mb-4">
                <a href="index.php" class="d-inline-flex align-items-center gap-2 text-decoration-none">
                    <img src="assets/images/logo_desa.png" alt="Logo Desa" width="40" height="50" style="height: 48px; width: auto; max-width: 48px; object-fit: contain;">
                    <span class="fs-4 fw-bold font-heading text-dark">Desa Kampung Jawa</span>
                </a>
                <p class="text-muted small mt-1">Kecamatan Pesisir Tengah, Kabupaten Pesisir Barat</p>
            </div>
            
            <div class="card border-0 shadow-lg" style="border-radius: 1.5rem;">
                <div class="card-body p-4 p-md-5">
                    
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h3 class="fw-bold mb-1 font-heading" style="color: var(--primary-dark);">Pendaftaran Akun Warga</h3>
                            <p class="text-muted small mb-0">Isi data identitas kependudukan Anda dengan benar dan valid</p>
                        </div>
                        <a href="login.php" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                            <i class="bi bi-box-arrow-in-right"></i> Login
                        </a>
                    </div>
                    
                    <?php if(isset($_GET['error'])): ?>
                    <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 mb-4" role="alert">
                        <i class="bi bi-exclamation-circle-fill fs-5"></i>
                        <div><?= htmlspecialchars($_GET['error']) ?></div>
                        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                    </div>
                    <?php endif; ?>
                    
                    <form action="proses_register.php" method="POST">
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label text-dark fw-semibold">NIK (Nomor Induk Kependudukan) *</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-credit-card-2-front text-muted"></i></span>
                                    <input type="text" name="nik" class="form-control border-start-0" placeholder="16 digit NIK sesuai KTP" maxlength="20" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-dark fw-semibold">Nomor Kartu Keluarga (No KK) *</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-people text-muted"></i></span>
                                    <input type="text" name="no_kk" class="form-control border-start-0" placeholder="16 digit No KK" maxlength="20" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label text-dark fw-semibold">Nama Lengkap (Sesuai KTP) *</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="bi bi-person text-muted"></i></span>
                                <input type="text" name="nama_lengkap" class="form-control border-start-0" placeholder="Masukkan nama lengkap" required>
                            </div>
                        </div>
                        
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label text-dark fw-semibold">Alamat Email Aktif *</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-envelope text-muted"></i></span>
                                    <input type="email" name="email" class="form-control border-start-0" placeholder="nama@email.com" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-dark fw-semibold">Nomor WhatsApp / Telepon *</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-whatsapp text-muted"></i></span>
                                    <input type="tel" name="no_telepon" class="form-control border-start-0" placeholder="08xxxxxxxxxx" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label text-dark fw-semibold">Alamat Lengkap Domisili (RT/RW/Pemangku) *</label>
                            <textarea name="alamat" class="form-control" rows="2" placeholder="Contoh: RT 002 / RW 001, Pemangku Suka Maju, Pekon Kampung Jawa" required></textarea>
                        </div>
                        
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label text-dark fw-semibold">Password *</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-lock text-muted"></i></span>
                                    <input type="password" id="regPassword" name="password" class="form-control border-start-0 border-end-0" placeholder="Minimal 8 karakter" required>
                                    <button class="btn btn-outline-secondary border-start-0 toggle-password" type="button" data-target="regPassword">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-dark fw-semibold">Konfirmasi Password *</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-lock-fill text-muted"></i></span>
                                    <input type="password" id="regConfirmPassword" name="confirm_password" class="form-control border-start-0 border-end-0" placeholder="Ulangi password" required>
                                    <button class="btn btn-outline-secondary border-start-0 toggle-password" type="button" data-target="regConfirmPassword">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-primary-custom py-2 fs-6 fw-bold shadow-sm">
                                <i class="bi bi-person-check-fill me-1"></i> Daftarkan Akun Saya
                            </button>
                        </div>
                    </form>
                    
                    <div class="text-center pt-3 border-top">
                        <p class="text-muted small mb-0">
                            Sudah memiliki akun terdaftar? 
                            <a href="login.php" class="fw-bold text-success text-decoration-none ms-1">
                                Masuk ke Akun Anda <i class="bi bi-arrow-right-short"></i>
                            </a>
                        </p>
                    </div>
                    
                </div>
            </div>
            
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/script.js"></script>
</body>
</html>