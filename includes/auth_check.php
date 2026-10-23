<?php
// Start session if not started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Check if user is admin
function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] == 'admin';
}

// Check if user is masyarakat
function isMasyarakat() {
    return isset($_SESSION['role']) && $_SESSION['role'] == 'masyarakat';
}

// Redirect if not logged in
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ../login.php');
        exit();
    }
}

// Redirect if not admin
function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        header('Location: ../index.php');
        exit();
    }
}

// Redirect if not masyarakat
function requireMasyarakat() {
    requireLogin();
    if (!isMasyarakat()) {
        header('Location: ../index.php');
        exit();
    }
}
?>