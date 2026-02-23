<?php
require_once "../config.php";
require_login();
if (!is_admin()) die("Akses ditolak.");

require "../dompdf/autoload.inc.php";
use Dompdf\Dompdf;

$dompdf = new Dompdf();

$q = $conn->query("SELECT id_user, username, nama_lengkap, email, role, created_at FROM users ORDER BY id_user DESC");

$html = "
<h2 style='text-align:center;'>Laporan Data User</h2>
<table border='1' cellspacing='0' cellpadding='5' width='100%'>
<tr>
<th>ID</th>
<th>Username</th>
<th>Nama Lengkap</th>
<th>Email</th>
<th>Role</th>
<th>Tanggal Daftar</th>
</tr>
";

while ($u = $q->fetch_assoc()) {
    $html .= "
    <tr>
        <td>{$u['id_user']}</td>
        <td>{$u['username']}</td>
        <td>{$u['nama_lengkap']}</td>
        <td>{$u['email']}</td>
        <td>{$u['role']}</td>
        <td>{$u['created_at']}</td>
    </tr>";
}

$html .= "</table>";

$dompdf->loadHtml($html);
$dompdf->setPaper("A4", "portrait");
$dompdf->render();
$dompdf->stream("data_user.pdf", ["Attachment" => true]);
