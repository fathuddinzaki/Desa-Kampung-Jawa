<?php
require_once '../includes/admin_auth.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$action = $_GET['action'] ?? 'setuju';

if (!$id) {
    header('Location: permohonan.php');
    exit();
}

// Get permohonan data
$stmt = $pdo->prepare("SELECT p.*, u.nama_lengkap, u.nik, u.no_telepon, js.nama as jenis_surat_nama, js.kode as jenis_surat_kode 
                       FROM permohonan p 
                       JOIN users u ON p.user_id = u.id 
                       JOIN jenis_surat js ON p.jenis_surat_id = js.id 
                       WHERE p.id = ?");
$stmt->execute([$id]);
$data = $stmt->fetch();

if (!$data) {
    header('Location: permohonan.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $status = $_POST['status'] ?? '';
    $alasan = trim($_POST['alasan'] ?? '');
    
    if ($status === 'Ditolak' && empty($alasan)) {
        $error = "Alasan penolakan wajib diisi untuk menginformasikan kepada pemohon.";
    } else {
        if ($status === 'Disetujui') {
            $stmt = $pdo->prepare("UPDATE permohonan SET status = 'Disetujui', alasan_penolakan = NULL WHERE id = ?");
            $stmt->execute([$id]);
            header('Location: permohonan_terbit.php?id=' . $id);
            exit();
        } else {
            $stmt = $pdo->prepare("UPDATE permohonan SET status = 'Ditolak', alasan_penolakan = ? WHERE id = ?");
            $stmt->execute([$alasan, $id]);
            header('Location: permohonan_detail.php?id=' . $id . '&success=' . urlencode('Permohonan berhasil ditolak dengan alasan tercatat.'));
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Permohonan - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="bg-light">

<div class="container-fluid p-0">
    <div class="row g-0">
        
        <div class="col-lg-2 col-md-3">
            <?php include '../includes/admin_sidebar.php'; ?>
        </div>
        
        <div class="col-lg-10 col-md-9 p-4 p-lg-5" style="min-height: 100vh;">
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <a href="permohonan_detail.php?id=<?= $id ?>" class="btn btn-sm btn-outline-secondary rounded-pill px-3 mb-2">
                        <i class="bi bi-arrow-left"></i> Batal & Kembali ke Detail
                    </a>
                    <h3 class="fw-bold font-heading text-dark mb-0">Verifikasi Permohonan Surat</h3>
                </div>
            </div>
            
            <?php if(isset($error)): ?>
            <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 mb-4" role="alert">
                <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                <div><?= htmlspecialchars($error) ?></div>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>
            
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
                        
                        <div class="p-3 bg-light rounded-3 mb-4 border">
                            <div class="row g-2 small">
                                <div class="col-sm-6">
                                    <span class="text-muted d-block">No. Permohonan:</span>
                                    <strong><?= htmlspecialchars($data['no_permohonan']) ?></strong>
                                </div>
                                <div class="col-sm-6">
                                    <span class="text-muted d-block">Nama Pemohon:</span>
                                    <strong><?= htmlspecialchars($data['nama_lengkap']) ?> (NIK: <?= htmlspecialchars($data['nik']) ?>)</strong>
                                </div>
                                <div class="col-sm-6">
                                    <span class="text-muted d-block">Jenis Surat:</span>
                                    <span class="badge bg-success bg-opacity-10 text-success fw-bold px-2 py-1"><?= htmlspecialchars($data['jenis_surat_nama']) ?></span>
                                </div>
                                <div class="col-sm-6">
                                    <span class="text-muted d-block">Tanggal Pengajuan:</span>
                                    <span><?= date('d F Y', strtotime($data['tanggal_pengajuan'])) ?></span>
                                </div>
                            </div>
                        </div>
                        
                        <form method="POST">
                            <?php if($action == 'tolak'): ?>
                            <input type="hidden" name="status" value="Ditolak">
                            
                            <div class="mb-4">
                                <label class="form-label text-danger fw-bold">
                                    <i class="bi bi-exclamation-octagon-fill me-1"></i> Masukkan Alasan Penolakan Permohonan *
                                </label>
                                <textarea name="alasan" class="form-control" rows="4" 
                                          placeholder="Contoh: Foto scan KTP/KK buram dan tidak terbaca jelas. Mohon unggah kembali dokumen yang valid." required></textarea>
                                <small class="text-muted d-block mt-1">Alasan penolakan ini akan langsung tampil pada akun warga pemohon.</small>
                            </div>
                            
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-danger px-4 rounded-pill fw-bold">
                                    <i class="bi bi-x-circle-fill me-1"></i> Konfirmasi Tolak Permohonan
                                </button>
                                <a href="permohonan_detail.php?id=<?= $id ?>" class="btn btn-outline-secondary px-4 rounded-pill">Batal</a>
                            </div>
                            
                            <?php else: ?>
                            <input type="hidden" name="status" value="Disetujui">
                            
                            <div class="text-center py-4">
                                <div class="stat-card-icon green mx-auto mb-3" style="width: 70px; height: 70px; font-size: 2rem;">
                                    <i class="bi bi-check-circle-fill"></i>
                                </div>
                                <h4 class="fw-bold font-heading text-dark mb-2">Setujui Permohonan Ini?</h4>
                                <p class="text-muted small max-w-500 mx-auto mb-4">
                                    Berkas pemohon dinyatakan lengkap dan valid. Anda akan langsung diarahkan ke form penerbitan nomor surat dinas resmi pekon.
                                </p>
                                
                                <div class="d-flex justify-content-center gap-2">
                                    <button type="submit" class="btn btn-success px-5 py-2 rounded-pill fw-bold shadow-sm">
                                        <i class="bi bi-check2-circle me-1"></i> Ya, Setujui & Terbitkan Surat
                                    </button>
                                    <a href="permohonan_detail.php?id=<?= $id ?>" class="btn btn-outline-secondary px-4 rounded-pill">Batal</a>
                                </div>
                            </div>
                            <?php endif; ?>
                        </form>
                        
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