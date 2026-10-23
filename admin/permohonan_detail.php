<?php
require_once '../includes/admin_auth.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $pdo->prepare("SELECT p.*, u.nama_lengkap, u.nik, u.no_kk, u.no_telepon, u.alamat as user_alamat, u.email as user_email,
                              js.nama as jenis_surat_nama, js.kode as jenis_surat_kode 
                       FROM permohonan p 
                       JOIN users u ON p.user_id = u.id 
                       JOIN jenis_surat js ON p.jenis_surat_id = js.id 
                       WHERE p.id = ?");
$stmt->execute([$id]);
$permohonan = $stmt->fetch();

if (!$permohonan) {
    header('Location: permohonan.php');
    exit();
}

// Get detail permohonan
$stmt = $pdo->prepare("SELECT * FROM detail_permohonan WHERE permohonan_id = ?");
$stmt->execute([$id]);
$detail = $stmt->fetch();
$dataTambahan = json_decode($detail['data_tambahan'] ?? '{}', true) ?: [];

// Get dokumen
$stmt = $pdo->prepare("SELECT * FROM dokumen_pendukung WHERE permohonan_id = ?");
$stmt->execute([$id]);
$dokumen = $stmt->fetchAll();

// Get surat terbit
$stmt = $pdo->prepare("SELECT * FROM surat_terbit WHERE permohonan_id = ?");
$stmt->execute([$id]);
$surat = $stmt->fetch();

