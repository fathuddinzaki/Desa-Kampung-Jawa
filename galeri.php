<?php
require_once 'config/koneksi.php';

$pageTitle = 'Galeri Foto - Desa Kampung Jawa';
include 'includes/public_header.php';
include 'includes/public_navbar.php';

$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$limit = 9;
$offset = ($page - 1) * $limit;

$count = $pdo->query("SELECT COUNT(*) FROM galeri")->fetchColumn();
$total_pages = ceil($count / $limit);

$stmt = $pdo->query("SELECT * FROM galeri ORDER BY tanggal DESC LIMIT " . (int)$limit . " OFFSET " . (int)$offset);
$galeri = $stmt->fetchAll();
?>

<!-- Header Banner -->
<div class="py-5 text-white position-relative" style="background: linear-gradient(135deg, #092416 0%, #0f3923 100%);">
    <div class="container py-3">
        <span class="badge bg-warning text-dark mb-2 px-3 py-1 rounded-pill fw-bold">Dokumentasi Visual</span>
        <h1 class="fw-bold font-heading text-white display-5 mb-2">Galeri Foto Pekon Kampung Jawa</h1>
        <p class="text-white-50 mb-0">Potret keindahan panorama pesisir pantai, kegiatan pembangunan, dan kebersamaan warga desa</p>
    </div>
</div>

<div class="container py-5">
    
    <div class="row g-4">
        <?php foreach($galeri as $index => $g): ?>
        <div class="col-lg-4 col-md-6">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100 card-hover-lift">
                <div class="position-relative">
                    <img src="uploads/galeri/<?= htmlspecialchars($g['gambar']) ?>" 
                         class="card-img-top" alt="<?= htmlspecialchars($g['judul']) ?>" 
                         style="height: 240px; object-fit: cover; cursor: pointer;"
                         data-bs-toggle="modal" data-bs-target="#galleryModal<?= $index ?>">
                    <button type="button" class="btn btn-sm btn-dark position-absolute bottom-0 end-0 m-3 rounded-circle shadow-sm"
                            data-bs-toggle="modal" data-bs-target="#galleryModal<?= $index ?>" title="Perbesar Foto">
                        <i class="bi bi-arrows-fullscreen"></i>
                    </button>
                </div>
                <div class="card-body p-3">
                    <small class="text-muted d-block mb-1"><i class="bi bi-calendar-event text-warning me-1"></i> <?= date('d F Y', strtotime($g['tanggal'])) ?></small>
                    <h5 class="card-title fw-bold font-heading mb-2 text-dark" style="font-size: 1.05rem;">
                        <?= htmlspecialchars($g['judul']) ?>
                    </h5>
                    <p class="card-text text-muted small mb-0">
                        <?= htmlspecialchars($g['keterangan']) ?>
                    </p>
                </div>
            </div>
        </div>
        
        <!-- Modal Preview -->
        <div class="modal fade" id="galleryModal<?= $index ?>" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content border-0 rounded-4 overflow-hidden shadow-lg">
                    <div class="modal-header border-0 bg-dark text-white p-3">
                        <h6 class="modal-title fw-bold font-heading text-white"><?= htmlspecialchars($g['judul']) ?></h6>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-0 bg-dark text-center">
                        <img src="uploads/galeri/<?= htmlspecialchars($g['gambar']) ?>" 
                             alt="<?= htmlspecialchars($g['judul']) ?>" 
                             class="img-fluid w-100" style="max-height: 550px; object-fit: contain;">
                    </div>
                    <div class="modal-footer border-0 bg-light p-3 justify-content-between">
                        <small class="text-muted"><i class="bi bi-calendar3"></i> Tanggal: <?= date('d F Y', strtotime($g['tanggal'])) ?></small>
                        <span class="small text-dark fw-semibold"><?= htmlspecialchars($g['keterangan']) ?></span>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
        
        <?php if(count($galeri) == 0): ?>
        <div class="col-12 py-5 text-center">
            <i class="bi bi-images fs-1 text-muted d-block mb-3"></i>
            <h5 class="fw-bold">Belum Ada Foto dalam Galeri</h5>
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
                       style="width: 40px; height: 40px;" href="?page=<?= $i ?>">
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