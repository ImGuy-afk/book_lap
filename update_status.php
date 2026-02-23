<?php
require_once "config.php";
require_login();
if (!is_admin()) { die("Akses admin saja."); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id_booking'] ?? 0);
    $status = $_POST['status'] ?? 'pending';
    if (!in_array($status, ['pending','confirmed','cancel'])) {
        die("Status tidak valid.");
    }
    $stmt = $conn->prepare("UPDATE booking SET status=? WHERE id_booking=?");
    $stmt->bind_param("si", $status, $id);
    $stmt->execute();
    $stmt->close();
}
header("Location: admin.php");
