<?php
require_once "config.php";
session_start();

if (!isset($_SESSION['user'])) exit;

$sender = $_POST['sender'] ?? 'user';
$message = trim($_POST['message'] ?? '');
$receiver_id = intval($_POST['receiver_id'] ?? 0);

if ($message && $receiver_id) {
    if ($sender === 'admin') {
        // admin kirim ke user
        $user_id = $receiver_id;
        $stmt = $conn->prepare("INSERT INTO chat (user_id, sender, message, created_at) VALUES (?, 'admin', ?, NOW())");
        $stmt->bind_param("is", $user_id, $message);
        $stmt->execute();
    } else {
        // user kirim ke admin
        $user_id = $_SESSION['user']['id'];
        $stmt = $conn->prepare("INSERT INTO chat (user_id, sender, message, created_at) VALUES (?, 'user', ?, NOW())");
        $stmt->bind_param("is", $user_id, $message);
        $stmt->execute();
    }
}
