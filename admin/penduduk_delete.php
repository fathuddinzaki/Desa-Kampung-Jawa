<?php
require_once '../includes/admin_auth.php';

$id = isset($_GET['id']) ? $_GET['id'] : 0;
$stmt = $pdo->prepare("DELETE FROM penduduk WHERE id = ?");
$stmt->execute([$id]);
header('Location: data_penduduk.php?success=Data berhasil dihapus');
exit();
?>