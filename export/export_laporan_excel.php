<?php
require_once "../config.php";
require_login();
if (!is_admin()) die("Akses ditolak.");

$jenis  = $_GET["jenis"] ?? "harian";
$filter = $_GET["filter"] ?? "";

// Nama file
$filename = "laporan_keuangan_{$jenis}.xls";

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename={$filename}");

echo "<table border='1'>";
echo "<tr>
        <th>Periode</th>
        <th>Total Pendapatan</th>
      </tr>";

$sql = "";
$params = [];

// ============================
//  HARIAN
// ============================
if ($jenis === "harian") {
    if ($filter) {
        $sql = "SELECT tanggal_booking AS periode, SUM(total_bayar) AS total
                FROM booking
                WHERE status='confirmed' AND DATE(tanggal_booking)=?
                GROUP BY tanggal_booking";
        $params[] = $filter;
    } else {
        $sql = "SELECT tanggal_booking AS periode, SUM(total_bayar) AS total
                FROM booking
                WHERE status='confirmed'
                GROUP BY tanggal_booking
                ORDER BY tanggal_booking DESC";
    }
}

// ============================
//  BULANAN
// ============================
elseif ($jenis === "bulanan") {

    if ($filter) {
        [$y, $m] = explode("-", $filter);
        $sql = "SELECT CONCAT(YEAR(tanggal_booking), '-', LPAD(MONTH(tanggal_booking),2,'0')) AS periode,
                SUM(total_bayar) AS total
                FROM booking
                WHERE status='confirmed' AND YEAR(tanggal_booking)=? AND MONTH(tanggal_booking)=?
                GROUP BY periode";
        $params = [$y, $m];
    } else {
        $sql = "SELECT CONCAT(YEAR(tanggal_booking), '-', LPAD(MONTH(tanggal_booking),2,'0')) AS periode,
                SUM(total_bayar) AS total
                FROM booking
                WHERE status='confirmed'
                GROUP BY periode
                ORDER BY periode DESC";
    }
}

// ============================
//  TAHUNAN
// ============================
else {
    if ($filter) {
        $sql = "SELECT YEAR(tanggal_booking) AS periode, SUM(total_bayar) AS total
                FROM booking
                WHERE status='confirmed' AND YEAR(tanggal_booking)=?
                GROUP BY periode";
        $params[] = $filter;
    } else {
        $sql = "SELECT YEAR(tanggal_booking) AS periode, SUM(total_bayar) AS total
                FROM booking
                WHERE status='confirmed'
                GROUP BY periode
                ORDER BY periode DESC";
    }
}

$stmt = $conn->prepare($sql);

if (!empty($params)) {
    $types = str_repeat("i", count($params));
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$res = $stmt->get_result();

$total_semua = 0;

while ($row = $res->fetch_assoc()) {
    $total_semua += $row["total"];

    echo "<tr>
            <td>{$row['periode']}</td>
            <td>Rp " . number_format($row['total'], 0, ',', '.') . "</td>
          </tr>";
}

echo "<tr style='font-weight:bold; background:#f2f2f2;'>
        <td>Total Semua</td>
        <td>Rp " . number_format($total_semua, 0, ',', '.') . "</td>
      </tr>";

echo "</table>";
exit;