function getStatusBadge($status) {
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
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Permohonan <?= htmlspecialchars($permohonan['no_permohonan']) ?> - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="bg-light">

<div class="container-fluid p-0">
    <div class="row g-0">
        
        <!-- Sidebar Column -->
        <div class="col-lg-2 col-md-3">
            <?php include '../includes/admin_sidebar.php'; ?>
        </div>
        
        <!-- Main Content Column -->
        <div class="col-lg-10 col-md-9 p-4 p-lg-5" style="min-height: 100vh;">
            
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
                <div>
                    <a href="permohonan.php" class="btn btn-sm btn-outline-secondary rounded-pill px-3 mb-2">
                        <i class="bi bi-arrow-left"></i> Kembali ke Daftar Permohonan
                    </a>
                    <h3 class="fw-bold font-heading text-dark mb-0">Rincian Permohonan Surat</h3>
                </div>
                
                <div class="d-flex gap-2">
                    <?php if($permohonan['status'] == 'Menunggu Verifikasi'): ?>
                    <a href="permohonan_verifikasi.php?id=<?= $id ?>&action=setuju" class="btn btn-success rounded-pill px-4">
                        <i class="bi bi-check-circle-fill me-1"></i> Verifikasi & Setujui
                    </a>
                    <a href="permohonan_verifikasi.php?id=<?= $id ?>&action=tolak" class="btn btn-outline-danger rounded-pill px-3">
                        <i class="bi bi-x-circle-fill me-1"></i> Tolak
                    </a>
                    <?php elseif($permohonan['status'] == 'Disetujui'): ?>
                    <a href="permohonan_terbit.php?id=<?= $id ?>" class="btn btn-primary-custom rounded-pill px-4">
                        <i class="bi bi-award-fill me-1"></i> Terbitkan Surat Resmi
                    </a>
                    <?php elseif($permohonan['status'] == 'Selesai'): ?>
                    <a href="../cetak_surat.php?id=<?= $id ?>" target="_blank" class="btn btn-success rounded-pill px-4 shadow">
                        <i class="bi bi-printer-fill me-1"></i> Buka & Cetak Surat (QR Code)
                    </a>
                    <?php endif; ?>
                </div>
            </div>
            
            <?php if(isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 mb-4" role="alert">
                <i class="bi bi-check-circle-fill fs-5"></i>
                <div><?= htmlspecialchars($_GET['success']) ?></div>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>
            
            <!-- Status Header Box -->
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted small">No. Permohonan:</span>
                        <h4 class="fw-bold font-heading text-primary mb-0"><?= htmlspecialchars($permohonan['no_permohonan']) ?></h4>
                    </div>
                    <span class="badge <?= getStatusBadge($permohonan['status']) ?> fs-6 px-3 py-2">
                        <?= htmlspecialchars($permohonan['status']) ?>
                    </span>
                </div>
                
                <?php if($permohonan['status'] == 'Ditolak'): ?>
                <div class="alert alert-danger d-flex align-items-start gap-2 mt-3 mb-0 rounded-3">
                    <i class="bi bi-exclamation-triangle-fill fs-5 mt-1"></i>
                    <div>
                        <strong>Alasan Penolakan:</strong>
                        <p class="mb-0 mt-1"><?= nl2br(htmlspecialchars($permohonan['alasan_penolakan'])) ?></p>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            
            <div class="row g-4">
                
                <!-- Left: Applicant Details -->
                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm rounded-4 p-4 h-100 bg-white">
                        <h5 class="fw-bold font-heading text-primary border-bottom pb-2 mb-3">
                            <i class="bi bi-person-lines-fill me-2"></i> Identitas Pemohon
                        </h5>
                        <table class="table table-borderless table-sm mb-0">
                            <tr>
                                <td class="text-muted" style="width: 140px;">NIK</td>
                                <td><strong>: <?= htmlspecialchars($detail['nik'] ?? $permohonan['nik']) ?></strong></td>
                            </tr>
                            <tr>
                                <td class="text-muted">No. KK</td>
                                <td>: <?= htmlspecialchars($permohonan['no_kk']) ?></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Nama Lengkap</td>
                                <td>: <?= htmlspecialchars($detail['nama_lengkap'] ?? $permohonan['nama_lengkap']) ?></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Tempat/Tgl Lahir</td>
                                <td>: <?= htmlspecialchars($detail['tempat_lahir'] ?? '-') ?>, <?= date('d/m/Y', strtotime($detail['tanggal_lahir'] ?? '1990-01-01')) ?></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Jenis Kelamin</td>
                                <td>: <?= ($detail['jenis_kelamin'] ?? 'L') == 'L' ? 'Laki-laki' : 'Perempuan' ?></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Agama</td>
                                <td>: <?= htmlspecialchars($detail['agama'] ?? '-') ?></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Pekerjaan</td>
                                <td>: <?= htmlspecialchars($detail['pekerjaan'] ?? '-') ?></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Nomor WhatsApp</td>
                                <td>: <?= htmlspecialchars($detail['no_telepon'] ?? $permohonan['no_telepon']) ?></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Email Akun</td>
                                <td>: <?= htmlspecialchars($permohonan['user_email']) ?></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Alamat KTP</td>
                                <td>: <?= htmlspecialchars($detail['alamat'] ?? $permohonan['user_alamat']) ?></td>
                            </tr>
                        </table>
                    </div>
                </div>
                
                <!-- Right: Specific Request Details -->
                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm rounded-4 p-4 h-100 bg-white">
                        <h5 class="fw-bold font-heading text-primary border-bottom pb-2 mb-3">
                            <i class="bi bi-file-earmark-text-fill me-2"></i> Rincian Surat (<?= htmlspecialchars($permohonan['jenis_surat_kode']) ?>)
                        </h5>
                        
                        <table class="table table-borderless table-sm mb-3">
                            <tr>
                                <td class="text-muted" style="width: 150px;">Jenis Surat</td>
                                <td><strong>: <?= htmlspecialchars($permohonan['jenis_surat_nama']) ?></strong></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Tanggal Pengajuan</td>
                                <td>: <?= date('d F Y', strtotime($permohonan['tanggal_pengajuan'])) ?></td>
                            </tr>
                            
                            <?php if(isset($dataTambahan['alamat_domisili'])): ?>
                            <tr>
                                <td class="text-muted">Alamat Domisili</td>
                                <td>: <?= htmlspecialchars($dataTambahan['alamat_domisili']) ?></td>
                            </tr>
                            <?php endif; ?>
                            
                            <?php if(isset($dataTambahan['nama_usaha'])): ?>
                            <tr>
                                <td class="text-muted">Nama Usaha</td>
                                <td>: <strong><?= htmlspecialchars($dataTambahan['nama_usaha']) ?></strong></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Bidang Usaha</td>
                                <td>: <?= htmlspecialchars($dataTambahan['jenis_usaha']) ?></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Alamat Usaha</td>
                                <td>: <?= htmlspecialchars($dataTambahan['alamat_usaha']) ?></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Lama Usaha</td>
                                <td>: <?= htmlspecialchars($dataTambahan['lama_usaha']) ?> Tahun</td>
                            </tr>
                            <?php endif; ?>
                            
                            <?php if(isset($dataTambahan['penghasilan'])): ?>
                            <tr>
                                <td class="text-muted">Penghasilan / Bln</td>
                                <td>: Rp <?= number_format((float)$dataTambahan['penghasilan'], 0, ',', '.') ?></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Tanggungan</td>
                                <td>: <?= htmlspecialchars($dataTambahan['jumlah_tanggungan']) ?> Orang</td>
                            </tr>
                            <?php endif; ?>
                            
                            <?php if(isset($dataTambahan['jenis_pengajuan'])): ?>
                            <tr>
                                <td class="text-muted">Jenis Pengajuan</td>
                                <td>: <strong><?= htmlspecialchars($dataTambahan['jenis_pengajuan']) ?></strong></td>
                            </tr>
                            <?php endif; ?>
                            
                            <tr>
                                <td class="text-muted">Keperluan</td>
                                <td>: <em><?= htmlspecialchars($dataTambahan['keperluan'] ?? '-') ?></em></td>
                            </tr>
                        </table>
                        
                        <!-- Dokumen Pendukung -->
                        <h6 class="fw-bold text-dark border-top pt-3 mb-2"><i class="bi bi-paperclip text-warning me-1"></i> Dokumen Lampiran Pemohon:</h6>
                        <?php if($dokumen): ?>
                        <div class="d-flex flex-column gap-2">
                            <?php foreach($dokumen as $doc): ?>
                            <div class="d-flex justify-content-between align-items-center p-2 bg-light rounded-3 border">
                                <div class="small text-truncate me-2">
                                    <i class="bi bi-file-earmark-pdf text-danger me-1"></i>
                                    <?= htmlspecialchars($doc['nama_file']) ?>
                                </div>
                                <a href="../uploads/dokumen/<?= htmlspecialchars($doc['file_path']) ?>" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                    <i class="bi bi-download"></i> Unduh File
                                </a>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <?php else: ?>
                        <small class="text-muted">Tidak ada dokumen yang dilampirkan.</small>
                        <?php endif; ?>
                        
                        <!-- Surat Terbit Info -->
                        <?php if($surat): ?>
                        <div class="mt-4 p-3 bg-success bg-opacity-10 border border-success border-opacity-25 rounded-3">
                            <h6 class="fw-bold text-success mb-2"><i class="bi bi-award-fill"></i> Surat Telah Terbit</h6>
                            <div class="small">
                                <div>No. Surat Resmi: <strong><?= htmlspecialchars($surat['no_surat']) ?></strong></div>
                                <div>Tanggal Terbit: <?= date('d/m/Y', strtotime($surat['tanggal_terbit'])) ?></div>
                                <div>Penandatangan: <?= htmlspecialchars($surat['penandatangan']) ?> (<?= htmlspecialchars($surat['jabatan']) ?>)</div>
                            </div>
                            <div class="mt-3">
                                <a href="../cetak_surat.php?id=<?= $id ?>" target="_blank" class="btn btn-success btn-sm w-100 rounded-pill fw-bold">
                                    <i class="bi bi-printer-fill me-1"></i> Cetak Surat Resmi (QR Code)
                                </a>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                    </div>
                </div>
                
            </div>
            
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/script.js"></script>
</body>
</html>