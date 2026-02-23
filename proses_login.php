<?php
session_start();
require_once "config.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        header("Location: login.php?error=empty");
        exit;
    }

    // =============================
    // FUNGSI RESET SESSION LAMA
    // =============================
    function reset_session() {
        session_unset();
        session_destroy();
        session_start();
        session_regenerate_id(true);
    }

    // =============================
    // CEK ADMIN
    // =============================
    $stmt = $conn->prepare("SELECT * FROM admin WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $admin_result = $stmt->get_result();

    if ($admin_result->num_rows > 0) {

        $admin = $admin_result->fetch_assoc();

        $valid = (
            $password === $admin['password'] || 
            password_verify($password, $admin['password'])
        );

        if ($valid) {
            reset_session(); // FIX TERPENTING

            $_SESSION['user'] = [
                'id_user' => $admin['id_admin'],
                'username' => $admin['username'],
                'nama_lengkap' => $admin['nama_admin'] ?? '',
                'email' => $admin['email_admin'] ?? '',
                'role' => 'admin'
            ];

            header("Location: admin_dashboard.php");
            exit;
        } else {
            header("Location: login.php?error=wrongpass");
            exit;
        }
    }

    // =============================
    // CEK USER BIASA
    // =============================
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $user_result = $stmt->get_result();

    if ($user_result->num_rows > 0) {

        $user = $user_result->fetch_assoc();

        $valid = (
            $password === $user['password'] ||
            password_verify($password, $user['password'])
        );

        if ($valid) {

            reset_session(); // FIX TERPENTING

            $_SESSION['user'] = [
                'id_user' => $user['id_user'],
                'username' => $user['username'],
                'nama_lengkap' => $user['nama_lengkap'] ?? '',
                'email' => $user['email'] ?? '',
                'role' => 'user'
            ];

            header("Location: user_dashboard.php");
            exit;
        } else {
            header("Location: login.php?error=wrongpass");
            exit;
        }
    }

    // =============================
    // USER TIDAK DITEMUKAN
    // =============================
    header("Location: login.php?error=nouser");
    exit;
}
?>
