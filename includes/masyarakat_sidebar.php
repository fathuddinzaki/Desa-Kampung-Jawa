<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<div class="sidebar d-flex flex-column justify-content-between">
    <div>
        <!-- Sidebar Header -->
        <div class="sidebar-header">
            <img src="../assets/images/logo_desa.png" alt="Logo Desa" width="36" height="44" style="height: 40px; width: auto; max-width: 44px; object-fit: contain;">
            <div>
                <h5 class="fw-bold font-heading text-white mb-0">Panel Warga</h5>
                <small class="text-warning">Desa Kampung Jawa</small>
            </div>
        </div>
        
        <!-- User Info Mini Card -->
        <div class="sidebar-user">
            <div class="sidebar-user-avatar">
                <?= strtoupper(substr($_SESSION['nama_lengkap'] ?? 'W', 0, 1)) ?>
            </div>
            <div class="overflow-hidden">
                <h6 class="fw-bold mb-0 text-white text-truncate font-heading" style="font-size: 0.9rem;">
                    <?= htmlspecialchars($_SESSION['nama_lengkap'] ?? 'Warga') ?>
                </h6>
                <small class="text-white-50 d-block" style="font-size: 0.72rem;">NIK: <?= htmlspecialchars($_SESSION['nik'] ?? '-') ?></small>
            </div>
        </div>
        
        <!-- Sidebar Menu Navigation -->
        <ul class="sidebar-menu mt-3">
            <li>
                <a href="dashboard.php" class="<?= $current_page == 'dashboard.php' ? 'active' : '' ?>">
                    <i class="bi bi-grid-1x2-fill"></i> Dashboard
                </a>
            </li>
            <li>
                <a href="ajukan_surat.php" class="<?= in_array($current_page, ['ajukan_surat.php', 'surat_domisili.php', 'surat_ktp_kk.php', 'surat_usaha.php', 'surat_tidak_mampu.php']) ? 'active' : '' ?>">
                    <i class="bi bi-file-earmark-plus-fill"></i> Ajukan Surat
                </a>
            </li>
            <li>
                <a href="riwayat.php" class="<?= in_array($current_page, ['riwayat.php', 'detail_permohonan.php']) ? 'active' : '' ?>">
                    <i class="bi bi-clock-history"></i> Riwayat Permohonan
                </a>
            </li>
            <li>
                <a href="profil.php" class="<?= $current_page == 'profil.php' ? 'active' : '' ?>">
                    <i class="bi bi-person-circle"></i> Profil Saya
                </a>
            </li>
        </ul>
    </div>
    
    <!-- Footer Links -->
    <div class="p-3 border-top border-white border-opacity-10">
        <a href="../index.php" class="btn btn-outline-light btn-sm w-100 mb-2 rounded-pill d-flex align-items-center justify-content-center gap-1">
            <i class="bi bi-globe"></i> Halaman Publik
        </a>
        <a href="logout.php" class="btn btn-danger btn-sm w-100 rounded-pill d-flex align-items-center justify-content-center gap-1">
            <i class="bi bi-box-arrow-right"></i> Keluar
        </a>
    </div>
</div>