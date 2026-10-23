<?php
require_once 'config/koneksi.php';

$slug = trim($_GET['slug'] ?? '');
if (!$slug) {
    header('Location: berita.php');
    exit();
}

$stmt = $pdo->prepare("SELECT * FROM berita WHERE slug = ? AND status = 'publish' LIMIT 1");
$stmt->execute([$slug]);
$berita = $stmt->fetch();

if (!$berita) {
    header('Location: berita.php');
    exit();
}

// Get recent other news
$stmt = $pdo->prepare("SELECT * FROM berita WHERE id != ? AND status = 'publish' ORDER BY tanggal_publish DESC LIMIT 4");
$stmt->execute([$berita['id']]);
$berita_lainnya = $stmt->fetchAll();

$pageTitle = htmlspecialchars($berita['judul']) . ' - Desa Kampung Jawa';
include 'includes/public_header.php';
include 'includes/public_navbar.php';
?>

<!-- Header Breadcrumb Banner -->
<div class="py-4 text-white position-relative" style="background: linear-gradient(135deg, #092416 0%, #0f3923 100%);">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.php" class="text-white-50 text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item"><a href="berita.php" class="text-white-50 text-decoration-none">Berita</a></li>
                <li class="breadcrumb-item active text-warning" aria-current="page"><?= htmlspecialchars(substr($berita['judul'], 0, 40)) ?>...</li>
            </ol>
        </nav>
    </div>
</div>

<div class="container py-5">
    <div class="row g-5">
        
        <!-- Main Article Content (Col 8) -->
        <div class="col-lg-8">
            <article class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
                <span class="badge bg-success px-3 py-1 rounded-pill mb-3 align-self-start">Berita Desa</span>
                <h1 class="fw-bold font-heading mb-3" style="color: var(--primary-dark); font-size: 2rem; line-height: 1.3;">
                    <?= htmlspecialchars($berita['judul']) ?>
                </h1>
                
                <div class="d-flex align-items-center gap-3 text-muted small pb-3 mb-4 border-bottom">
                    <span><i class="bi bi-calendar3 text-warning me-1"></i> <?= date('d F Y', strtotime($berita['tanggal_publish'])) ?></span>
                    <span>•</span>
                    <span><i class="bi bi-person-fill text-success me-1"></i> Oleh: <strong><?= htmlspecialchars($berita['penulis']) ?></strong></span>
                </div>
                
                <?php if($berita['gambar']): ?>
                <div class="mb-4 text-center rounded-4 overflow-hidden shadow-sm">
                    <img src="uploads/berita/<?= htmlspecialchars($berita['gambar']) ?>" 
                         alt="<?= htmlspecialchars($berita['judul']) ?>" 
                         class="img-fluid w-100" style="max-height: 450px; object-fit: cover;">
                </div>
                <?php endif; ?>
                
                <div class="article-content leading-relaxed fs-6 text-dark" style="line-height: 1.8;">
                    <?= $berita['isi'] ?>
                </div>
                
                <!-- Share Section -->
                <div class="mt-5 pt-4 border-top d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div class="fw-bold small text-muted">Bagikan berita ini:</div>
                    <div class="d-flex gap-2">
                        <a href="https://api.whatsapp.com/send?text=<?= urlencode($berita['judul'] . ' - ' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']) ?>" 
                           target="_blank" class="btn btn-sm btn-success rounded-pill px-3">
                            <i class="bi bi-whatsapp me-1"></i> WhatsApp
                        </a>
                        <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode($_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']) ?>" 
                           target="_blank" class="btn btn-sm btn-primary rounded-pill px-3">
                            <i class="bi bi-facebook me-1"></i> Facebook
                        </a>
                    </div>
                </div>
            </article>
        </div>
        
        <!-- Sidebar Other News (Col 4) -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
                <h5 class="fw-bold font-heading mb-3 pb-2 border-bottom" style="color: var(--primary-dark);">
                    <i class="bi bi-newspaper text-warning me-2"></i> Berita Lainnya
                </h5>
                
                <div class="d-flex flex-column gap-3">
                    <?php foreach($berita_lainnya as $bl): ?>
                    <div class="d-flex gap-3 align-items-center">
                        <img src="uploads/berita/<?= htmlspecialchars($bl['gambar'] ?: 'berita_1.jpg') ?>" 
                             alt="<?= htmlspecialchars($bl['judul']) ?>" 
                             class="rounded-3 shadow-sm" style="width: 75px; height: 60px; object-fit: cover;">
                        <div>
                            <small class="text-muted d-block" style="font-size: 0.75rem;">
                                <i class="bi bi-calendar3"></i> <?= date('d M Y', strtotime($bl['tanggal_publish'])) ?>
                            </small>
                            <h6 class="fw-bold mb-0" style="font-size: 0.88rem; line-height: 1.3;">
                                <a href="detail_berita.php?slug=<?= $bl['slug'] ?>" class="text-dark text-decoration-none">
                                    <?= htmlspecialchars(substr($bl['judul'], 0, 50)) ?>...
                                </a>
                            </h6>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <!-- Quick Letter Request Box -->
            <div class="card border-0 shadow-sm rounded-4 p-4 text-center text-white" 
                 style="background: linear-gradient(135deg, #092416 0%, #0f3923 100%);">
                <div class="stat-card-icon accent mx-auto mb-3" style="width: 55px; height: 55px; font-size: 1.5rem;">
                    <i class="bi bi-file-earmark-plus-fill"></i>
                </div>
                <h5 class="fw-bold font-heading text-white mb-2">Butuh Surat Keterangan?</h5>
                <p class="text-white-50 small mb-3">Ajukan langsung secara online tanpa perlu antre di balai pekon.</p>
                <a href="login.php" class="btn btn-accent btn-sm rounded-pill w-100 py-2">
                    Ajukan Sekarang
                </a>
            </div>
        </div>
        
    </div>
</div>

<?php include 'includes/public_footer.php'; ?>