<?php
require_once "../config.php";
require_login();
if(!is_admin()) die("Akses khusus admin!");

// LOAD DOMPDF
require_once __DIR__ . "/../dompdf/autoload.inc.php";
use Dompdf\Dompdf;

$jenis = $_GET['jenis'] ?? 'harian';
$filter = $_GET['filter'] ?? '';

$sql = "";
$data = [];

if ($jenis == "harian") {
    if ($filter) {
        $sql = "SELECT tanggal_booking AS periode, SUM(total_bayar) AS total
                FROM booking
                WHERE status='confirmed' AND DATE(tanggal_booking)=?
                GROUP BY tanggal_booking";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $filter);
    } else {
        $sql = "SELECT tanggal_booking AS periode, SUM(total_bayar) AS total
                FROM booking
                WHERE status='confirmed'
                GROUP BY tanggal_booking";
        $stmt = $conn->prepare($sql);
    }
}
elseif ($jenis == "bulanan") {
    if ($filter) {
        [$y,$m] = explode("-", $filter);
        $sql = "SELECT CONCAT(YEAR(tanggal_booking), '-', LPAD(MONTH(tanggal_booking),2,'0')) AS periode,
                SUM(total_bayar) AS total
                FROM booking
                WHERE status='confirmed' AND YEAR(tanggal_booking)=? AND MONTH(tanggal_booking)=?
                GROUP BY periode";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $y, $m);
    } else {
        $sql = "SELECT CONCAT(YEAR(tanggal_booking), '-', LPAD(MONTH(tanggal_booking),2,'0')) AS periode,
                SUM(total_bayar) AS total
                FROM booking
                WHERE status='confirmed'
                GROUP BY periode";
        $stmt = $conn->prepare($sql);
    }
}
else { // tahunan
    if ($filter) {
        $sql = "SELECT YEAR(tanggal_booking) AS periode, SUM(total_bayar) AS total
                FROM booking
                WHERE status='confirmed' AND YEAR(tanggal_booking)=?
                GROUP BY periode";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $filter);
    } else {
        $sql = "SELECT YEAR(tanggal_booking) AS periode, SUM(total_bayar) AS total
                FROM booking
                WHERE status='confirmed'
                GROUP BY periode";
        $stmt = $conn->prepare($sql);
    }
}

$stmt->execute();
$res = $stmt->get_result();

$total = 0;
while ($row = $res->fetch_assoc()) {
    $data[] = $row;
    $total += $row['total'];
}

$html = "
<h2 style='text-align:center;'>Laporan Keuangan (".ucfirst($jenis).")</h2>
<table border='1' cellpadding='8' cellspacing='0' width='100%'>
<tr>
  <th>Periode</th>
  <th>Total</th>
</tr>";

foreach ($data as $d) {
    $html .= "
    <tr>
      <td>{$d['periode']}</td>
      <td>Rp ".number_format($d['total'],0,',','.')."</td>
    </tr>";
}

$html .= "
<tr>
  <th>Total Semua</th>
  <th>Rp ".number_format($total,0,',','.')."</th>
</tr>
</table>";

$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream("laporan.pdf", ["Attachment"=>1]);
exit;
