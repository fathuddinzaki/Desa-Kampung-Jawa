<?php
session_start();
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] == 'admin') {
        header('Location: admin/dashboard.php');
    } else {
        header('Location: masyarakat/dashboard.php');
    }
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Pelayanan - Desa Kampung Jawa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-light d-flex align-items-center min-vh-100 py-5">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-xl-9 col-lg-10">
            <div class="card border-0 shadow-lg overflow-hidden" style="border-radius: 1.5rem;">
                <div class="row g-0">
                    
                    <!-- Left Column: Branding / Info -->
                    <div class="col-lg-5 text-white d-flex flex-column justify-content-between p-4 p-md-5" 
                         style="background: linear-gradient(145deg, #092416 0%, #0f3923 50%, #165b37 100%);">
                        <div>
                            <div class="d-flex align-items-center gap-3 mb-4">
                                <img src="assets/images/logo_desa.png" alt="Logo Desa" width="40" height="50" style="height: 48px; width: auto; max-width: 48px; object-fit: contain; filter: drop-shadow(0 2px 4px rgba(0,0,0,0.3));">
                                <div>
                                    <h5 class="fw-bold mb-0 text-white font-heading">Desa Kampung Jawa</h5>
                                    <small class="text-warning">Kabupaten Pesisir Barat</small>
                                </div>
                            </div>
                            
                            <h3 class="fw-bold text-white mb-3 font-heading">Pelayanan Administrasi Digital</h3>
                            <p class="text-white-50 small mb-4">
                                Ajukan surat keterangan domisili, usaha, SKTM, dan pengantar KTP/KK secara online dengan cepat, transparan, dan terpercaya.
                            </p>
                        </div>
                        
                        <!-- Quick Credentials Helper for Evaluation -->
                        <div class="p-3 rounded-3" style="background: rgba(255, 255, 255, 0.08); border: 1px solid rgba(255, 255, 255, 0.15);">
                            <div class="small fw-bold text-warning mb-2 d-flex align-items-center gap-1">
                                <i class="bi bi-lightning-charge-fill"></i> Kredensial Demo Cepat:
                            </div>
                            <div class="d-flex flex-column gap-2">
                                <button type="button" class="btn btn-sm text-start text-white p-2 rounded d-flex justify-content-between align-items-center"
                                        style="background: rgba(255, 255, 255, 0.1); border: 1px solid rgba(255, 255, 255, 0.15);"
                                        onclick="quickFillLogin('admin@kampungjawa.com', 'admin123')">
                                    <div>
                                        <span class="badge bg-warning text-dark me-1">Admin</span>
                                        <small class="text-white-50">admin@kampungjawa.com</small>
                                    </div>
                                    <i class="bi bi-box-arrow-in-right small"></i>
                                </button>
                                
                                <button type="button" class="btn btn-sm text-start text-white p-2 rounded d-flex justify-content-between align-items-center"
                                        style="background: rgba(255, 255, 255, 0.1); border: 1px solid rgba(255, 255, 255, 0.15);"
                                        onclick="quickFillLogin('warga@kampungjawa.com', 'warga123')">
                                    <div>
                                        <span class="badge bg-info text-dark me-1">Warga</span>
                                        <small class="text-white-50">warga@kampungjawa.com</small>
                                    </div>
                                    <i class="bi bi-box-arrow-in-right small"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Right Column: Login Form -->
                    <div class="col-lg-7 p-4 p-md-5 bg-white d-flex flex-column justify-content-center">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <h3 class="fw-bold mb-1 font-heading" style="color: var(--primary-dark);">Masuk Akun</h3>
                                <p class="text-muted small mb-0">Silakan masukkan Email atau NIK Anda</p>
                            </div>
                            <a href="index.php" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                                <i class="bi bi-arrow-left"></i> Beranda
                            </a>
                        </div>
                        
                        <?php if(isset($_GET['error'])): ?>
                        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 mb-4" role="alert">
                            <i class="bi bi-exclamation-circle-fill fs-5"></i>
                            <div><?= htmlspecialchars($_GET['error']) ?></div>
                            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                        </div>
                        <?php endif; ?>
                        
                        <?php if(isset($_GET['success'])): ?>
                        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 mb-4" role="alert">
                            <i class="bi bi-check-circle-fill fs-5"></i>
                            <div><?= htmlspecialchars($_GET['success']) ?></div>
                            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                        </div>
                        <?php endif; ?>
                        
                        <form action="proses_login.php" method="POST">
                            <div class="mb-3">
                                <label class="form-label text-dark fw-semibold">Email atau NIK</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-person-fill text-muted"></i></span>
                                    <input type="text" id="loginIdentifier" name="email" class="form-control border-start-0" 
                                           placeholder="nama@email.com atau NIK (16 digit)" required autocomplete="username">
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <div class="d-flex justify-content-between align-items-center">
                                    <label class="form-label text-dark fw-semibold">Password</label>
                                </div>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-lock-fill text-muted"></i></span>
                                    <input type="password" id="loginPassword" name="password" class="form-control border-start-0 border-end-0" 
                                           placeholder="Masukkan kata sandi" required autocomplete="current-password">
                                    <button class="btn btn-outline-secondary border-start-0 toggle-password" type="button" data-target="loginPassword">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-primary-custom w-100 py-2 fs-6 fw-bold mb-3 shadow-sm">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Masuk Sekarang
                            </button>
                        </form>
                        
                        <div class="text-center pt-3 border-top">
                            <p class="text-muted small mb-0">
                                Belum memiliki akun warga? 
                                <a href="register.php" class="fw-bold text-success text-decoration-none ms-1">
                                    Daftar Akun Baru <i class="bi bi-arrow-right-short"></i>
                                </a>
                            </p>
                        </div>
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