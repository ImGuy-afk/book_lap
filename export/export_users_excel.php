<?php
require_once "../config.php";
require_login();
if (!is_admin()) die("Akses ditolak.");

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=data_user.xls");

$q = $conn->query("SELECT id_user, username, nama_lengkap, email, role, created_at FROM users ORDER BY id_user DESC");

echo "<table border='1'>";
echo "<tr>
        <th>ID</th>
        <th>Username</th>
        <th>Nama Lengkap</th>
        <th>Email</th>
        <th>Role</th>
        <th>Created At</th>
      </tr>";

while ($u = $q->fetch_assoc()) {
    echo "<tr>
            <td>{$u['id_user']}</td>
            <td>{$u['username']}</td>
            <td>{$u['nama_lengkap']}</td>
            <td>{$u['email']}</td>
            <td>{$u['role']}</td>
            <td>{$u['created_at']}</td>
          </tr>";
}

echo "</table>";
