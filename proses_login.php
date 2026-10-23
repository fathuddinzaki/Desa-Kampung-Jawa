<?php
session_start();
require_once 'config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $identifier = trim($_POST['email'] ?? $_POST['identifier'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($identifier) || empty($password)) {
        header('Location: login.php?error=' . urlencode('Email/NIK dan Password wajib diisi.'));
        exit();
    }
    
    // Cari user berdasarkan email, NIK, atau jika identifier adalah 'admin'
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? OR nik = ? OR (role = 'admin' AND ? = 'admin') LIMIT 1");
    $stmt->execute([$identifier, $identifier, strtolower($identifier)]);
    $user = $stmt->fetch();
    
    // Check password
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nik'] = $user['nik'];
        $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['email'] = $user['email'];
        
        if ($user['role'] == 'admin') {
            header('Location: admin/dashboard.php');
        } else {
            header('Location: masyarakat/dashboard.php');
        }
        exit();
    } else {
        header('Location: login.php?error=' . urlencode('Email, NIK, atau password yang Anda masukkan salah.'));
        exit();
    }
} else {
    header('Location: login.php');
    exit();
}