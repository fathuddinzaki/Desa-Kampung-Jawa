<?php
require_once 'config/koneksi.php';

$pageTitle = 'Profil Desa - Desa Kampung Jawa, Pesisir Barat';
include 'includes/public_header.php';
include 'includes/public_navbar.php';

$stmt = $pdo->query("SELECT * FROM profil_desa LIMIT 1");
$profil = $stmt->fetch();

$totalPenduduk = 2345;
$totalLaki = 1198;
$totalPerempuan = 1147;
?>

<!-- Header Banner -->
<div class="py-5 text-white position-relative" style="background: linear-gradient(135deg, #092416 0%, #0f3923 100%);">
    <div class="container py-3">
        <div class="row align-items-center">
            <div class="col-md-8">
                <span class="badge bg-warning text-dark mb-2 px-3 py-1 rounded-pill fw-bold">Tentang Pekon</span>
                <h1 class="fw-bold font-heading text-white display-5 mb-2">Profil Desa Kampung Jawa</h1>
                <p class="text-white-50 mb-0">Kecamatan Pesisir Tengah, Kabupaten Pesisir Barat, Provinsi Lampung</p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <img src="assets/images/logo_desa.png" alt="Logo Desa" width="80" height="100" style="height: 100px; width: auto; max-width: 100px; object-fit: contain; filter: drop-shadow(0 4px 10px rgba(0,0,0,0.3));">
            </div>
        </div>
    </div>
</div>

