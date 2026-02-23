<?php
require_once "config.php";
session_start();

$message = trim($_POST['message'] ?? '');
$id_user = $_POST['id_user'] ?? ($_SESSION['user']['id_user'] ?? 0);

if (!$message || !$id_user) exit;

$sender = ($_SESSION['user']['role'] ?? 'user') === 'admin' ? 'admin' : 'user';

$stmt = $conn->prepare("INSERT INTO chat (id_user, sender, message) VALUES (?, ?, ?)");
$stmt->bind_param("iss", $id_user, $sender, $message);
$stmt->execute();
