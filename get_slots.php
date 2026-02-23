<?php
require_once "config.php";
require_login();

// params: id_lapangan, tanggal (YYYY-MM-DD)
// optional: price_only=1 -> return harga only

$id_lapangan = intval($_GET['id_lapangan'] ?? 0);
$tanggal = $_GET['tanggal'] ?? null;
$price_only = isset($_GET['price_only']) && $_GET['price_only'] == '1';

header('Content-Type: application/json');

if (!$id_lapangan) {
    echo json_encode(['error'=>'missing id_lapangan']);
    exit;
}

// fetch price
$stmt = $conn->prepare("SELECT harga_per_jam FROM lapangan WHERE id_lapangan = ?");
$stmt->bind_param("i", $id_lapangan);
$stmt->execute();
$r = $stmt->get_result()->fetch_assoc();
$stmt->close();
$harga = $r['harga_per_jam'] ?? 0;

if ($price_only) {
    echo json_encode(['harga'=>$harga]);
    exit;
}

if (!$tanggal) {
    echo json_encode(['error'=>'missing tanggal']);
    exit;
}

// get bookings for that lapangan & date
$stmt = $conn->prepare("SELECT jam_mulai, jam_selesai, id_user FROM booking WHERE id_lapangan = ? AND tanggal_booking = ?");
$stmt->bind_param("is", $id_lapangan, $tanggal);
$stmt->execute();
$res = $stmt->get_result();
$occupied = [];
while ($b = $res->fetch_assoc()) {
    $occupied[] = ['jam_mulai'=>$b['jam_mulai'], 'jam_selesai'=>$b['jam_selesai'], 'id_user'=>$b['id_user']];
}
$stmt->close();

echo json_encode(['harga'=>$harga, 'occupied'=>$occupied]);
exit;
