<?php
require_once 'config/koneksi.php';

$pageTitle = 'Layanan Surat Online - Desa Kampung Jawa';
include 'includes/public_header.php';
include 'includes/public_navbar.php';

$stmt = $pdo->query("SELECT * FROM jenis_surat ORDER BY id ASC");
$jenis_surat = $stmt->fetchAll();
?>

<!-- Header Banner -->
<div class="py-5 text-white position-relative" style="background: linear-gradient(135deg, #092416 0%, #0f3923 100%);">
    <div class="container py-3">
        <span class="badge bg-warning text-dark mb-2 px-3 py-1 rounded-pill fw-bold">Pelayanan Publik 24 Jam</span>
        <h1 class="fw-bold font-heading text-white display-5 mb-2">Panduan & Layanan Surat Online</h1>
        <p class="text-white-50 mb-0">Informasi persyaratan dan alur permohonan surat administrasi kependudukan Pekon Kampung Jawa</p>
    </div>
</div>

<div class="container py-5">
    
    <!-- Service Cards Detailed -->
    <div class="row g-4 mb-5">
        <?php
        $details = [
            1 => [
                'icon' => 'bi-house-check-fill',
                'color' => 'primary',
                'syarat' => ['Fotokopi / Scan KTP Pemohon (PDF/JPG)', 'Fotokopi / Scan Kartu Keluarga (KK)', 'Keterangan Alamat Domisili Lengkap & RT/RW'],
                'estimasi' => '15 - 30 Menit'
            ],
            2 => [
                'icon' => 'bi-person-vcard-fill',
                'color' => 'accent',
                'syarat' => ['Scan KTP Lama (jika ada permohonan penggantian)', 'Scan Kartu Keluarga Asli', 'Surat Keterangan Hilang dari Kepolisian (jika KTP hilang)'],
                'estimasi' => '15 - 30 Menit'
            ],
            3 => [
                'icon' => 'bi-shop-window',
                'color' => 'blue',
                'syarat' => ['Scan KTP & Kartu Keluarga Pemilik Usaha', 'Foto Tempat / Kegiatan Usaha', 'Data Nama, Jenis, dan Lama Usaha Berjalan'],
                'estimasi' => '30 - 60 Menit'
            ],
            4 => [
                'icon' => 'bi-heart-pulse-fill',
                'color' => 'green',
                'syarat' => ['Scan KTP & Kartu Keluarga', 'Bukti Pendukung / Keterangan Penghasilan', 'Surat Pengantar RT/Pemangku Setempat'],
                'estimasi' => '30 - 60 Menit'
            ]
        ];
        
        foreach($jenis_surat as $js):
            $d = $details[$js['id']] ?? $details[1];
        ?>
        <div class="col-lg-6" id="<?= htmlspecialchars($js['kode']) ?>">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100 card-hover-lift" style="border-left: 6px solid var(--primary) !important;">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-card-icon <?= $d['color'] ?>">
                            <i class="bi <?= $d['icon'] ?>"></i>
                        </div>
                        <div>
                            <span class="badge bg-light text-dark border px-2 py-1 small fw-bold">Kode: <?= htmlspecialchars($js['kode']) ?></span>
                            <h5 class="fw-bold mb-0 font-heading" style="color: var(--primary-dark);"><?= htmlspecialchars($js['nama']) ?></h5>
                        </div>
                    </div>
                </div>
                
                <p class="text-muted small mb-3">
                    <?= htmlspecialchars($js['deskripsi']) ?>
                </p>
                
                <div class="p-3 bg-light rounded-3 mb-4">
                    <h6 class="fw-bold small text-dark mb-2"><i class="bi bi-file-earmark-check-fill text-success me-1"></i> Berkas Persyaratan:</h6>
                    <ul class="small text-muted mb-0 ps-3">
                        <?php foreach($d['syarat'] as $s): ?>
                        <li><?= $s ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                
                <div class="d-flex align-items-center justify-content-between pt-2 border-top mt-auto">
                    <small class="text-muted"><i class="bi bi-clock me-1"></i> Estimasi: <strong><?= $d['estimasi'] ?></strong></small>
                    <a href="login.php" class="btn btn-primary-custom btn-sm px-3 rounded-pill">
                        <i class="bi bi-pencil-square"></i> Ajukan Sekarang
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    
    <!-- CTA Box -->
    <div class="card border-0 shadow-lg rounded-4 p-4 p-md-5 text-center text-white" 
         style="background: linear-gradient(135deg, #092416 0%, #0f3923 100%);">
        <h3 class="fw-bold font-heading text-white mb-2">Siap Mengajukan Permohonan Surat?</h3>
        <p class="text-white-50 max-w-600 mx-auto mb-4">
            Masuk ke akun warga Anda untuk langsung mengisi formulir permohonan surat secara online atau daftar akun baru jika belum memiliki akun.
        </p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="login.php" class="btn btn-accent btn-lg rounded-pill px-4">
                <i class="bi bi-box-arrow-in-right"></i> Masuk ke Panel Warga
            </a>
            <a href="register.php" class="btn btn-outline-light btn-lg rounded-pill px-4">
                <i class="bi bi-person-plus-fill"></i> Pendaftaran Akun Warga
            </a>
        </div>
    </div>
    
</div>

<?php include 'includes/public_footer.php'; ?>