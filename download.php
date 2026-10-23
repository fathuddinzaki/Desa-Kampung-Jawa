<?php
session_start();
require_once 'config/koneksi.php';

$file = isset($_GET['file']) ? basename($_GET['file']) : '';
$type = isset($_GET['type']) ? $_GET['type'] : '';
$id   = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    header("Location: cetak_surat.php?id=" . $id);
    exit();
}

if (!$file || !$type) {
    die('File atau parameter tidak valid.');
}

$filepath = '';
if ($type == 'surat') {
    $filepath = 'uploads/surat/' . $file;
} elseif ($type == 'dokumen') {
    $filepath = 'uploads/dokumen/' . $file;
} elseif ($type == 'berita') {
    $filepath = 'uploads/berita/' . $file;
} elseif ($type == 'galeri') {
    $filepath = 'uploads/galeri/' . $file;
}

if (!file_exists($filepath)) {
    // If not exists, check if it is a request for a generated letter
    if ($type == 'surat') {
        // Find permohonan ID from file name
        $stmt = $pdo->prepare("SELECT permohonan_id FROM surat_terbit WHERE file_path LIKE ? OR no_surat LIKE ? LIMIT 1");
        $stmt->execute(["%$file%", "%$file%"]);
        $pId = $stmt->fetchColumn();
        if ($pId) {
            header("Location: cetak_surat.php?id=" . $pId);
            exit();
        }
    }
    die('File tidak ditemukan di server.');
}

$mime = mime_content_type($filepath) ?: 'application/octet-stream';
header('Content-Type: ' . $mime);
header('Content-Disposition: inline; filename="' . $file . '"');
header('Content-Length: ' . filesize($filepath));
readfile($filepath);
exit();