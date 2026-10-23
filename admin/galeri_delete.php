<?php
require_once '../includes/admin_auth.php';

$id = isset($_GET['id']) ? $_GET['id'] : 0;

// Get image path to delete
$stmt = $pdo->prepare("SELECT gambar FROM galeri WHERE id = ?");
$stmt->execute([$id]);
$data = $stmt->fetch();
if ($data && $data['gambar'] && file_exists("../uploads/galeri/" . $data['gambar'])) {
    unlink("../uploads/galeri/" . $data['gambar']);
}

$stmt = $pdo->prepare("DELETE FROM galeri WHERE id = ?");
$stmt->execute([$id]);
header('Location: galeri.php?success=Galeri berhasil dihapus');
exit();
?>