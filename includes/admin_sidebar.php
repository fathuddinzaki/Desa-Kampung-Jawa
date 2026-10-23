<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<div class="sidebar d-flex flex-column justify-content-between">
    <div>
        <!-- Sidebar Header -->
        <div class="sidebar-header">
            <img src="../assets/images/logo_desa.png" alt="Logo Desa" width="36" height="44" style="height: 40px; width: auto; max-width: 44px; object-fit: contain;">
            <div>
                <h5 class="fw-bold font-heading text-white mb-0">Admin Panel</h5>
                <small class="text-warning">Pekon Kampung Jawa</small>
            </div>
        </div>
        
        <!-- User Info Mini Card -->
        <div class="sidebar-user">
            <div class="sidebar-user-avatar" style="background: var(--accent); color: #000;">
                <i class="bi bi-shield-lock-fill"></i>
            </div>
            <div class="overflow-hidden">
                <h6 class="fw-bold mb-0 text-white text-truncate font-heading" style="font-size: 0.9rem;">
                    <?= htmlspecialchars($_SESSION['nama_lengkap'] ?? 'Administrator') ?>
                </h6>
                <small class="text-white-50 d-block" style="font-size: 0.72rem;">Role: Administrator Desa</small>
            </div>
        </div>
        
        <!-- Sidebar Menu Navigation -->
        <ul class="sidebar-menu mt-3">
            <li>
                <a href="dashboard.php" class="<?= $current_page == 'dashboard.php' ? 'active' : '' ?>">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
            </li>
            
            <li class="mt-2 px-3 text-white-50 small fw-bold text-uppercase" style="font-size: 0.68rem; letter-spacing: 0.5px;">
                Layanan Surat
            </li>
            <li>
                <a href="permohonan.php" class="<?= in_array($current_page, ['permohonan.php', 'permohonan_detail.php', 'permohonan_verifikasi.php', 'permohonan_terbit.php']) ? 'active' : '' ?>">
                    <i class="bi bi-inbox-fill"></i> Permohonan Masuk
                </a>
            </li>
            <li>
                <a href="arsip_surat.php" class="<?= $current_page == 'arsip_surat.php' ? 'active' : '' ?>">
                    <i class="bi bi-archive-fill"></i> Arsip Surat Terbit
                </a>
            </li>
            <li>
                <a href="jenis_surat.php" class="<?= in_array($current_page, ['jenis_surat.php', 'jenis_surat_create.php', 'jenis_surat_edit.php']) ? 'active' : '' ?>">
                    <i class="bi bi-file-earmark-ruled-fill"></i> Jenis Surat
                </a>
            </li>
            <li>
                <a href="laporan.php" class="<?= $current_page == 'laporan.php' ? 'active' : '' ?>">
                    <i class="bi bi-bar-chart-line-fill"></i> Laporan & Statistik
                </a>
            </li>
            
            <li class="mt-2 px-3 text-white-50 small fw-bold text-uppercase" style="font-size: 0.68rem; letter-spacing: 0.5px;">
                Master Data & Konten
            </li>
            <li>
                <a href="data_penduduk.php" class="<?= in_array($current_page, ['data_penduduk.php', 'penduduk_create.php', 'penduduk_edit.php']) ? 'active' : '' ?>">
                    <i class="bi bi-people-fill"></i> Data Penduduk
                </a>
            </li>
            <li>
                <a href="berita.php" class="<?= in_array($current_page, ['berita.php', 'berita_create.php', 'berita_edit.php']) ? 'active' : '' ?>">
                    <i class="bi bi-newspaper"></i> Berita Desa
                </a>
            </li>
            <li>
                <a href="pengumuman.php" class="<?= in_array($current_page, ['pengumuman.php', 'pengumuman_create.php', 'pengumuman_edit.php']) ? 'active' : '' ?>">
                    <i class="bi bi-megaphone-fill"></i> Pengumuman
                </a>
            </li>
            <li>
                <a href="galeri.php" class="<?= in_array($current_page, ['galeri.php', 'galeri_create.php', 'galeri_edit.php']) ? 'active' : '' ?>">
                    <i class="bi bi-images"></i> Galeri Foto
                </a>
            </li>
            
            <li class="mt-2 px-3 text-white-50 small fw-bold text-uppercase" style="font-size: 0.68rem; letter-spacing: 0.5px;">
                Pengaturan
            </li>
            <li>
                <a href="profil_desa.php" class="<?= $current_page == 'profil_desa.php' ? 'active' : '' ?>">
                    <i class="bi bi-building"></i> Profil Desa
                </a>
            </li>
            <li>
                <a href="profil.php" class="<?= $current_page == 'profil.php' ? 'active' : '' ?>">
                    <i class="bi bi-person-gear"></i> Akun Admin
                </a>
            </li>
        </ul>
    </div>
    
    <!-- Footer Links -->
    <div class="p-3 border-top border-white border-opacity-10">
        <a href="../index.php" class="btn btn-outline-light btn-sm w-100 mb-2 rounded-pill d-flex align-items-center justify-content-center gap-1" target="_blank">
            <i class="bi bi-globe"></i> Lihat Website
        </a>
        <a href="logout.php" class="btn btn-danger btn-sm w-100 rounded-pill d-flex align-items-center justify-content-center gap-1">
            <i class="bi bi-box-arrow-right"></i> Keluar
        </a>
    </div>
</div>