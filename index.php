<?php
require_once 'config/koneksi.php';

$pageTitle = 'Desa Kampung Jawa - Sistem Informasi Pelayanan Administrasi Surat Online';
include 'includes/public_header.php';
include 'includes/public_navbar.php';

// Quick Tracking Handler (if search submitted)
$trackResult = null;
$trackQuery = '';
if (isset($_GET['track']) && !empty(trim($_GET['track']))) {
    $trackQuery = trim($_GET['track']);
    $stmt = $pdo->prepare("SELECT p.*, js.nama as jenis_surat_nama, js.kode as jenis_surat_kode, 
                                  u.nama_lengkap, u.nik, st.no_surat, st.tanggal_terbit
                           FROM permohonan p
                           JOIN jenis_surat js ON p.jenis_surat_id = js.id
                           JOIN users u ON p.user_id = u.id
                           LEFT JOIN surat_terbit st ON st.permohonan_id = p.id
                           WHERE p.no_permohonan = ? OR u.nik = ?
                           ORDER BY p.id DESC LIMIT 1");
    $stmt->execute([$trackQuery, $trackQuery]);
    $trackResult = $stmt->fetch();
}

// Get Statistics
$totalPenduduk = 2345;
$totalSuratSelesai = $pdo->query("SELECT COUNT(*) FROM permohonan WHERE status = 'Selesai'")->fetchColumn();
$totalBerita = $pdo->query("SELECT COUNT(*) FROM berita WHERE status = 'publish'")->fetchColumn();

// Get latest berita
$stmt = $pdo->query("SELECT * FROM berita WHERE status = 'publish' ORDER BY tanggal_publish DESC LIMIT 3");
$berita_terbaru = $stmt->fetchAll();

// Get latest pengumuman
$stmt = $pdo->query("SELECT * FROM pengumuman WHERE status = 'aktif' ORDER BY tanggal DESC LIMIT 3");
$pengumuman_terbaru = $stmt->fetchAll();

// Get latest galeri
$stmt = $pdo->query("SELECT * FROM galeri ORDER BY tanggal DESC LIMIT 6");
$galeri_terbaru = $stmt->fetchAll();

// Get jenis surat
$stmt = $pdo->query("SELECT * FROM jenis_surat ORDER BY id ASC");
$jenis_surat = $stmt->fetchAll();

// Status badge helper
function getTrackingBadge($status) {
    $badge = [
        'Menunggu Verifikasi' => 'badge-menunggu',
        'Diproses' => 'badge-diproses',
        'Disetujui' => 'badge-disetujui',
        'Ditolak' => 'badge-ditolak',
        'Selesai' => 'badge-selesai'
    ];
    return $badge[$status] ?? 'bg-secondary';
}
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container position-relative" style="z-index: 2;">
        <div class="row align-items-center g-5">
            
            <!-- Left Hero Content -->
            <div class="col-lg-7 text-center text-lg-start animate-fade-in">
                <div class="hero-badge">
                    <i class="bi bi-patch-check-fill"></i> Layanan Administrasi Mandiri 24/7
                </div>
                <h1 class="hero-title">
                    Sistem Pelayanan <span>Administrasi Desa</span> Kampung Jawa
                </h1>
                <p class="hero-subtitle">
                    Kini mengurus surat keterangan domisili, usaha, SKTM, dan pengantar KTP/KK 
                    lebih mudah, cepat, dan transparan dari mana saja tanpa perlu mengantre.
                </p>
                <div class="d-flex flex-wrap gap-3 justify-content-center justify-content-lg-start mb-4">
                    <a href="login.php" class="btn btn-accent btn-lg px-4 py-3 shadow">
                        <i class="bi bi-file-earmark-plus-fill"></i> Ajukan Surat Sekarang
                    </a>
                    <a href="#layanan" class="btn btn-outline-light btn-lg px-4 py-3">
                        <i class="bi bi-grid-fill"></i> Lihat Jenis Layanan
                    </a>
                </div>
                
                <!-- Micro Stats Pill -->
                <div class="d-flex gap-4 justify-content-center justify-content-lg-start pt-2 border-top border-white border-opacity-10">
                    <div>
                        <div class="fs-4 fw-bold font-heading text-warning"><?= number_format($totalPenduduk, 0, ',', '.') ?></div>
                        <small class="text-white-50">Jiwa Penduduk</small>
                    </div>
                    <div class="border-start border-white border-opacity-10 ps-4">
                        <div class="fs-4 fw-bold font-heading text-warning">4</div>
                        <small class="text-white-50">Layanan Surat</small>
                    </div>
                    <div class="border-start border-white border-opacity-10 ps-4">
                        <div class="fs-4 fw-bold font-heading text-warning">100%</div>
                        <small class="text-white-50">Online & Gratis</small>
                    </div>
                </div>
            </div>
            
            <!-- Right Hero: Live Tracking Widget -->
            <div class="col-lg-5 animate-fade-in">
                <div class="tracking-card">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <div class="p-2 rounded-circle bg-success bg-opacity-10 text-success">
                            <i class="bi bi-search fs-5"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-0">Lacak Status Surat</h5>
                            <small class="text-muted">Cek progres permohonan secara real-time</small>
                        </div>
                    </div>
                    
                    <form method="GET" action="index.php#lacak">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Nomor Permohonan atau NIK Pemohon</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-upc-scan"></i></span>
                                <input type="text" name="track" class="form-control" 
                                       placeholder="Contoh: PRM-2026-0001" 
                                       value="<?= htmlspecialchars($trackQuery) ?>" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary-custom w-100 py-2">
                            <i class="bi bi-search"></i> Cek Status Sekarang
                        </button>
                    </form>
                    
                    <!-- Quick demo sample tracking links -->
                    <div class="mt-3 pt-3 border-top">
                        <small class="text-muted d-block mb-1">Coba contoh tracking:</small>
                        <div class="d-flex flex-wrap gap-1">
                            <a href="index.php?track=PRM-2026-0001#lacak" class="badge bg-light text-dark text-decoration-none border">PRM-2026-0001 (Selesai)</a>
                            <a href="index.php?track=PRM-2026-0005#lacak" class="badge bg-light text-dark text-decoration-none border">PRM-2026-0005 (Menunggu)</a>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</section>

<!-- Tracking Result Section (Anchor) -->
<?php if(isset($_GET['track'])): ?>
<section id="lacak" class="py-5 bg-white border-bottom">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow-lg p-4 rounded-4" style="border-left: 6px solid var(--primary) !important;">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="fw-bold mb-0 text-dark font-heading">Hasil Pelacakan Surat</h4>
                        <a href="index.php" class="btn btn-sm btn-outline-secondary rounded-pill">Tutup</a>
                    </div>
                    
                    <?php if($trackResult): ?>
                    <div class="alert bg-light border p-3 rounded-3 mb-4">
                        <div class="row g-3">
                            <div class="col-sm-6">
                                <small class="text-muted d-block">Nomor Permohonan:</small>
                                <strong class="fs-6 text-primary"><?= htmlspecialchars($trackResult['no_permohonan']) ?></strong>
                            </div>
                            <div class="col-sm-6 text-sm-end">
                                <small class="text-muted d-block">Status Terkini:</small>
                                <span class="badge <?= getTrackingBadge($trackResult['status']) ?> fs-6 px-3 py-1">
                                    <?= htmlspecialchars($trackResult['status']) ?>
                                </span>
                            </div>
                            <div class="col-sm-6">
                                <small class="text-muted d-block">Nama Pemohon:</small>
                                <strong><?= htmlspecialchars($trackResult['nama_lengkap']) ?></strong>
                            </div>
                            <div class="col-sm-6 text-sm-end">
                                <small class="text-muted d-block">Jenis Surat:</small>
                                <strong><?= htmlspecialchars($trackResult['jenis_surat_nama']) ?></strong>
                            </div>
                            <div class="col-sm-6">
                                <small class="text-muted d-block">Tanggal Pengajuan:</small>
                                <span><?= date('d F Y', strtotime($trackResult['tanggal_pengajuan'])) ?></span>
                            </div>
                            <?php if($trackResult['no_surat']): ?>
                            <div class="col-sm-6 text-sm-end">
                                <small class="text-muted d-block">Nomor Surat Resmi:</small>
                                <span class="text-success fw-bold"><?= htmlspecialchars($trackResult['no_surat']) ?></span>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <?php if($trackResult['status'] == 'Selesai'): ?>
                    <div class="p-3 bg-success bg-opacity-10 border border-success border-opacity-25 rounded-3 text-center">
                        <i class="bi bi-check-circle-fill text-success fs-3 mb-2 d-block"></i>
                        <h6 class="fw-bold text-success">Surat Telah Selesai Diterbitkan!</h6>
                        <p class="small text-muted mb-3">Dokumen resmi ber-QR Code telah ditandatangani oleh Kepala Desa dan siap diunduh.</p>
                        <a href="cetak_surat.php?id=<?= $trackResult['id'] ?>" class="btn btn-success px-4 rounded-pill">
                            <i class="bi bi-printer-fill me-1"></i> Buka & Cetak Surat
                        </a>
                    </div>
                    <?php elseif($trackResult['status'] == 'Ditolak'): ?>
                    <div class="p-3 bg-danger bg-opacity-10 border border-danger border-opacity-25 rounded-3">
                        <h6 class="fw-bold text-danger"><i class="bi bi-x-circle-fill"></i> Permohonan Ditolak</h6>
                        <p class="small text-dark mb-0"><strong>Alasan:</strong> <?= htmlspecialchars($trackResult['alasan_penolakan']) ?></p>
                    </div>
                    <?php else: ?>
                    <div class="p-3 bg-warning bg-opacity-10 border border-warning border-opacity-25 rounded-3 text-center">
                        <div class="spinner-border spinner-border-sm text-warning mb-2" role="status"></div>
                        <h6 class="fw-bold text-dark">Permohonan Sedang Diproses</h6>
                        <p class="small text-muted mb-0">Petugas pekon sedang memverifikasi kelengkapan berkas Anda. Silakan cek berkala.</p>
                    </div>
                    <?php endif; ?>
                    
                    <?php else: ?>
                    <div class="text-center py-4">
                        <i class="bi bi-search text-muted fs-1 mb-2 d-block"></i>
                        <h6 class="fw-bold">Data Permohonan Tidak Ditemukan</h6>
                        <p class="text-muted small mb-0">Pastikan nomor permohonan atau NIK yang Anda masukkan sudah benar.</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Layanan Surat Grid -->
<section id="layanan" class="py-5" style="background-color: #f8fafc;">
    <div class="container py-4">
        <div class="section-header">
            <span class="section-tag">Pelayanan Administrasi</span>
            <h2 class="section-title">Layanan Surat Online</h2>
            <p class="section-desc">Pilih jenis permohonan surat administrasi kependudukan yang Anda butuhkan dengan persyaratan yang mudah dan jelas.</p>
        </div>
        
        <div class="row g-4">
            <?php
            $icons = [
                1 => 'bi-house-check-fill',
                2 => 'bi-person-vcard-fill',
                3 => 'bi-shop-window',
                4 => 'bi-heart-pulse-fill'
            ];
            $badges = [
                1 => 'Domisili',
                2 => 'Kependudukan',
                3 => 'Legalitas Usaha',
                4 => 'Bansos / Pendidikan'
            ];
            foreach($jenis_surat as $js):
                $iconClass = $icons[$js['id']] ?? 'bi-file-text-fill';
                $badgeText = $badges[$js['id']] ?? 'Umum';
            ?>
            <div class="col-lg-3 col-md-6">
                <div class="service-card h-100 d-flex flex-column justify-content-between">
                    <div>
                        <div class="service-icon-wrapper">
                            <i class="bi <?= $iconClass ?>"></i>
                        </div>
                        <span class="badge bg-light text-success border mb-2 px-3 py-1 rounded-pill small"><?= $badgeText ?></span>
                        <h5 class="fw-bold mb-2 font-heading" style="color: var(--primary-dark);"><?= htmlspecialchars($js['nama']) ?></h5>
                        <p class="text-muted small mb-4">
                            <?= htmlspecialchars($js['deskripsi']) ?>
                        </p>
                    </div>
                    
                    <div>
                        <a href="login.php" class="btn btn-outline-custom w-100 py-2 btn-sm rounded-pill">
                            <i class="bi bi-pencil-square"></i> Ajukan Surat
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 4 Langkah Alur Pengajuan -->
<section class="py-5 bg-white border-top border-bottom">
    <div class="container py-4">
        <div class="section-header">
            <span class="section-tag">Mudah & Cepat</span>
            <h2 class="section-title">Alur Pengajuan Surat</h2>
            <p class="section-desc">Hanya 4 langkah mudah untuk memperoleh surat keterangan resmi dari Kantor Pekon Kampung Jawa.</p>
        </div>
        
        <div class="row g-4 text-center">
            <div class="col-lg-3 col-sm-6">
                <div class="p-4 rounded-4 bg-light h-100 border card-hover-lift">
                    <div class="stat-card-icon primary mx-auto mb-3" style="width: 60px; height: 60px;">
                        <span class="fw-bold fs-4">1</span>
                    </div>
                    <h5 class="fw-bold mb-2 font-heading">Daftar / Masuk</h5>
                    <p class="text-muted small mb-0">Buat akun warga dengan NIK atau masuk menggunakan akun terdaftar Anda.</p>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6">
                <div class="p-4 rounded-4 bg-light h-100 border card-hover-lift">
                    <div class="stat-card-icon accent mx-auto mb-3" style="width: 60px; height: 60px;">
                        <span class="fw-bold fs-4">2</span>
                    </div>
                    <h5 class="fw-bold mb-2 font-heading">Isi Formulir</h5>
                    <p class="text-muted small mb-0">Pilih jenis surat, lengkapi data permohonan, dan unggah foto/dokumen pendukung.</p>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6">
                <div class="p-4 rounded-4 bg-light h-100 border card-hover-lift">
                    <div class="stat-card-icon blue mx-auto mb-3" style="width: 60px; height: 60px;">
                        <span class="fw-bold fs-4">3</span>
                    </div>
                    <h5 class="fw-bold mb-2 font-heading">Verifikasi Petugas</h5>
                    <p class="text-muted small mb-0">Aparatur pekon memverifikasi data dan Kepala Desa menandatangani secara digital.</p>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6">
                <div class="p-4 rounded-4 bg-light h-100 border card-hover-lift">
                    <div class="stat-card-icon green mx-auto mb-3" style="width: 60px; height: 60px;">
                        <span class="fw-bold fs-4">4</span>
                    </div>
                    <h5 class="fw-bold mb-2 font-heading">Cetak Surat Resmi</h5>
                    <p class="text-muted small mb-0">Surat resmi ber-QR Code siap diunduh dan dicetak mandiri langsung dari dashboard Anda.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Berita Terkini & Pengumuman Section -->
<section class="py-5" style="background-color: #f8fafc;">
    <div class="container py-4">
        <div class="row g-5">
            
            <!-- Berita (Col 8) -->
            <div class="col-lg-8">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <span class="section-tag mb-1">Informasi Desa</span>
                        <h3 class="fw-bold font-heading mb-0" style="color: var(--primary-dark);">Kabar & Berita Terkini</h3>
                    </div>
                    <a href="berita.php" class="btn btn-outline-custom btn-sm rounded-pill">
                        Lihat Semua <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
                
                <div class="row g-4">
                    <?php foreach($berita_terbaru as $b): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 border-0 shadow-sm card-hover-lift">
                            <img src="uploads/berita/<?= htmlspecialchars($b['gambar'] ?: 'berita_1.jpg') ?>" 
                                 class="card-img-top" alt="<?= htmlspecialchars($b['judul']) ?>" 
                                 style="height: 180px; object-fit: cover;">
                            <div class="card-body p-3 d-flex flex-column justify-content-between">
                                <div>
                                    <div class="text-muted small mb-2 d-flex align-items-center gap-2" style="font-size: 0.78rem;">
                                        <span><i class="bi bi-calendar3 text-warning"></i> <?= date('d M Y', strtotime($b['tanggal_publish'])) ?></span>
                                        <span>•</span>
                                        <span><i class="bi bi-person"></i> <?= htmlspecialchars(substr($b['penulis'], 0, 15)) ?></span>
                                    </div>
                                    <h6 class="card-title fw-bold mb-2" style="font-size: 0.95rem; line-height: 1.4;">
                                        <a href="detail_berita.php?slug=<?= $b['slug'] ?>" class="text-dark text-decoration-none">
                                            <?= htmlspecialchars(substr($b['judul'], 0, 65)) ?>...
                                        </a>
                                    </h6>
                                    <p class="card-text text-muted small mb-3" style="font-size: 0.85rem;">
                                        <?= substr(strip_tags($b['isi']), 0, 80) ?>...
                                    </p>
                                </div>
                                <a href="detail_berita.php?slug=<?= $b['slug'] ?>" class="text-success fw-bold small text-decoration-none d-flex align-items-center gap-1">
                                    Baca Selengkapnya <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <!-- Pengumuman (Col 4) -->
            <div class="col-lg-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <span class="section-tag mb-1">Agenda & Informasi</span>
                        <h3 class="fw-bold font-heading mb-0" style="color: var(--primary-dark);">Pengumuman</h3>
                    </div>
                    <a href="pengumuman.php" class="btn btn-outline-custom btn-sm rounded-pill">
                        Semua <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
                
                <div class="d-flex flex-column gap-3">
                    <?php foreach($pengumuman_terbaru as $p): ?>
                    <div class="card border-0 shadow-sm p-3 card-hover-lift" style="border-left: 4px solid var(--accent) !important;">
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <span class="badge bg-warning text-dark px-2 py-1 small"><i class="bi bi-megaphone-fill"></i> Warga</span>
                            <small class="text-muted"><?= date('d M Y', strtotime($p['tanggal'])) ?></small>
                        </div>
                        <h6 class="fw-bold mb-2 text-dark" style="font-size: 0.95rem;"><?= htmlspecialchars($p['judul']) ?></h6>
                        <p class="text-muted small mb-0" style="font-size: 0.83rem;">
                            <?= substr(strip_tags($p['isi']), 0, 110) ?>...
                        </p>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
        </div>
    </div>
</section>

<!-- Sambutan Kepala Desa -->
<section class="py-5 bg-white">
    <div class="container py-4">
        <div class="card border-0 shadow-lg overflow-hidden rounded-4" style="background: linear-gradient(135deg, #092416 0%, #0f3923 100%);">
            <div class="row g-0 align-items-center">
                <div class="col-lg-4 text-center p-4 p-md-5">
                    <div class="position-relative d-inline-block">
                        <img src="uploads/galeri/kepala_pekon.jpeg" alt="Kepala Pekon" class="rounded-circle p-1 bg-warning shadow" style="width: 150px; height: 150px; object-fit: cover; object-position: top;">
                        <span class="badge bg-warning text-dark position-absolute bottom-0 start-50 translate-middle-x px-3 py-1 rounded-pill shadow">
                            Kepala Pekon
                        </span>
                    </div>
                    <h5 class="text-white fw-bold mt-3 mb-0 font-heading">Rudi Yanto</h5>
                    <small class="text-white-50">Kepala Pekon Kampung Jawa</small>
                </div>
                
                <div class="col-lg-8 p-4 p-md-5 text-white">
                    <span class="badge bg-white bg-opacity-15 text-warning mb-2 px-3 py-1 rounded-pill">Sambutan Kepala Desa</span>
                    <h3 class="fw-bold mb-3 font-heading text-white">Mewujudkan Desa Mandiri, Berdaya Saing, dan Berbudaya</h3>
                    <p class="text-white-50 mb-4" style="line-height: 1.7;">
                        "Selamat datang di portal resmi Sistem Informasi Pelayanan Administrasi Pekon Kampung Jawa. Inovasi digital ini merupakan komitmen nyata kami dalam menghadirkan pelayanan publik yang prima, cepat, akuntabel, dan bebas pungli bagi seluruh masyarakat. Kami mengajak seluruh warga untuk bersama-sama membangun desa kita tercinta menuju masa depan yang lebih sejahtera."
                    </p>
                    <div class="d-flex gap-3">
                        <a href="profil_desa.php" class="btn btn-accent rounded-pill px-4">
                            <i class="bi bi-info-circle"></i> Baca Profil Lengkap
                        </a>
                        <a href="layanan.php" class="btn btn-outline-light rounded-pill px-4">
                            <i class="bi bi-file-earmark-text"></i> Panduan Layanan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Galeri Desa -->
<section class="py-5" style="background-color: #f8fafc;">
    <div class="container py-4">
        <div class="section-header">
            <span class="section-tag">Dokumentasi Desa</span>
            <h2 class="section-title">Galeri Kegiatan & Potensi Desa</h2>
            <p class="section-desc">Dokumentasi aktivitas pemerintahan, keindahan panorama bahari Pesisir Barat, dan kegiatan masyarakat Pekon Kampung Jawa.</p>
        </div>
        
        <div class="row g-3">
            <?php foreach($galeri_terbaru as $g): ?>
            <div class="col-lg-4 col-md-6">
                <div class="card border-0 shadow-sm overflow-hidden h-100 card-hover-lift position-relative group">
                    <img src="uploads/galeri/<?= htmlspecialchars($g['gambar']) ?>" 
                         class="card-img-top" alt="<?= htmlspecialchars($g['judul']) ?>" 
                         style="height: 220px; object-fit: cover;">
                    <div class="card-body p-3">
                        <div class="small text-muted mb-1"><i class="bi bi-calendar-event"></i> <?= date('d M Y', strtotime($g['tanggal'])) ?></div>
                        <h6 class="card-title fw-bold text-dark mb-1"><?= htmlspecialchars($g['judul']) ?></h6>
                        <p class="card-text text-muted small mb-0"><?= htmlspecialchars($g['keterangan']) ?></p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <div class="text-center mt-4 pt-2">
            <a href="galeri.php" class="btn btn-outline-custom rounded-pill px-4">
                <i class="bi bi-images me-1"></i> Buka Galeri Lengkap
            </a>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="py-5 bg-white border-top">
    <div class="container py-4">
        <div class="section-header">
            <span class="section-tag">Pertanyaan Umum</span>
            <h2 class="section-title">Frequently Asked Questions (FAQ)</h2>
            <p class="section-desc">Jawaban atas pertanyaan yang sering diajukan mengenai pelayanan administrasi surat di Desa Kampung Jawa.</p>
        </div>
        
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="accordion shadow-sm rounded-4 overflow-hidden" id="faqAccordion">
                    
                    <div class="accordion-item border-0 border-bottom">
                        <h2 class="accordion-header">
                            <button class="accordion-button fw-bold font-heading" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                Berapa lama proses verifikasi dan penerbitan surat online?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-muted small">
                                Pada hari dan jam kerja operasional (Senin - Jumat, 08.00 - 15.00 WIB), proses verifikasi hingga penerbitan surat rata-rata membutuhkan waktu 15 - 60 menit setelah berkas persyaratan dinyatakan lengkap dan valid.
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item border-0 border-bottom">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-bold font-heading" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                Apakah surat online yang diterbitkan memiliki kekuatan hukum resmi?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-muted small">
                                Ya, seluruh surat yang diterbitkan melalui sistem ini telah dilengkapi dengan Nomor Surat Dinas Resmi Pemerintahan Pekon Kampung Jawa, stempel resmi, tanda tangan Kepala Desa, dan QR Code Verifikasi Keaslian Dokumen yang dapat dipindai oleh pihak instansi terkait (bank, universitas, dinas, dll).
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item border-0 border-bottom">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-bold font-heading" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                Apakah ada biaya untuk pengajuan surat administrasi ini?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-muted small">
                                Seluruh pelayanan pengajuan surat administrasi di Pekon Kampung Jawa adalah <strong>100% GRATIS</strong> dan bebas dari pungutan liar (pungli) dalam bentuk apa pun.
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item border-0">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-bold font-heading" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                Dokumen apa saja yang wajib diunggah saat mengajukan surat?
                            </button>
                        </h2>
                        <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-muted small">
                                Dokumen wajib mencakup foto/scan KTP elektronik dan Kartu Keluarga (KK). Untuk surat usaha, disarankan melampirkan foto tempat usaha, dan untuk SKTM melampirkan bukti pendukung penghasilan. Format yang diterima: PDF, JPG, atau PNG dengan ukuran maksimal 5MB.
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/public_footer.php'; ?>