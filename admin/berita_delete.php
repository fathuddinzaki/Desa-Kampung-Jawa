<?php
require_once '../includes/admin_auth.php';

$id = isset($_GET['id']) ? $_GET['id'] : 0;

// Get image path to delete
$stmt = $pdo->prepare("SELECT gambar FROM berita WHERE id = ?");
$stmt->execute([$id]);
$data = $stmt->fetch();
if ($data && $data['gambar'] && file_exists("../uploads/berita/" . $data['gambar'])) {
    unlink("../uploads/berita/" . $data['gambar']);
}

$stmt = $pdo->prepare("DELETE FROM berita WHERE id = ?");
$stmt->execute([$id]);
header('Location: berita.php?success=Berita berhasil dihapus');
exit();
?>