<?php
require_once "config.php";
require_admin();

$id = intval($_GET['id'] ?? 0);
$status = $_GET['status'] ?? 'belum';
if (!$id) exit("ID tidak valid");

$stmt = $conn->prepare("UPDATE booking SET status_pembayaran=? WHERE id_booking=?");
$stmt->bind_param("si", $status, $id);
$stmt->execute();
$stmt->close();

header("Location: admin_pembayaran.php");
exit;
?>
