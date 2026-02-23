<?php
require_once "config.php";
require_login();
if (!is_admin()) die("Akses ditolak.");

$id = intval($_GET['id'] ?? 0);

$q = $conn->prepare("SELECT gambar FROM lapangan WHERE id_lapangan=?");
$q->bind_param("i", $id);
$q->execute();
$r = $q->get_result()->fetch_assoc();

if ($r && $r['gambar'] && file_exists("images/lapangan/" . $r['gambar'])) {
    unlink("images/lapangan/" . $r['gambar']);
}

$stmt = $conn->prepare("DELETE FROM lapangan WHERE id_lapangan=?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: lapangan.php?msg=deleted");
exit;
