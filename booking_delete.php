<?php
require_once "config.php";
require_login();

if (!is_admin()) {
    die("Akses ditolak.");
}

$id = $_GET['id'] ?? 0;

$stmt = $conn->prepare("DELETE FROM booking WHERE id_booking=?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: admin_dashboard.php");
exit;
