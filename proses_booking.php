<?php
require_once "config.php";
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { 
    header("Location: booking.php"); 
    exit; 
}

// ===== FIX PENTING DI SINI =====
// Admin selalu booking atas nama admin sendiri
if ($_SESSION['user']['role'] === 'admin') {
    $id_user = $_SESSION['user']['id_user'];
} else {
    $id_user = $_SESSION['user']['id_user']; 
}
// ================================

$id_lap = intval($_POST['id_lapangan'] ?? 0);
$tanggal = trim($_POST['tanggal_booking'] ?? '');
$jm = trim($_POST['jam_mulai'] ?? '');
$js = trim($_POST['jam_selesai'] ?? '');
$total_bayar_form = floatval($_POST['total_bayar'] ?? 0);

// Validasi
if (!$id_lap || !$tanggal || !$jm || !$js) {
    die("Data booking tidak lengkap!");
}

// Ambil harga lapangan
$stmt = $conn->prepare("SELECT harga_per_jam FROM lapangan WHERE id_lapangan = ?");
$stmt->bind_param("i", $id_lap);
$stmt->execute();
$res = $stmt->get_result();
if (!($row = $res->fetch_assoc())) {
    die("Lapangan tidak ditemukan.");
}
$harga = (float)$row['harga_per_jam'];
$stmt->close();

// Hitung total bayar
function toMinutes($t){ list($h,$m)=explode(':',$t); return $h*60+$m; }
$dur_menit = toMinutes($js) - toMinutes($jm);
if ($dur_menit <= 0) die("Jam selesai harus lebih besar dari jam mulai.");

$total = ($dur_menit/60) * $harga;

// Cek bentrok
$cek = $conn->prepare("
    SELECT 1 FROM booking 
    WHERE id_lapangan = ? AND tanggal_booking = ? 
    AND (
        (jam_mulai <= ? AND jam_selesai > ?) OR
        (jam_mulai < ? AND jam_selesai >= ?)
    )
");
$cek->bind_param("isssss", $id_lap, $tanggal, $jm, $jm, $js, $js);
$cek->execute();
if ($cek->get_result()->num_rows > 0) {
    echo "<script>alert('Waktu ini sudah dibooking, pilih waktu lain!'); history.back();</script>";
    exit;
}
$cek->close();

// Simpan booking
$stmt = $conn->prepare("INSERT INTO booking (id_user, id_lapangan, tanggal_booking, jam_mulai, jam_selesai, total_bayar, status, status_pembayaran) VALUES (?,?,?,?,?,?, 'pending', 'belum')");
$stmt->bind_param("iisssd", $id_user, $id_lap, $tanggal, $jm, $js, $total);
$stmt->execute();
$id_booking = $stmt->insert_id;
$stmt->close();

echo "<script>
    alert('Booking berhasil! Silakan lanjut ke pembayaran.');
    window.location='pembayaran.php?id=$id_booking';
</script>";
exit;
?>
