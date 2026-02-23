<?php
// Mulai session jika belum aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Konfigurasi database
$host = "localhost";
$user = "root";
$pass = "";
$db   = "lapfut_db";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// ==============================
// 🔒 Fungsi Autentikasi
// ==============================

function require_login() {
    if (!isset($_SESSION['user']) || !is_array($_SESSION['user'])) {
        header("Location: login.php?error=unauthorized");
        exit;
    }
}

function require_admin() {
    if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
        header("Location: login.php?error=forbidden");
        exit;
    }
}

function is_admin() {
    return isset($_SESSION['user']['role']) && $_SESSION['user']['role'] === 'admin';
}

function is_user() {
    return isset($_SESSION['user']['role']) && $_SESSION['user']['role'] === 'user';
}

function logout_user() {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit;
}
?>
