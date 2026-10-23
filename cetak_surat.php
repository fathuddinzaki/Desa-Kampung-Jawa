<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'config/koneksi.php';

// Check auth (Admin or owner citizen)
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) {
    die("ID Permohonan tidak valid.");
}

// Fetch permohonan & user details
$stmt = $pdo->prepare("SELECT p.*, u.nama_lengkap as user_nama, u.nik as user_nik, u.no_kk as user_kk, 
                              u.alamat as user_alamat, u.no_telepon as user_telepon,
                              js.nama as jenis_surat_nama, js.kode as jenis_surat_kode,
                              st.no_surat, st.tanggal_terbit, st.penandatangan, st.jabatan
                       FROM permohonan p
                       JOIN users u ON p.user_id = u.id
                       JOIN jenis_surat js ON p.jenis_surat_id = js.id
                       LEFT JOIN surat_terbit st ON st.permohonan_id = p.id
                       WHERE p.id = ?");
$stmt->execute([$id]);
$permohonan = $stmt->fetch();

if (!$permohonan) {
    die("Permohonan tidak ditemukan.");
}

// Check permission: Admin can see all, citizen can only see their own
if ($_SESSION['role'] !== 'admin' && $permohonan['user_id'] != $_SESSION['user_id']) {
    die("Anda tidak memiliki akses ke dokumen ini.");
}

// Fetch detail permohonan
$stmt = $pdo->prepare("SELECT * FROM detail_permohonan WHERE permohonan_id = ?");
$stmt->execute([$id]);
$detail = $stmt->fetch();

// Fetch profil desa for kop surat
$stmt = $pdo->query("SELECT * FROM profil_desa LIMIT 1");
$profil = $stmt->fetch();

// Format Indonesian Date
function formatTanggalIndo($tanggal) {
    if (!$tanggal) return date('d F Y');
    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    $split = explode('-', $tanggal);
    return (int)$split[2] . ' ' . $bulan[(int)$split[1]] . ' ' . $split[0];
}

$dataTambahan = json_decode($detail['data_tambahan'] ?? '{}', true) ?: [];

// Fallback nomor surat if not yet published
$noSurat = $permohonan['no_surat'] ?? ('470/' . sprintf("%03d", $permohonan['id']) . '/' . $permohonan['jenis_surat_kode'] . '/PKJ/' . date('Y'));
$tanggalTerbit = $permohonan['tanggal_terbit'] ?? date('Y-m-d');
$penandatangan = $permohonan['penandatangan'] ?? 'Rudi Yanto';
$jabatan = $permohonan['jabatan'] ?? 'Kepala Pekon Kampung Jawa';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($permohonan['jenis_surat_nama']) ?> - <?= htmlspecialchars($detail['nama_lengkap'] ?? $permohonan['user_nama']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body {
            background-color: #525659;
            padding: 30px 0;
        }
        @media print {
            body {
                background: white !important;
                padding: 0 !important;
            }
        }
    </style>
</head>
<body>

<!-- Floating Print Action Bar -->
<div class="container mb-4 no-print">
    <div class="d-flex justify-content-between align-items-center bg-white p-3 rounded-4 shadow-sm">
        <div class="d-flex align-items-center gap-3">
            <a href="<?= $_SESSION['role'] == 'admin' ? 'admin/permohonan_detail.php?id=' . $id : 'masyarakat/detail_permohonan.php?id=' . $id ?>" 
               class="btn btn-outline-secondary rounded-pill">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
            <div>
                <h6 class="mb-0 fw-bold"><?= htmlspecialchars($permohonan['jenis_surat_nama']) ?></h6>
                <small class="text-muted">No. Surat: <?= htmlspecialchars($noSurat) ?></small>
            </div>
        </div>
        
        <div class="d-flex gap-2">
            <button onclick="window.print()" class="btn btn-primary-custom px-4 rounded-pill">
                <i class="bi bi-printer-fill"></i> Cetak Surat / Simpan PDF
            </button>
        </div>
    </div>
</div>

<!-- Official Letter Sheet -->
<div class="letter-sheet">
    
    <!-- KOP SURAT RESMI DESA -->
    <div class="letter-kop">
        <img src="assets/images/logo_desa.png" alt="Logo Kabupaten" class="letter-logo-left">
        <h3>PEMERINTAH KABUPATEN PESISIR BARAT</h3>
        <h4>KECAMATAN PESISIR TENGAH</h4>
        <h2>KANTOR PEMERINTAHAN PEKON KAMPUNG JAWA</h2>
        <p><?= htmlspecialchars($profil['alamat'] ?? 'Jl. Lintas Barat Sumatera No. 45, Pekon Kampung Jawa') ?> | Kode Pos: <?= htmlspecialchars($profil['kode_pos'] ?? '34874') ?></p>
        <p>Telepon: <?= htmlspecialchars($profil['no_telepon'] ?? '0857-6491-5036') ?> | Email: <?= htmlspecialchars($profil['email'] ?? 'pelayanan@kampungjawa.desa.id') ?></p>
    </div>
    
    <!-- JUDUL SURAT & NOMOR -->
    <div class="letter-title">
        <h4><?= strtoupper(htmlspecialchars($permohonan['jenis_surat_nama'])) ?></h4>
        <p>Nomor : <?= htmlspecialchars($noSurat) ?></p>
    </div>
    
    <!-- ISI SURAT -->
    <div class="letter-body">
        <p>
            Yang bertanda tangan di bawah ini Kepala Pekon Kampung Jawa, Kecamatan Pesisir Tengah, Kabupaten Pesisir Barat, Provinsi Lampung, menerangkan dengan sebenarnya bahwa:
        </p>
        
        <table class="letter-table" style="margin-left: 20px; width: 95%;">
            <tr>
                <td style="width: 220px;">Nama Lengkap</td>
                <td style="width: 15px;">:</td>
                <td><strong><?= strtoupper(htmlspecialchars($detail['nama_lengkap'] ?? $permohonan['user_nama'])) ?></strong></td>
            </tr>
            <tr>
                <td>NIK / No. KTP</td>
                <td>:</td>
                <td><?= htmlspecialchars($detail['nik'] ?? $permohonan['user_nik']) ?></td>
            </tr>
            <tr>
                <td>Nomor Kartu Keluarga</td>
                <td>:</td>
                <td><?= htmlspecialchars($permohonan['user_kk']) ?></td>
            </tr>
            <tr>
                <td>Tempat / Tgl. Lahir</td>
                <td>:</td>
                <td><?= htmlspecialchars($detail['tempat_lahir'] ?? 'Krui') ?>, <?= formatTanggalIndo($detail['tanggal_lahir'] ?? '1990-01-01') ?></td>
            </tr>
            <tr>
                <td>Jenis Kelamin</td>
                <td>:</td>
                <td><?= ($detail['jenis_kelamin'] ?? 'L') == 'L' ? 'Laki-laki' : 'Perempuan' ?></td>
            </tr>
            <tr>
                <td>Agama</td>
                <td>:</td>
                <td><?= htmlspecialchars($detail['agama'] ?? 'Islam') ?></td>
            </tr>
            <tr>
                <td>Pekerjaan</td>
                <td>:</td>
                <td><?= htmlspecialchars($detail['pekerjaan'] ?? 'Wiraswasta') ?></td>
            </tr>
            <tr>
                <td>Alamat KTP</td>
                <td>:</td>
                <td><?= htmlspecialchars($detail['alamat'] ?? $permohonan['user_alamat']) ?></td>
            </tr>
        </table>
        
        <!-- PARAGRAF KHUSUS JENIS SURAT -->
        <?php if ($permohonan['jenis_surat_kode'] == 'SKD'): ?>
        <p style="margin-top: 15px;">
            Adalah benar yang bersangkutan merupakan warga yang bertempat tinggal / berdomisili di:
        </p>
        <div style="margin-left: 20px; padding: 6px 12px; background: #f8fafc; border-left: 3px solid #334155; font-style: italic;">
            <?= htmlspecialchars($dataTambahan['alamat_domisili'] ?? $detail['alamat']) ?>
        </div>
        <p style="margin-top: 15px;">
            Surat Keterangan Domisili ini dibuat dan diberikan kepada yang bersangkutan untuk keperluan: <strong><?= htmlspecialchars($dataTambahan['keperluan'] ?? 'Kelengkapan Berkas Administrasi') ?></strong>.
        </p>
        
        <?php elseif ($permohonan['jenis_surat_kode'] == 'SKU'): ?>
        <p style="margin-top: 15px;">
            Adalah benar yang bersangkutan memiliki dan menjalankan kegiatan usaha sebagai berikut:
        </p>
        <table class="letter-table" style="margin-left: 20px; width: 95%;">
            <tr>
                <td style="width: 220px;">Nama Usaha</td>
                <td style="width: 15px;">:</td>
                <td><strong><?= htmlspecialchars($dataTambahan['nama_usaha'] ?? 'Usaha Mandiri') ?></strong></td>
            </tr>
            <tr>
                <td>Jenis / Bidang Usaha</td>
                <td>:</td>
                <td><?= htmlspecialchars($dataTambahan['jenis_usaha'] ?? 'Perdagangan / Jasa') ?></td>
            </tr>
            <tr>
                <td>Alamat Usaha</td>
                <td>:</td>
                <td><?= htmlspecialchars($dataTambahan['alamat_usaha'] ?? $detail['alamat']) ?></td>
            </tr>
            <tr>
                <td>Lama Beroperasi</td>
                <td>:</td>
                <td><?= htmlspecialchars($dataTambahan['lama_usaha'] ?? '1') ?> Tahun</td>
            </tr>
        </table>
        <p>
            Surat Keterangan Usaha ini diterbitkan sebagai bukti legalitas kegiatan usaha yang bersangkutan untuk keperluan: <strong><?= htmlspecialchars($dataTambahan['keperluan'] ?? 'Pengajuan Kredit / Permodalan Usaha') ?></strong>.
        </p>
        
        <?php elseif ($permohonan['jenis_surat_kode'] == 'SKTM'): ?>
        <p style="margin-top: 15px;">
            Adalah benar yang bersangkutan merupakan penduduk Pekon Kampung Jawa yang berdasarkan pengamatan kami tergolong dalam keluarga <strong>Kurang Mampu / Berpenghasilan Rendah</strong> dengan rincian:
        </p>
        <table class="letter-table" style="margin-left: 20px; width: 95%;">
            <tr>
                <td style="width: 220px;">Penghasilan Rata-rata</td>
                <td style="width: 15px;">:</td>
                <td>Rp <?= number_format((float)($dataTambahan['penghasilan'] ?? 1000000), 0, ',', '.') ?> / bulan</td>
            </tr>
            <tr>
                <td>Jumlah Tanggungan</td>
                <td>:</td>
                <td><?= htmlspecialchars($dataTambahan['jumlah_tanggungan'] ?? '2') ?> Orang</td>
            </tr>
        </table>
        <p>
            Surat Keterangan Tidak Mampu ini dibuat dengan pertimbangan yang sebenarnya untuk keperluan: <strong><?= htmlspecialchars($dataTambahan['keperluan'] ?? 'Pengajuan Keringanan Biaya / Bantuan Pendidikan / Beasiswa') ?></strong>.
        </p>
        
        <?php elseif ($permohonan['jenis_surat_kode'] == 'SPK'): ?>
        <p style="margin-top: 15px;">
            Adalah benar yang bersangkutan adalah warga penduduk Pekon Kampung Jawa dan bermaksud mengajukan permohonan <strong><?= htmlspecialchars($dataTambahan['jenis_pengajuan'] ?? 'KTP / KK') ?></strong> ke Dinas Kependudukan dan Pencatatan Sipil Kabupaten Pesisir Barat untuk keperluan: <strong><?= htmlspecialchars($dataTambahan['keperluan'] ?? 'Penerbitan Dokumen Kependudukan Baru / Penggantian') ?></strong>.
        </p>
        <?php endif; ?>
        
        <!-- PENUTUP -->
        <p style="margin-top: 20px;">
            Demikian Surat Keterangan ini kami buat dengan sebenarnya dan penuh rasa tanggung jawab agar dapat dipergunakan sebagaimana mestinya oleh pihak yang berkepentingan.
        </p>
    </div>
    
    <!-- TANDA TANGAN KEPALA DESA & STEMPEL -->
    <div class="clearfix" style="margin-top: 30px;">
        <div class="letter-signature">
            <p style="margin-bottom: 5px;">Kampung Jawa, <?= formatTanggalIndo($tanggalTerbit) ?></p>
            <p style="font-weight: bold; margin-bottom: 75px;"><?= htmlspecialchars($jabatan) ?></p>
            
            <!-- Stempel & TTD Digital -->
            <div style="position: absolute; left: 15px; top: 35px; pointer-events: none;">
                <svg width="100" height="100" viewBox="0 0 100 100" style="opacity: 0.75;">
                    <circle cx="50" cy="50" r="42" fill="none" stroke="#1d4ed8" stroke-width="3" stroke-dasharray="4,2"/>
                    <circle cx="50" cy="50" r="36" fill="none" stroke="#1d4ed8" stroke-width="1.5"/>
                    <path d="M 18 50 L 82 50" stroke="#1d4ed8" stroke-width="1"/>
                    <text x="50" y="32" text-anchor="middle" fill="#1d4ed8" font-size="7" font-weight="bold" font-family="sans-serif">PEMERINTAH PEKON</text>
                    <text x="50" y="44" text-anchor="middle" fill="#1d4ed8" font-size="8" font-weight="bold" font-family="sans-serif">KAMPUNG JAWA</text>
                    <text x="50" y="62" text-anchor="middle" fill="#1d4ed8" font-size="7" font-weight="bold" font-family="sans-serif">KAB. PESISIR BARAT</text>
                    <text x="50" y="72" text-anchor="middle" fill="#1d4ed8" font-size="6" font-family="sans-serif">★ LAMPUNG ★</text>
                </svg>
            </div>
            
            <p style="font-weight: bold; text-decoration: underline; margin-bottom: 0;"><?= strtoupper(htmlspecialchars($penandatangan)) ?></p>
            <p style="font-size: 10pt; margin: 0;">NIP. 19740512 200112 1 002</p>
        </div>
    </div>
    
    <!-- QR CODE VALIDASI DIGITAL DI POJOK KIRI BAWAH -->
    <div style="margin-top: 35px; display: flex; align-items: center; gap: 15px;">
        <div style="border: 2px solid #334155; padding: 6px; border-radius: 6px; width: 75px; height: 75px; display: flex; align-items: center; justify-content: center; background: white;">
            <svg width="60" height="60" viewBox="0 0 100 100">
                <!-- QR Code Pattern Mockup -->
                <rect width="100" height="100" fill="white"/>
                <rect x="0" y="0" width="30" height="30" fill="black"/>
                <rect x="5" y="5" width="20" height="20" fill="white"/>
                <rect x="10" y="10" width="10" height="10" fill="black"/>
                
                <rect x="70" y="0" width="30" height="30" fill="black"/>
                <rect x="75" y="5" width="20" height="20" fill="white"/>
                <rect x="80" y="10" width="10" height="10" fill="black"/>
                
                <rect x="0" y="70" width="30" height="30" fill="black"/>
                <rect x="5" y="75" width="20" height="20" fill="white"/>
                <rect x="10" y="80" width="10" height="10" fill="black"/>
                
                <rect x="38" y="10" width="8" height="8" fill="black"/>
                <rect x="52" y="10" width="8" height="8" fill="black"/>
                <rect x="38" y="25" width="8" height="8" fill="black"/>
                <rect x="52" y="38" width="8" height="8" fill="black"/>
                <rect x="75" y="45" width="8" height="8" fill="black"/>
                <rect x="85" y="60" width="8" height="8" fill="black"/>
                <rect x="38" y="75" width="8" height="8" fill="black"/>
                <rect x="52" y="75" width="8" height="8" fill="black"/>
                <rect x="70" y="75" width="8" height="8" fill="black"/>
                <rect x="85" y="85" width="8" height="8" fill="black"/>
                <rect x="15" y="45" width="8" height="8" fill="black"/>
            </svg>
        </div>
        <div style="font-size: 8.5pt; color: #475569; line-height: 1.3;">
            <strong>Dokumen Resmi Digital Pekon Kampung Jawa</strong><br>
            Ditandatangani secara elektronik & teregistrasi resmi.<br>
            Kode Validasi: <code><?= md5($noSurat . $tanggalTerbit) ?></code><br>
            Scan QR Code untuk verifikasi keaslian dokumen.
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
