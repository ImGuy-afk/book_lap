<?php
require_once "config.php";
session_start();

if (!isset($_SESSION['user'])) exit;

$sender = ($_POST['is_admin'] ?? '') === "1" ? "admin" : "user";
$message = trim($_POST['message'] ?? '');
$user_id = intval($_POST['user_id'] ?? $_SESSION['user']['id_user']);

if ($message) {
    $stmt = $conn->prepare("
        INSERT INTO messages (id_user, sender, receiver, message, is_read, tanggal_kirim)
        VALUES (?, ?, ?, ?, 0, NOW())
    ");

    $receiver = $sender === "admin" ? "user" : "admin";
    $stmt->bind_param("isss", $user_id, $sender, $receiver, $message);
    $stmt->execute();
}
