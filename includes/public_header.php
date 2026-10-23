<?php
// includes/public_header.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$pageTitle = $pageTitle ?? 'Sistem Informasi Pelayanan Administrasi Desa Kampung Jawa';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sistem Informasi Pelayanan Administrasi Surat Online Pekon Kampung Jawa, Kecamatan Pesisir Tengah, Kabupaten Pesisir Barat, Lampung.">
    <meta name="keywords" content="Desa Kampung Jawa, Pekon Kampung Jawa, Pesisir Barat, Krui, Surat Online, Pelayanan Administrasi Desa">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="assets/images/logo_desa.png">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <!-- Custom Style System -->
    <link rel="stylesheet" href="assets/css/style.css?v=<?= time() ?>">
</head>
<body class="d-flex flex-column min-vh-100">
