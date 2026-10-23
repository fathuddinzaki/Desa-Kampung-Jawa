<?php
require_once 'config/koneksi.php';

$pageTitle = 'Berita & Informasi - Desa Kampung Jawa';
include 'includes/public_header.php';
include 'includes/public_navbar.php';

$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$limit = 6;
$offset = ($page - 1) * $limit;
$search = trim($_GET['search'] ?? '');

// Build query
$where = "status = 'publish'";
$params = [];

if ($search) {
    $where .= " AND (judul LIKE ? OR isi LIKE ? OR penulis LIKE ?)";
    $params = ["%$search%", "%$search%", "%$search%"];
}

// Count total
$countStmt = $pdo->prepare("SELECT COUNT(*) FROM berita WHERE $where");
$countStmt->execute($params);
$total_records = $countStmt->fetchColumn();
$total_pages = ceil($total_records / $limit);

// Fetch data with safe integer limit & offset
$query = "SELECT * FROM berita WHERE $where ORDER BY tanggal_publish DESC LIMIT " . (int)$limit . " OFFSET " . (int)$offset;
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$berita = $stmt->fetchAll();
?>

<!-- Header Banner -->
<div class="py-5 text-white position-relative" style="background: linear-gradient(135deg, #092416 0%, #0f3923 100%);">
    <div class="container py-3">
        <span class="badge bg-warning text-dark mb-2 px-3 py-1 rounded-pill fw-bold">Kabar & Informasi Desa</span>
        <h1 class="fw-bold font-heading text-white display-5 mb-2">Berita Pekon Kampung Jawa</h1>
        <p class="text-white-50 mb-0">Informasi pembangunan, kegiatan kemasyarakatan, dan kabar terbaru seputar desa</p>
    </div>
</div>

<div class="container py-5">
    
    <!-- Search Bar -->
    <div class="row justify-content-center mb-5">
        <div class="col-lg-6 col-md-8">
            <form method="GET" action="berita.php" class="input-group shadow-sm rounded-pill overflow-hidden bg-white p-1 border">
                <input type="text" name="search" class="form-control border-0 ps-4 shadow-none" 
                       placeholder="Cari judul berita atau artikel..." value="<?= htmlspecialchars($search) ?>">
                <button type="submit" class="btn btn-primary-custom rounded-pill px-4">
                    <i class="bi bi-search"></i> Cari
                </button>
            </form>
            <?php if($search): ?>
            <div class="text-center mt-2">
                <small class="text-muted">Hasil pencarian untuk: "<strong><?= htmlspecialchars($search) ?></strong>" (<?= $total_records ?> berita) - </small>
                <a href="berita.php" class="small text-danger">Reset</a>
            </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- News Grid -->
    <div class="row g-4">
        <?php foreach($berita as $b): ?>
        <div class="col-lg-4 col-md-6">
            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden card-hover-lift">
                <div class="position-relative">
                    <img src="uploads/berita/<?= htmlspecialchars($b['gambar'] ?: 'berita_1.jpg') ?>" 
                         class="card-img-top" alt="<?= htmlspecialchars($b['judul']) ?>" 
                         style="height: 220px; object-fit: cover;">
                    <span class="badge bg-success position-absolute top-0 start-0 m-3 px-3 py-1 rounded-pill shadow-sm">
                        Berita Desa
                    </span>
                </div>
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <div class="text-muted small mb-2 d-flex align-items-center gap-2">
                            <span><i class="bi bi-calendar3 text-warning"></i> <?= date('d F Y', strtotime($b['tanggal_publish'])) ?></span>
                            <span>•</span>
                            <span><i class="bi bi-person"></i> <?= htmlspecialchars($b['penulis']) ?></span>
                        </div>
                        <h5 class="card-title fw-bold mb-3 font-heading" style="font-size: 1.15rem; line-height: 1.4;">
                            <a href="detail_berita.php?slug=<?= $b['slug'] ?>" class="text-dark text-decoration-none">
                                <?= htmlspecialchars($b['judul']) ?>
                            </a>
                        </h5>
                        <p class="card-text text-muted small mb-4" style="line-height: 1.6;">
                            <?= substr(strip_tags($b['isi']), 0, 130) ?>...
                        </p>
                    </div>
                    
                    <a href="detail_berita.php?slug=<?= $b['slug'] ?>" class="btn btn-outline-custom btn-sm rounded-pill w-100">
                        Baca Selengkapnya <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
        
        <?php if(count($berita) == 0): ?>
        <div class="col-12 py-5 text-center">
            <i class="bi bi-newspaper fs-1 text-muted d-block mb-3"></i>
            <h5 class="fw-bold">Belum Ada Berita yang Tersedia</h5>
            <p class="text-muted small">Silakan kembali lagi nanti untuk informasi terbaru dari desa.</p>
        </div>
        <?php endif; ?>
    </div>
    
    <!-- Pagination -->
    <?php if($total_pages > 1): ?>
    <div class="d-flex justify-content-center mt-5">
        <nav aria-label="Page navigation">
            <ul class="pagination gap-1">
                <?php for($i = 1; $i <= $total_pages; $i++): ?>
                <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                    <a class="page-link rounded-circle d-flex align-items-center justify-content-center" 
                       style="width: 40px; height: 40px;"
                       href="?page=<?= $i ?>&search=<?= urlencode($search) ?>">
                        <?= $i ?>
                    </a>
                </li>
                <?php endfor; ?>
            </ul>
        </nav>
    </div>
    <?php endif; ?>
    
</div>

<?php include 'includes/public_footer.php'; ?>