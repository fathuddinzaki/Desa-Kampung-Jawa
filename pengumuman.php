<?php
require_once 'config/koneksi.php';

$pageTitle = 'Pengumuman Resmi - Desa Kampung Jawa';
include 'includes/public_header.php';
include 'includes/public_navbar.php';

$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$limit = 8;
$offset = ($page - 1) * $limit;

$count = $pdo->query("SELECT COUNT(*) FROM pengumuman WHERE status = 'aktif'")->fetchColumn();
$total_pages = ceil($count / $limit);

$stmt = $pdo->query("SELECT * FROM pengumuman WHERE status = 'aktif' ORDER BY tanggal DESC LIMIT " . (int)$limit . " OFFSET " . (int)$offset);
$pengumuman = $stmt->fetchAll();
?>

<!-- Header Banner -->
<div class="py-5 text-white position-relative" style="background: linear-gradient(135deg, #092416 0%, #0f3923 100%);">
    <div class="container py-3">
        <span class="badge bg-warning text-dark mb-2 px-3 py-1 rounded-pill fw-bold">Pemberitahuan Warga</span>
        <h1 class="fw-bold font-heading text-white display-5 mb-2">Pengumuman & Agenda Desa</h1>
        <p class="text-white-50 mb-0">Informasi resmi, agenda kegiatan, dan imbauan penting bagi seluruh masyarakat Pekon Kampung Jawa</p>
    </div>
</div>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            
            <div class="d-flex flex-column gap-4">
                <?php foreach($pengumuman as $p): ?>
                <div class="card border-0 shadow-sm rounded-4 p-4 card-hover-lift" style="border-left: 6px solid var(--accent) !important;">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 pb-2 border-bottom">
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-warning text-dark px-3 py-1 rounded-pill fw-bold">
                                <i class="bi bi-megaphone-fill me-1"></i> Pengumuman
                            </span>
                            <span class="badge bg-success bg-opacity-10 text-success px-3 py-1 rounded-pill fw-bold">
                                Status Aktif
                            </span>
                        </div>
                        <small class="text-muted"><i class="bi bi-calendar3 text-warning me-1"></i> Tanggal: <strong><?= date('d F Y', strtotime($p['tanggal'])) ?></strong></small>
                    </div>
                    
                    <h4 class="fw-bold font-heading mb-3" style="color: var(--primary-dark);">
                        <?= htmlspecialchars($p['judul']) ?>
                    </h4>
                    
                    <div class="text-muted fs-6" style="line-height: 1.7;">
                        <?= nl2br(htmlspecialchars($p['isi'])) ?>
                    </div>
                </div>
                <?php endforeach; ?>
                
                <?php if(count($pengumuman) == 0): ?>
                <div class="card border-0 shadow-sm p-5 text-center rounded-4">
                    <i class="bi bi-megaphone fs-1 text-muted d-block mb-3"></i>
                    <h5 class="fw-bold">Belum Ada Pengumuman Aktif</h5>
                    <p class="text-muted small mb-0">Tidak ada agenda atau pengumuman yang sedang aktif saat ini.</p>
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
    </div>
</div>

<?php include 'includes/public_footer.php'; ?>