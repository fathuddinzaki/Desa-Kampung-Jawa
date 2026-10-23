<?php
require_once '../includes/admin_auth.php';

$tgl_mulai = $_GET['tgl_mulai'] ?? date('Y-m-01');
$tgl_selesai = $_GET['tgl_selesai'] ?? date('Y-m-d');

// Filter query
$stmt = $pdo->prepare("SELECT p.*, u.nama_lengkap, u.nik, js.nama as jenis_surat_nama, js.kode as jenis_surat_kode, st.no_surat 
                       FROM permohonan p 
                       JOIN users u ON p.user_id = u.id 
                       JOIN jenis_surat js ON p.jenis_surat_id = js.id 
                       LEFT JOIN surat_terbit st ON st.permohonan_id = p.id 
                       WHERE p.tanggal_pengajuan BETWEEN ? AND ? 
                       ORDER BY p.id DESC");
$stmt->execute([$tgl_mulai, $tgl_selesai]);
$laporan = $stmt->fetchAll();

// Statistics for selected range
$total = count($laporan);
$selesai = 0;
$menunggu = 0;
$diproses = 0;
$ditolak = 0;

foreach ($laporan as $row) {
    if ($row['status'] == 'Selesai') $selesai++;
    elseif ($row['status'] == 'Menunggu Verifikasi') $menunggu++;
    elseif ($row['status'] == 'Diproses' || $row['status'] == 'Disetujui') $diproses++;
    elseif ($row['status'] == 'Ditolak') $ditolak++;
}

// Letter type counts
$stmt = $pdo->prepare("SELECT js.nama, COUNT(p.id) as count 
                       FROM jenis_surat js 
                       LEFT JOIN permohonan p ON p.jenis_surat_id = js.id AND (p.tanggal_pengajuan BETWEEN ? AND ?) 
                       GROUP BY js.id");
$stmt->execute([$tgl_mulai, $tgl_selesai]);
$byJenis = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pelayanan Administrasi - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        @media print {
            .sidebar, .filter-card, .btn-print, .no-print {
                display: none !important;
            }
            body {
                background: white !important;
                padding: 0 !important;
            }
            .col-lg-10 {
                width: 100% !important;
                padding: 0 !important;
            }
        }
    </style>
</head>
<body class="bg-light">

<div class="container-fluid p-0">
    <div class="row g-0">
        
        <div class="col-lg-2 col-md-3">
            <?php include '../includes/admin_sidebar.php'; ?>
        </div>
        
        <div class="col-lg-10 col-md-9 p-4 p-lg-5" style="min-height: 100vh;">
            
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3 no-print">
                <div>
                    <h3 class="fw-bold font-heading text-dark mb-1">Laporan & Rekapitulasi Pelayanan</h3>
                    <p class="text-muted small mb-0">Analisis volume permohonan surat dan kinerja penerbitan dokumen</p>
                </div>
                <button onclick="window.print()" class="btn btn-primary-custom rounded-pill px-4 shadow">
                    <i class="bi bi-printer-fill me-1"></i> Cetak Rekap Laporan
                </button>
            </div>
            
            <!-- Filter Bar -->
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white filter-card no-print">
                <form method="GET" class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Tanggal Awal</label>
                        <input type="date" name="tgl_mulai" class="form-control" value="<?= htmlspecialchars($tgl_mulai) ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Tanggal Akhir</label>
                        <input type="date" name="tgl_selesai" class="form-control" value="<?= htmlspecialchars($tgl_selesai) ?>" required>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-primary-custom w-100 rounded-pill py-2">
                            <i class="bi bi-filter"></i> Tampilkan Laporan
                        </button>
                    </div>
                </form>
            </div>
            
            <!-- Printable Kop Header for Print Mode -->
            <div class="d-none d-print-block text-center mb-4 pb-3 border-bottom border-dark">
                <h4 class="fw-bold mb-0">PEMERINTAH KABUPATEN PESISIR BARAT</h4>
                <h5 class="fw-bold mb-0">KECAMATAN PESISIR TENGAH</h5>
                <h3 class="fw-bold mb-1">KANTOR PEMERINTAHAN PEKON KAMPUNG JAWA</h3>
                <small class="d-block">LAPORAN REKAPITULASI PELAYANAN SURAT ADMINISTRASI KEPENDUDUKAN</small>
                <small class="text-muted">Periode: <?= date('d/m/Y', strtotime($tgl_mulai)) ?> s/d <?= date('d/m/Y', strtotime($tgl_selesai)) ?></small>
            </div>
            
            <!-- Summary Stats -->
            <div class="row g-3 mb-4">
                <div class="col-md-3 col-6">
                    <div class="stat-card">
                        <div>
                            <div class="stat-number text-dark"><?= $total ?></div>
                            <div class="stat-label">Total Permohonan</div>
                        </div>
                        <div class="stat-card-icon primary"><i class="bi bi-folder2-open"></i></div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-card">
                        <div>
                            <div class="stat-number text-success"><?= $selesai ?></div>
                            <div class="stat-label">Surat Selesai / Terbit</div>
                        </div>
                        <div class="stat-card-icon green"><i class="bi bi-check-circle-fill"></i></div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-card">
                        <div>
                            <div class="stat-number text-warning"><?= $menunggu ?></div>
                            <div class="stat-label">Menunggu Verifikasi</div>
                        </div>
                        <div class="stat-card-icon accent"><i class="bi bi-clock-history"></i></div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-card">
                        <div>
                            <div class="stat-number text-danger"><?= $ditolak ?></div>
                            <div class="stat-label">Permohonan Ditolak</div>
                        </div>
                        <div class="stat-card-icon red"><i class="bi bi-x-circle-fill"></i></div>
                    </div>
                </div>
            </div>
            
            <!-- Detailed Table -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4 bg-white">
                <div class="card-header bg-white p-4 border-bottom">
                    <h5 class="fw-bold font-heading mb-0 text-dark">Rincian Data Permohonan Surat</h5>
                    <small class="text-muted">Periode: <?= date('d F Y', strtotime($tgl_mulai)) ?> - <?= date('d F Y', strtotime($tgl_selesai)) ?></small>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>No. Permohonan</th>
                                <th>No. Surat Resmi</th>
                                <th>Pemohon</th>
                                <th>Jenis Surat</th>
                                <th>Tgl Masuk</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach($laporan as $row): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><strong class="font-heading" style="color: var(--primary);"><?= htmlspecialchars($row['no_permohonan']) ?></strong></td>
                                <td><small class="text-success fw-bold"><?= htmlspecialchars($row['no_surat'] ?: '-') ?></small></td>
                                <td>
                                    <strong><?= htmlspecialchars($row['nama_lengkap']) ?></strong>
                                    <small class="text-muted d-block">NIK: <?= htmlspecialchars($row['nik']) ?></small>
                                </td>
                                <td><?= htmlspecialchars($row['jenis_surat_nama']) ?> (<?= htmlspecialchars($row['jenis_surat_kode']) ?>)</td>
                                <td><?= date('d/m/Y', strtotime($row['tanggal_pengajuan'])) ?></td>
                                <td>
                                    <span class="badge bg-light text-dark border px-2 py-1"><?= htmlspecialchars($row['status']) ?></span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            
                            <?php if(count($laporan) == 0): ?>
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <i class="bi bi-file-earmark-bar-graph text-muted fs-1 d-block mb-2"></i>
                                    <h6 class="fw-bold">Tidak Ada Data Permohonan pada Periode Ini</h6>
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/script.js"></script>
</body>
</html>