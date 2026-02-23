<?php
require_once "config.php";
require_login();
if (!is_admin()) die("Akses ditolak.");

$id = intval($_GET['id'] ?? 0);
if (!$id) { header("Location: admin_dashboard.php"); exit; }

// Ambil data booking tanpa membatasi id_user (karena admin)
$stmt = $conn->prepare("
  SELECT b.*, l.nama_lapangan, l.jenis, l.qr_image, u.nama_lengkap 
  FROM booking b
  JOIN lapangan l ON b.id_lapangan = l.id_lapangan
  JOIN users u ON b.id_user = u.id_user
  WHERE b.id_booking = ?
");
$stmt->bind_param("i", $id);
$stmt->execute();
$booking = $stmt->get_result()->fetch_assoc();

if (!$booking) {
    die("Booking tidak ditemukan.");
}

$total = "Rp " . number_format($booking['total_bayar'], 0, ',', '.');
?>

<?php include "header.php"; ?>

<div class="max-w-3xl mx-auto mt-10 bg-white rounded-2xl shadow-xl p-6">
  <h2 class="text-3xl font-bold text-center text-green-700 mb-6">Pembayaran Booking (Admin)</h2>

  <!-- DETAIL BOOKING -->
  <div class="border border-gray-200 rounded-xl p-5 mb-6 bg-gray-50">
    <h3 class="text-xl font-semibold mb-3 text-gray-800">Detail Booking</h3>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-gray-700">
      <p><b>Pemesan:</b> <?= $booking['nama_lengkap'] ?></p>
      <p><b>Lapangan:</b> <?= $booking['nama_lapangan'] ?> (<?= $booking['jenis'] ?>)</p>
      <p><b>Tanggal:</b> <?= $booking['tanggal_booking'] ?></p>
      <p><b>Jam:</b> <?= $booking['jam_mulai'] ?> - <?= $booking['jam_selesai'] ?></p>
      <p><b>Total Bayar:</b> <span class="text-green-600 font-bold"><?= $total ?></span></p>
    </div>
  </div>

  <!-- QR PEMBAYARAN -->
  <div class="border border-gray-200 rounded-xl p-5 mb-6 bg-gray-50 text-center">
    <h3 class="text-xl font-semibold mb-3 text-gray-800">QR Pembayaran</h3>

    <?php if (!empty($booking['qr_image'])): ?>
      <img src="<?= $booking['qr_image'] ?>"
           class="mx-auto w-64 h-64 border p-2 rounded-lg bg-white shadow-md">
    <?php else: ?>
      <p class="text-gray-500">Tidak ada QR pembayaran untuk lapangan ini.</p>
    <?php endif; ?>
  </div>

  <!-- UPLOAD BUKTI PEMBAYARAN (ADMIN) -->
  <div class="border border-gray-200 rounded-xl p-5 bg-gray-50">
    <h3 class="text-xl font-semibold mb-4 text-gray-800">Upload Bukti Pembayaran</h3>

    <form action="upload_pembayaran_admin.php" method="post" enctype="multipart/form-data" class="space-y-4">
      <input type="hidden" name="id_booking" value="<?= $booking['id_booking'] ?>">

      <label class="block">
        <span class="text-sm font-medium text-gray-700">Upload Bukti (JPG/PNG)</span>
        <input type="file" name="bukti" accept="image/*" required class="mt-1 block w-full border rounded-md p-2">
      </label>

      <div class="flex justify-between items-center">
        <a href="admin_dashboard.php" class="px-4 py-2 border rounded-md text-gray-600 hover:bg-gray-100">← Kembali</a>
        <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded-md hover:bg-green-700">
          Upload Bukti
        </button>
      </div>
    </form>
  </div>
</div>

<?php include "footer.php"; ?>
