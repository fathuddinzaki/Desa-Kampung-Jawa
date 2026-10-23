<?php
session_start();
require_once 'config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nik = $_POST['nik'];
    $no_kk = $_POST['no_kk'];
    $nama_lengkap = $_POST['nama_lengkap'];
    $email = $_POST['email'];
    $no_telepon = $_POST['no_telepon'];
    $alamat = $_POST['alamat'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validasi
    if (empty($nik) || empty($no_kk) || empty($nama_lengkap) || empty($email) || 
        empty($no_telepon) || empty($alamat) || empty($password) || empty($confirm_password)) {
        header('Location: register.php?error=Semua field wajib diisi');
        exit();
    }
    
    if (strlen($password) < 8) {
        header('Location: register.php?error=Password minimal 8 karakter');
        exit();
    }
    
    if ($password != $confirm_password) {
        header('Location: register.php?error=Password dan konfirmasi password tidak sama');
        exit();
    }
    
    // Check NIK
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE nik = ?");
    $stmt->execute([$nik]);
    if ($stmt->fetchColumn() > 0) {
        header('Location: register.php?error=NIK sudah terdaftar');
        exit();
    }
    
    // Check Email
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetchColumn() > 0) {
        header('Location: register.php?error=Email sudah terdaftar');
        exit();
    }
    
    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // Insert user
    $stmt = $pdo->prepare("INSERT INTO users (nik, no_kk, nama_lengkap, email, no_telepon, alamat, password, role) 
                          VALUES (?, ?, ?, ?, ?, ?, ?, 'masyarakat')");
    if ($stmt->execute([$nik, $no_kk, $nama_lengkap, $email, $no_telepon, $alamat, $hashed_password])) {
        header('Location: login.php?success=Registrasi berhasil! Silakan login.');
    } else {
        header('Location: register.php?error=Registrasi gagal, silakan coba lagi');
    }
} else {
    header('Location: register.php');
}
?>