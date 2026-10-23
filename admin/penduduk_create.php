<?php
require_once '../includes/admin_auth.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nik = trim($_POST['nik']);
    $no_kk = trim($_POST['no_kk']);
    $nama_lengkap = trim($_POST['nama_lengkap']);
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $tempat_lahir = trim($_POST['tempat_lahir']);
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $agama = $_POST['agama'];
    $pendidikan = trim($_POST['pendidikan']);
    $pekerjaan = trim($_POST['pekerjaan']);
    $status_perkawinan = $_POST['status_perkawinan'];
    $status_keluarga = trim($_POST['status_keluarga']);
    $alamat = trim($_POST['alamat']);
    $rt = trim($_POST['rt']);
    $rw = trim($_POST['rw']);
    
    // Check duplicate NIK
    $stmt = $pdo->prepare("SELECT id FROM penduduk WHERE nik = ?");
    $stmt->execute([$nik]);
    if ($stmt->fetch()) {
        $error = "NIK sudah terdaftar dalam sistem!";
    } else {
        $stmt = $pdo->prepare("INSERT INTO penduduk (nik, no_kk, nama_lengkap, jenis_kelamin, tempat_lahir, tanggal_lahir, agama, pendidikan, pekerjaan, status_perkawinan, status_keluarga, alamat, rt, rw) 
                              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        if ($stmt->execute([$nik, $no_kk, $nama_lengkap, $jenis_kelamin, $tempat_lahir, $tanggal_lahir, $agama, $pendidikan, $pekerjaan, $status_perkawinan, $status_keluarga, $alamat, $rt, $rw])) {
            header('Location: data_penduduk.php?success=' . urlencode('Data penduduk berhasil ditambahkan!'));
            exit();
        } else {
            $error = "Gagal menyimpan data penduduk.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Penduduk - Admin Panel</title>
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
                    <a href="data_penduduk.php" class="btn btn-sm btn-outline-secondary rounded-pill px-3 mb-2">
                        <i class="bi bi-arrow-left"></i> Kembali ke Data Penduduk
                    </a>
                    <h3 class="fw-bold font-heading text-dark mb-0">Tambah Data Penduduk Baru</h3>
                </div>
            </div>
            
            <?php if(isset($error)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= htmlspecialchars($error) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>
            
            <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
                <form method="POST">
                    
                    <h5 class="fw-bold font-heading text-primary border-bottom pb-2 mb-4">
                        <i class="bi bi-person-lines-fill me-2"></i> Identitas Pokok
                    </h5>
                    
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Nomor Induk Kependudukan (NIK) *</label>
                            <input type="text" name="nik" class="form-control" maxlength="20" placeholder="16 digit NIK" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nomor Kartu Keluarga (No. KK) *</label>
                            <input type="text" name="no_kk" class="form-control" maxlength="20" placeholder="16 digit No KK" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap (Sesuai KTP) *</label>
                        <input type="text" name="nama_lengkap" class="form-control" placeholder="Nama lengkap warga" required>
                    </div>
                    
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Tempat Lahir *</label>
                            <input type="text" name="tempat_lahir" class="form-control" placeholder="Contoh: Krui" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Tanggal Lahir *</label>
                            <input type="date" name="tanggal_lahir" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Jenis Kelamin *</label>
                            <select name="jenis_kelamin" class="form-select" required>
                                <option value="L">Laki-laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row g-3 mb-3">
                        <div class="col-md-3">
                            <label class="form-label">Agama *</label>
                            <select name="agama" class="form-select" required>
                                <option value="Islam">Islam</option>
                                <option value="Kristen">Kristen</option>
                                <option value="Katolik">Katolik</option>
                                <option value="Hindu">Hindu</option>
                                <option value="Buddha">Buddha</option>
                                <option value="Konghucu">Konghucu</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Pendidikan Terakhir *</label>
                            <input type="text" name="pendidikan" class="form-control" placeholder="Contoh: S1 / SMA / SMP" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Pekerjaan *</label>
                            <input type="text" name="pekerjaan" class="form-control" placeholder="Contoh: Wiraswasta / PNS" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Status Perkawinan *</label>
                            <select name="status_perkawinan" class="form-select" required>
                                <option value="Kawin">Kawin</option>
                                <option value="Belum Kawin">Belum Kawin</option>
                                <option value="Cerai Hidup">Cerai Hidup</option>
                                <option value="Cerai Mati">Cerai Mati</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Status Hubungan dalam Keluarga *</label>
                            <input type="text" name="status_keluarga" class="form-control" placeholder="Contoh: Kepala Keluarga / Istri / Anak" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">RT</label>
                            <input type="text" name="rt" class="form-control" placeholder="001">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">RW</label>
                            <input type="text" name="rw" class="form-control" placeholder="001">
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label">Alamat Lengkap *</label>
                        <textarea name="alamat" class="form-control" rows="2" placeholder="Contoh: Pemangku Suka Maju, Pekon Kampung Jawa" required></textarea>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary-custom px-5 py-2 fw-bold rounded-pill shadow-sm">
                            <i class="bi bi-check-circle me-1"></i> Simpan Data Penduduk
                        </button>
                        <a href="data_penduduk.php" class="btn btn-outline-secondary px-4 rounded-pill">Batal</a>
                    </div>
                </form>
            </div>
            
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/script.js"></script>
</body>
</html>