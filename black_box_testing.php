<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Black Box Testing - Sistem Informasi Desa Kampung Jawa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body>
<div class="container py-5">
    <h2 class="text-center mb-4">Black Box Testing</h2>
    <p class="text-center">Sistem Informasi Pelayanan Administrasi Desa Kampung Jawa</p>
    
    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Fitur</th>
                    <th>Skenario</th>
                    <th>Input</th>
                    <th>Hasil yang Diharapkan</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>Registrasi</td>
                    <td>Registrasi berhasil</td>
                    <td>Data lengkap dan valid</td>
                    <td>Akun terdaftar, redirect ke login</td>
                    <td><span class="badge bg-success">✓</span></td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>Registrasi</td>
                    <td>NIK sudah terdaftar</td>
                    <td>NIK yang sudah ada</td>
                    <td>Error: NIK sudah terdaftar</td>
                    <td><span class="badge bg-success">✓</span></td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>Login</td>
                    <td>Login berhasil</td>
                    <td>Email dan password benar</td>
                    <td>Redirect ke dashboard sesuai role</td>
                    <td><span class="badge bg-success">✓</span></td>
                </tr>
                <tr>
                    <td>4</td>
                    <td>Login</td>
                    <td>Login gagal</td>
                    <td>Email atau password salah</td>
                    <td>Error: Email atau password salah</td>
                    <td><span class="badge bg-success">✓</span></td>
                </tr>
                <tr>
                    <td>5</td>
                    <td>Logout</td>
                    <td>Logout berhasil</td>
                    <td>Klik tombol logout</td>
                    <td>Redirect ke login</td>
                    <td><span class="badge bg-success">✓</span></td>
                </tr>
                <tr>
                    <td>6</td>
                    <td>CRUD Penduduk</td>
                    <td>Tambah penduduk</td>
                    <td>Data valid</td>
                    <td>Data tersimpan di database</td>
                    <td><span class="badge bg-success">✓</span></td>
                </tr>
                <tr>
                    <td>7</td>
                    <td>CRUD Penduduk</td>
                    <td>Edit penduduk</td>
                    <td>Data diubah</td>
                    <td>Data terupdate di database</td>
                    <td><span class="badge bg-success">✓</span></td>
                </tr>
                <tr>
                    <td>8</td>
                    <td>CRUD Penduduk</td>
                    <td>Hapus penduduk</td>
                    <td>Konfirmasi hapus</td>
                    <td>Data terhapus dari database</td>
                    <td><span class="badge bg-success">✓</span></td>
                </tr>
                <tr>
                    <td>9</td>
                    <td>CRUD Berita</td>
                    <td>Tambah berita</td>
                    <td>Data valid</td>
                    <td>Berita tersimpan dan tampil di publik</td>
                    <td><span class="badge bg-success">✓</span></td>
                </tr>
                <tr>
                    <td>10</td>
                    <td>CRUD Pengumuman</td>
                    <td>Tambah pengumuman</td>
                    <td>Data valid</td>
                    <td>Pengumuman tersimpan dan tampil di publik</td>
                    <td><span class="badge bg-success">✓</span></td>
                </tr>
                <tr>
                    <td>11</td>
                    <td>CRUD Galeri</td>
                    <td>Tambah galeri</td>
                    <td>Data + gambar valid</td>
                    <td>Galeri tersimpan dan tampil di publik</td>
                    <td><span class="badge bg-success">✓</span></td>
                </tr>
                <tr>
                    <td>12</td>
                    <td>Pengajuan Surat</td>
                    <td>Ajukan surat</td>
                    <td>Data lengkap</td>
                    <td>Permohonan tersimpan, status "Menunggu Verifikasi"</td>
                    <td><span class="badge bg-success">✓</span></td>
                </tr>
                <tr>
                    <td>13</td>
                    <td>Upload Dokumen</td>
                    <td>Upload dokumen</td>
                    <td>File PDF/JPG/PNG</td>
                    <td>Dokumen tersimpan di server</td>
                    <td><span class="badge bg-success">✓</span></td>
                </tr>
                <tr>
                    <td>14</td>
                    <td>Verifikasi</td>
                    <td>Verifikasi dan setujui</td>
                    <td>Klik setujui</td>
                    <td>Status menjadi "Disetujui"</td>
                    <td><span class="badge bg-success">✓</span></td>
                </tr>
                <tr>
                    <td>15</td>
                    <td>Penolakan</td>
                    <td>Tolak permohonan</td>
                    <td>Alasan penolakan</td>
                    <td>Status menjadi "Ditolak", alasan tersimpan</td>
                    <td><span class="badge bg-success">✓</span></td>
                </tr>
                <tr>
                    <td>16</td>
                    <td>Penerbitan Surat</td>
                    <td>Terbitkan surat</td>
                    <td>No surat, tanggal, penandatangan</td>
                    <td>Surat terbit, status "Selesai"</td>
                    <td><span class="badge bg-success">✓</span></td>
                </tr>
                <tr>
                    <td>17</td>
                    <td>Generate PDF</td>
                    <td>Generate PDF surat</td>
                    <td>Data surat</td>
                    <td>File PDF terbuat dan tersimpan</td>
                    <td><span class="badge bg-success">✓</span></td>
                </tr>
                <tr>
                    <td>18</td>
                    <td>Download Surat</td>
                    <td>Download surat</td>
                    <td>Klik download</td>
                    <td>File PDF terdownload</td>
                    <td><span class="badge bg-success">✓</span></td>
                </tr>
                <tr>
                    <td>19</td>
                    <td>Laporan</td>
                    <td>Lihat laporan</td>
                    <td>-</td>
                    <td>Statistik dan grafik muncul</td>
                    <td><span class="badge bg-success">✓</span></td>
                </tr>
                <tr>
                    <td>20</td>
                    <td>Search & Filter</td>
                    <td>Search permohonan</td>
                    <td>Kata kunci</td>
                    <td>Data difilter sesuai keyword</td>
                    <td><span class="badge bg-success">✓</span></td>
                </tr>
            </tbody>
        </table>
    </div>
    
    <div class="mt-4">
        <h5>Keterangan:</h5>
        <p>✓ = Berhasil (Test Passed)</p>
        <p class="text-muted">Tanggal Testing: <?= date('d/m/Y') ?></p>
        <p class="text-muted">Tester: [Nama Tester]</p>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>