<?php
require_once '../includes/admin_auth.php';

$id = isset($_GET['id']) ? $_GET['id'] : 0;
$stmt = $pdo->prepare("DELETE FROM jenis_surat WHERE id = ?");
$stmt->execute([$id]);
header('Location: jenis_surat.php?success=Jenis surat berhasil dihapus');
exit();
?>