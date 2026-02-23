<?php
require_once "config.php";
require_login();

if (!is_admin()) {
    header("Location: index.php");
    exit;
}

// Pastikan ada ID
if (!isset($_GET['id'])) {
    header("Location: users.php?error=1");
    exit;
}

$id = intval($_GET['id']);

// Jangan biarkan admin menghapus dirinya sendiri (opsional)
if ($id == $_SESSION['user']['id_user']) {
    header("Location: users.php?self_delete=1");
    exit;
}

/* ===========================
   DELETE RELATED DATA
=========================== */

// Hapus pesan di tabel messages (kalau ada)
$conn->query("DELETE FROM messages WHERE id_user = $id");


// Hapus booking user (jika tabel ada)
$conn->query("DELETE FROM booking WHERE id_user = $id");

// Hapus user
$conn->query("DELETE FROM users WHERE id_user = $id");

/* ===========================
   REDIRECT KEMBALI
=========================== */

header("Location: users.php?deleted=1");
exit;
