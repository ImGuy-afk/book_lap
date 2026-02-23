<?php
require_once "config.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama     = trim($_POST['nama_lengkap'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    // Validasi input kosong
    if ($nama === '' || $email === '' || $username === '' || $password === '') {
        echo "<script>alert('❌ Semua field wajib diisi.'); window.location.href='register.php';</script>";
        exit;
    }

    // Validasi panjang password minimal 6 karakter
    if (strlen($password) < 6) {
        echo "<script>alert('❌ Password minimal harus 6 karakter.'); window.location.href='register.php';</script>";
        exit;
    }

    // Cek apakah username atau email sudah ada
    $cek = $conn->prepare("SELECT id_user FROM users WHERE username = ? OR email = ?");
    $cek->bind_param("ss", $username, $email);
    $cek->execute();
    $hasil = $cek->get_result();

    if ($hasil->num_rows > 0) {
        echo "<script>alert('⚠️ Username atau email sudah terdaftar!'); window.location.href='register.php';</script>";
        exit;
    }

    // Simpan password tanpa hash (sesuai permintaan)
    $stmt = $conn->prepare("
        INSERT INTO users (nama_lengkap, email, username, password, role, created_at)
        VALUES (?, ?, ?, ?, 'user', NOW())
    ");

    if (!$stmt) {
        echo "<script>alert('❌ Gagal menyiapkan query database.'); window.location.href='register.php';</script>";
        exit;
    }

    $stmt->bind_param("ssss", $nama, $email, $username, $password);

    if ($stmt->execute()) {
        session_unset();
        session_destroy();
        echo "<script>alert('✅ Registrasi berhasil! Silakan login.'); window.location.href='login.php';</script>";
        exit;
    } else {
        echo "<script>alert('❌ Terjadi kesalahan saat menyimpan data.'); window.location.href='register.php';</script>";
        exit;
    }

} else {
    header("Location: register.php");
    exit;
}
