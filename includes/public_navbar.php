<?php
// includes/public_navbar.php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!-- Main Navbar -->
<nav class="navbar navbar-expand-lg navbar-custom sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-3" href="index.php">
            <img src="assets/images/logo_desa.png" alt="Logo Desa Kampung Jawa" width="42" height="50" style="height: 46px; width: auto; max-width: 48px; object-fit: contain;">
            <div>
                <span class="d-block fw-bold text-white font-heading" style="font-size: 1.18rem; line-height: 1.15;">Desa Kampung Jawa</span>
                <small class="text-warning fw-semibold d-block" style="font-size: 0.72rem; letter-spacing: 0.2px; line-height: 1.2;">Kec. Pesisir Tengah, Kab. Pesisir Barat, Provinsi Lampung</small>
            </div>
        </a>
        
        <button class="navbar-toggler border-0 text-white shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#publicNav" aria-controls="publicNav" aria-expanded="false" aria-label="Toggle navigation">
            <i class="bi bi-list fs-1 text-white"></i>
        </button>
        
        <div class="collapse navbar-collapse" id="publicNav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-1 mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?= $current_page == 'index.php' ? 'active' : '' ?>" href="index.php">
                        <i class="bi bi-house-door me-1 d-lg-none"></i> Beranda
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $current_page == 'profil_desa.php' ? 'active' : '' ?>" href="profil_desa.php">
                        <i class="bi bi-building me-1 d-lg-none"></i> Profil Desa
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $current_page == 'layanan.php' ? 'active' : '' ?>" href="layanan.php">
                        <i class="bi bi-file-earmark-text me-1 d-lg-none"></i> Layanan Surat
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $current_page == 'berita.php' || $current_page == 'detail_berita.php' ? 'active' : '' ?>" href="berita.php">
                        <i class="bi bi-newspaper me-1 d-lg-none"></i> Berita
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $current_page == 'pengumuman.php' ? 'active' : '' ?>" href="pengumuman.php">
                        <i class="bi bi-megaphone me-1 d-lg-none"></i> Pengumuman
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $current_page == 'galeri.php' ? 'active' : '' ?>" href="galeri.php">
                        <i class="bi bi-images me-1 d-lg-none"></i> Galeri
                    </a>
                </li>
                
                <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <?php if($_SESSION['role'] == 'admin'): ?>
                            <a href="admin/dashboard.php" class="btn btn-accent btn-sm px-3 rounded-pill">
                                <i class="bi bi-speedometer2"></i> Dashboard Admin
                            </a>
                        <?php else: ?>
                            <a href="masyarakat/dashboard.php" class="btn btn-accent btn-sm px-3 rounded-pill">
                                <i class="bi bi-grid-fill"></i> Panel Warga
                            </a>
                        <?php endif; ?>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-accent btn-sm px-3 rounded-pill">
                            <i class="bi bi-box-arrow-in-right"></i> Masuk / Daftar
                        </a>
                    <?php endif; ?>
                </li>
            </ul>
        </div>
    </div>
</nav>
