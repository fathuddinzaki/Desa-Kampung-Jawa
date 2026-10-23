<?php
require_once '../includes/admin_auth.php';

$id = isset($_GET['id']) ? $_GET['id'] : 0;
$stmt = $pdo->prepare("DELETE FROM pengumuman WHERE id = ?");
$stmt->execute([$id]);
header('Location: pengumuman.php?success=Pengumuman berhasil dihapus');
exit();
?>