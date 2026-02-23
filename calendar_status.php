<?php
require_once "config.php";

$id_lapangan = intval($_GET['id_lapangan'] ?? 0);
$month = intval($_GET['month'] ?? date('m'));
$year = intval($_GET['year'] ?? date('Y'));

$firstDay = strtotime("$year-$month-01");
$daysInMonth = date("t", $firstDay);

// Nama Bulan Indonesia
$bulanIndo = [
    1=>"Januari", 2=>"Februari", 3=>"Maret", 4=>"April",
    5=>"Mei", 6=>"Juni", 7=>"Juli", 8=>"Agustus",
    9=>"September", 10=>"Oktober", 11=>"November", 12=>"Desember"
];

$monthName = $bulanIndo[intval($month)];
$startDay = date('w', $firstDay); // 0 = Minggu

// ambil data booking jumlah slot per tanggal
$stmt = $conn->prepare("
    SELECT tanggal_booking, COUNT(*) AS jml
    FROM booking
    WHERE id_lapangan = ?
    AND MONTH(tanggal_booking) = ?
    AND YEAR(tanggal_booking) = ?
    GROUP BY tanggal_booking
");
$stmt->bind_param("iii", $id_lapangan, $month, $year);
$stmt->execute();
$q = $stmt->get_result();

$booked = [];
while ($r = $q->fetch_assoc()) {
    $booked[$r['tanggal_booking']] = $r['jml'];
}

// total slot booking / hari (07.00–22.00)
$totalSlots = 15;

$days = [];
for ($d = 1; $d <= $daysInMonth; $d++) {
    $date = sprintf("%04d-%02d-%02d", $year, $month, $d);

    if (!isset($booked[$date])) {
        $status = "available";
    } elseif ($booked[$date] >= $totalSlots) {
        $status = "full";
    } else {
        $status = "partial";
    }

    $days[] = [
        "day" => $d,
        "status" => $status
    ];
}

echo json_encode([
    "month_name" => $monthName,
    "year" => $year,
    "start_day" => $startDay,
    "days" => $days
], JSON_PRETTY_PRINT);
