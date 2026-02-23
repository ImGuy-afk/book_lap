<?php
require_once "config.php";
require_login();
if(!is_admin()) die("Akses ditolak.");

$id = $_GET['id'] ?? 0;

$stmt = $conn->prepare("SELECT id_user, username, nama_lengkap, email, role, created_at 
                        FROM users WHERE id_user=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$user) {
    echo "User tidak ditemukan.";
    exit;
}
?>

<div><b>ID:</b> <?= $user['id_user'] ?></div>
<div><b>Username:</b> <?= htmlspecialchars($user['username']) ?></div>
<div><b>Nama Lengkap:</b> <?= htmlspecialchars($user['nama_lengkap']) ?></div>
<div><b>Email:</b> <?= htmlspecialchars($user['email']) ?></div>
<div><b>Role:</b> <?= htmlspecialchars($user['role']) ?></div>
<div><b>Daftar:</b> <?= $user['created_at'] ?></div>
