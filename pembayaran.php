<?php 
require_once "config.php";
require_login();

$id = intval($_GET['id'] ?? 0);
if (!$id) { header("Location: riwayat.php"); exit; }

$stmt = $conn->prepare("
  SELECT b.*, l.nama_lapangan, l.jenis, l.qr_image 
  FROM booking b 
  JOIN lapangan l ON b.id_lapangan = l.id_lapangan 
  WHERE b.id_booking = ? AND b.id_user = ?
");
$stmt->bind_param("ii", $id, $_SESSION['user']['id_user']);
$stmt->execute();
$booking = $stmt->get_result()->fetch_assoc();
if (!$booking) die("Booking tidak ditemukan.");
$stmt->close();

$total = "Rp " . number_format($booking['total_bayar'], 0, ',', '.');
?>

<?php include "header.php"; ?>

<div class="max-w-3xl mx-auto mt-10 bg-white rounded-2xl shadow-xl p-6">
  <h2 class="text-3xl font-bold text-center text-green-700 mb-6">Pembayaran Booking</h2>

  <!-- DETAIL BOOKING -->
  <div class="border border-gray-200 rounded-xl p-5 mb-6 bg-gray-50">
    <h3 class="text-xl font-semibold mb-3 text-gray-800 flex items-center gap-2">
      <i class="fa fa-file-text text-green-600"></i> Detail Booking
    </h3>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-gray-700">
      <p><b>Lapangan:</b> <?= htmlspecialchars($booking['nama_lapangan']) ?> (<?= htmlspecialchars($booking['jenis']) ?>)</p>
      <p><b>Tanggal:</b> <?= $booking['tanggal_booking'] ?></p>
      <p><b>Jam:</b> <?= $booking['jam_mulai'] ?> - <?= $booking['jam_selesai'] ?></p>
      <p><b>Total Bayar:</b> <span class="text-green-600 font-bold"><?= $total ?></span></p>
    </div>
  </div>

  <!-- QR PEMBAYARAN -->
  <div class="border border-gray-200 rounded-xl p-5 mb-6 bg-gray-50 text-center">
    <h3 class="text-xl font-semibold mb-3 text-gray-800 flex items-center justify-center gap-2">
      <i class="fa fa-qrcode text-green-600"></i> Scan QR Code Pembayaran
    </h3>

    <?php if (!empty($booking['qr_image'])): ?>
      <img src="<?= htmlspecialchars($booking['qr_image']) ?>" alt="QR Pembayaran"
           class="mx-auto w-64 h-64 border border-gray-200 p-2 rounded-lg bg-white shadow-md transition hover:scale-105 duration-300">
    <?php else: ?>
      <p class="text-gray-500">Belum ada QR pembayaran untuk lapangan ini.</p>
    <?php endif; ?>

    <p class="text-sm text-gray-500 mt-2">Gunakan aplikasi bank / e-wallet untuk scan & bayar sesuai nominal di atas.</p>
  </div>

  <!-- UPLOAD BUKTI PEMBAYARAN -->
  <div class="border border-gray-200 rounded-xl p-5 bg-gray-50">
    <h3 class="text-xl font-semibold mb-4 text-gray-800 flex items-center gap-2">
      <i class="fa fa-upload text-green-600"></i> Upload Bukti Pembayaran
    </h3>

    <form action="upload_pembayaran.php" method="post" enctype="multipart/form-data" class="space-y-4">
      <input type="hidden" name="id_booking" value="<?= $booking['id_booking'] ?>">
      <label class="block">
        <span class="text-sm font-medium text-gray-700">Upload Bukti (JPG/PNG)</span>
        <input type="file" name="bukti" accept="image/*" required class="mt-1 block w-full border rounded-md p-2">
      </label>
      <div class="flex justify-between items-center">
        <a href="riwayat.php" class="px-4 py-2 border rounded-md text-gray-600 hover:bg-gray-100 transition">← Kembali</a>
        <button type="submit" class="btn-primary px-6 py-2 rounded-md text-white bg-green-600 hover:bg-green-700 transition">
          Upload Bukti
        </button>
      </div>
    </form>
  </div>
</div>

<?php include "footer.php"; ?>