<div class="container py-5">
    
    <!-- Profile Navigation Tabs -->
    <ul class="nav nav-pills justify-content-center mb-5 gap-2" id="profileTabs" role="tablist">
        <li class="nav-item">
            <button class="nav-link active px-4 py-2 rounded-pill fw-bold" id="tab-umum-btn" data-bs-toggle="pill" data-bs-target="#tab-umum" type="button">
                <i class="bi bi-info-circle me-1"></i> Data Wilayah
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link px-4 py-2 rounded-pill fw-bold" id="tab-visimisi-btn" data-bs-toggle="pill" data-bs-target="#tab-visimisi" type="button">
                <i class="bi bi-compass me-1"></i> Visi & Misi
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link px-4 py-2 rounded-pill fw-bold" id="tab-struktur-btn" data-bs-toggle="pill" data-bs-target="#tab-struktur" type="button">
                <i class="bi bi-diagram-3 me-1"></i> Struktur Aparatur
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link px-4 py-2 rounded-pill fw-bold" id="tab-demografi-btn" data-bs-toggle="pill" data-bs-target="#tab-demografi" type="button">
                <i class="bi bi-people me-1"></i> Demografi Penduduk
            </button>
        </li>
    </ul>
    
    <div class="tab-content" id="profileTabsContent">
        
        <!-- Tab 1: Data Wilayah & Umum -->
        <div class="tab-pane fade show active" id="tab-umum" role="tabpanel">
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm p-4 h-100 rounded-4">
                        <h4 class="fw-bold font-heading mb-3" style="color: var(--primary-dark);">
                            <i class="bi bi-building text-warning me-2"></i> Identitas Desa
                        </h4>
                        <table class="table table-borderless">
                            <tbody>
                                <tr>
                                    <td class="text-muted" style="width: 160px;">Nama Desa/Pekon</td>
                                    <td><strong>: <?= htmlspecialchars($profil['nama_desa']) ?></strong></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Kecamatan</td>
                                    <td>: <?= htmlspecialchars($profil['kecamatan']) ?></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Kabupaten</td>
                                    <td>: <?= htmlspecialchars($profil['kabupaten']) ?></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Provinsi</td>
                                    <td>: <?= htmlspecialchars($profil['provinsi']) ?></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Kode Pos</td>
                                    <td>: <?= htmlspecialchars($profil['kode_pos']) ?></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Alamat Kantor</td>
                                    <td>: <?= htmlspecialchars($profil['alamat']) ?></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Nomor Telepon</td>
                                    <td>: <?= htmlspecialchars($profil['no_telepon']) ?></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Email Resmi</td>
                                    <td>: <?= htmlspecialchars($profil['email']) ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm p-4 h-100 rounded-4">
                        <h4 class="fw-bold font-heading mb-3" style="color: var(--primary-dark);">
                            <i class="bi bi-geo-alt text-warning me-2"></i> Sekilas Wilayah
                        </h4>
                        <p class="text-muted leading-relaxed mb-4">
                            <?= nl2br(htmlspecialchars($profil['deskripsi'])) ?>
                        </p>
                        <div class="p-3 bg-light rounded-3 border">
                            <h6 class="fw-bold text-dark mb-2"><i class="bi bi-pin-map-fill text-danger me-1"></i> Batas Wilayah:</h6>
                            <ul class="list-unstyled small text-muted mb-0">
                                <li><strong>Utara :</strong> Pekon Rawas / Pasar Krui</li>
                                <li><strong>Selatan :</strong> Pekon Seray</li>
                                <li><strong>Timur :</strong> Kawasan Perkebunan Damar Repong</li>
                                <li><strong>Barat :</strong> Samudera Hindia (Kawasan Wisata Bahari)</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Tab 2: Visi & Misi -->
        <div class="tab-pane fade" id="tab-visimisi" role="tabpanel">
            <div class="row g-4 justify-content-center">
                <div class="col-lg-10">
                    <div class="card border-0 shadow-sm p-4 p-md-5 rounded-4 mb-4" style="background: linear-gradient(135deg, #092416 0%, #0f3923 100%);">
                        <div class="text-center text-white">
                            <span class="badge bg-warning text-dark px-3 py-1 rounded-pill fw-bold mb-3">Visi Utama</span>
                            <h3 class="font-heading fw-bold text-white mb-3" style="font-size: 1.6rem; line-height: 1.4;">
                                "<?= htmlspecialchars($profil['visi']) ?>"
                            </h3>
                        </div>
                    </div>
                    
                    <div class="card border-0 shadow-sm p-4 p-md-5 rounded-4 bg-white">
                        <h4 class="fw-bold font-heading mb-4 text-center" style="color: var(--primary-dark);">
                            <i class="bi bi-flag-fill text-warning me-2"></i> Misi Pembangunan Desa
                        </h4>
                        <div class="text-muted leading-relaxed fs-6">
                            <?= nl2br(htmlspecialchars($profil['misi'])) ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Tab 3: Struktur Aparatur Desa -->
        <div class="tab-pane fade" id="tab-struktur" role="tabpanel">
            <div class="text-center mb-4">
                <h4 class="fw-bold font-heading" style="color: var(--primary-dark);">Pemerintah Pekon Kampung Jawa</h4>
                <p class="text-muted small">Periode Kepengurusan 2024 - 2030</p>
            </div>
            
            <div class="row g-4 justify-content-center">
                <!-- Kepala Pekon -->
                <div class="col-lg-4 col-md-6 text-center">
                    <div class="card border-0 shadow-sm p-4 rounded-4 card-hover-lift h-100" style="border-top: 4px solid var(--accent) !important;">
                        <img src="uploads/galeri/kepala_pekon.jpeg" alt="Kepala Pekon" class="rounded-circle mx-auto mb-3 shadow-sm" style="width: 80px; height: 80px; object-fit: cover; object-position: top; border: 3px solid var(--accent);">
                        <h5 class="fw-bold mb-1 font-heading">Rudi Yanto</h5>
                        <span class="badge bg-warning text-dark px-3 py-1 rounded-pill mb-2">Kepala Pekon (Peratin)</span>
                        <small class="text-muted d-block">Memimpin penyelenggaraan pemerintahan dan pembangunan pekon.</small>
                    </div>
                </div>
                
                <!-- Juru Tulis / Sekdes -->
                <div class="col-lg-4 col-md-6 text-center">
                    <div class="card border-0 shadow-sm p-4 rounded-4 card-hover-lift h-100" style="border-top: 4px solid var(--primary-light) !important;">
                        <div class="stat-card-icon blue mx-auto mb-3" style="width: 70px; height: 70px; font-size: 2rem;">
                            <i class="bi bi-person-fill-gear"></i>
                        </div>
                        <h5 class="fw-bold mb-1 font-heading">Bambang Supriyanto, S.Sos</h5>
                        <span class="badge bg-primary px-3 py-1 rounded-pill mb-2">Juru Tulis (Sekretaris Desa)</span>
                        <small class="text-muted d-block">Mengkoordinasikan administrasi umum dan ketatausahaan desa.</small>
                    </div>
                </div>
            </div>
            
            <div class="row g-4 mt-2">
                <!-- Kasi Pemerintahan -->
                <div class="col-lg-3 col-sm-6 text-center">
                    <div class="card border-0 shadow-sm p-3 rounded-4 h-100">
                        <h6 class="fw-bold mb-1">Dedi Kurniawan</h6>
                        <small class="text-muted d-block mb-2">Kaur Pemerintahan</small>
                    </div>
                </div>
                <!-- Kasi Kesejahteraan -->
                <div class="col-lg-3 col-sm-6 text-center">
                    <div class="card border-0 shadow-sm p-3 rounded-4 h-100">
                        <h6 class="fw-bold mb-1">Rina Kartika, S.Pd</h6>
                        <small class="text-muted d-block mb-2">Kaur Pelayanan & Kesra</small>
                    </div>
                </div>
                <!-- Kaur Keuangan -->
                <div class="col-lg-3 col-sm-6 text-center">
                    <div class="card border-0 shadow-sm p-3 rounded-4 h-100">
                        <h6 class="fw-bold mb-1">Siti Nurhaliza, S.E</h6>
                        <small class="text-muted d-block mb-2">Kaur Keuangan (Bendahara)</small>
                    </div>
                </div>
                <!-- Kaur Umum -->
                <div class="col-lg-3 col-sm-6 text-center">
                    <div class="card border-0 shadow-sm p-3 rounded-4 h-100">
                        <h6 class="fw-bold mb-1">Hendra Gunawan</h6>
                        <small class="text-muted d-block mb-2">Kaur Perencanaan & Umum</small>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Tab 4: Demografi -->
        <div class="tab-pane fade" id="tab-demografi" role="tabpanel">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="stat-card">
                        <div>
                            <div class="stat-number text-dark"><?= number_format($totalPenduduk, 0, ',', '.') ?></div>
                            <div class="stat-label">Total Penduduk Terdata</div>
                        </div>
                        <div class="stat-card-icon primary"><i class="bi bi-people-fill"></i></div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card">
                        <div>
                            <div class="stat-number text-primary"><?= number_format($totalLaki, 0, ',', '.') ?></div>
                            <div class="stat-label">Laki-Laki</div>
                        </div>
                        <div class="stat-card-icon blue"><i class="bi bi-gender-male"></i></div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card">
                        <div>
                            <div class="stat-number text-danger"><?= number_format($totalPerempuan, 0, ',', '.') ?></div>
                            <div class="stat-label">Perempuan</div>
                        </div>
                        <div class="stat-card-icon red"><i class="bi bi-gender-female"></i></div>
                    </div>
                </div>
            </div>
        </div>
        
    </div>
</div>

<?php include 'includes/public_footer.php'; ?>