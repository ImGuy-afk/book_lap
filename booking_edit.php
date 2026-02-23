<?php
require_once "config.php";
require_login();

if (!is_admin()) {
  header("Location: login.php?error=unauthorized");
  exit;
}

if (!isset($_GET['id'])) {
  header("Location: admin_dashboard.php");
  exit;
}

$id = intval($_GET['id']);

$stmt = $conn->prepare("
  SELECT b.*, u.username, u.email, l.nama_lapangan, l.jenis, l.harga_per_jam, l.id_lapangan 
  FROM booking b 
  JOIN users u ON b.id_user = u.id_user
  JOIN lapangan l ON b.id_lapangan = l.id_lapangan
  WHERE b.id_booking = ?
");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$booking = $result->fetch_assoc();

if (!$booking) {
  die("Data booking tidak ditemukan!");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $tanggal_booking = $_POST['tanggal_booking'];
  $jam_mulai = $_POST['jam_mulai'];
  $jam_selesai = $_POST['jam_selesai'];
  $status_booking = $_POST['status_booking'];
  $status_pembayaran = $_POST['status_pembayaran'];
  $harga_per_jam = $booking['harga_per_jam'];

  $mulai = strtotime($jam_mulai);
  $selesai = strtotime($jam_selesai);

  if ($selesai <= $mulai) {
    $error = "Jam selesai harus lebih besar dari jam mulai!";
  } else {
    $durasi_jam = ($selesai - $mulai) / 3600;
    $total_bayar = $durasi_jam * $harga_per_jam;

    $update = $conn->prepare("
      UPDATE booking 
      SET tanggal_booking = ?, jam_mulai = ?, jam_selesai = ?, 
          total_bayar = ?, status = ?, status_pembayaran = ? 
      WHERE id_booking = ?
    ");
    $update->bind_param("sssissi", $tanggal_booking, $jam_mulai, $jam_selesai, $total_bayar, $status_booking, $status_pembayaran, $id);

    if ($update->execute()) {
      header("Location: admin_dashboard.php?success=updated");
      exit;
    } else {
      $error = "Gagal memperbarui data!";
    }
  }
}
?>

<?php include "header.php"; ?>

<div class="container mx-auto px-4 py-10">
  <h2 class="text-3xl font-bold text-gray-800 mb-6 flex items-center gap-2">
    ✏️ Edit Booking (ID: <?= $booking['id_booking']; ?>)
  </h2>

  <?php if (isset($error)): ?>
    <div class="bg-red-100 text-red-700 p-3 rounded mb-4"><?= $error; ?></div>
  <?php endif; ?>

  <div class="bg-white shadow-lg rounded-2xl p-6">
    <form method="POST" class="space-y-5">

      <div>
        <label class="font-semibold text-gray-700 block mb-1">Nama User</label>
        <input type="text" value="<?= htmlspecialchars($booking['username']); ?>" class="w-full border rounded-lg p-2 bg-gray-100" readonly>
      </div>

      <div>
        <label class="font-semibold text-gray-700 block mb-1">Lapangan</label>
        <input type="text" value="<?= htmlspecialchars($booking['nama_lapangan']); ?>" class="w-full border rounded-lg p-2 bg-gray-100" readonly>
      </div>

      <div class="grid grid-cols-3 gap-4">
        <div>
          <label class="font-semibold text-gray-700 block mb-1">Tanggal Booking</label>
          <input type="date" name="tanggal_booking" value="<?= htmlspecialchars($booking['tanggal_booking']); ?>" class="w-full border rounded-lg p-2" required>
        </div>
        <div>
          <label class="font-semibold text-gray-700 block mb-1">Jam Mulai</label>
          <input type="time" id="jam_mulai" name="jam_mulai" value="<?= htmlspecialchars($booking['jam_mulai']); ?>" class="w-full border rounded-lg p-2" required>
        </div>
        <div>
          <label class="font-semibold text-gray-700 block mb-1">Jam Selesai</label>
          <input type="time" id="jam_selesai" name="jam_selesai" value="<?= htmlspecialchars($booking['jam_selesai']); ?>" class="w-full border rounded-lg p-2" required>
        </div>
      </div>

      <div>
        <label class="font-semibold text-gray-700 block mb-1">Harga per Jam</label>
        <input type="text" id="harga_per_jam" value="<?= $booking['harga_per_jam']; ?>" class="w-full border rounded-lg p-2 bg-gray-100" readonly>
      </div>

      <div>
        <label class="font-semibold text-gray-700 block mb-1">Total Bayar</label>
        <input type="text" id="total_bayar_display" value="Rp <?= number_format($booking['total_bayar'], 0, ',', '.'); ?>" class="w-full border rounded-lg p-2 bg-gray-100" readonly>
      </div>

      <div>
        <label class="font-semibold text-gray-700 block mb-2">Bukti Pembayaran / QR</label>
        <?php
        $bukti_path = !empty($booking['bukti_pembayaran'])
          ? 'uploads/bukti/' . $booking['bukti_pembayaran']
          : (!empty($booking['qr_image']) ? 'uploads/qr/' . $booking['qr_image'] : '');
        ?>
        <?php if (!empty($bukti_path) && file_exists($bukti_path)): ?>
          <img src="<?= htmlspecialchars($bukti_path); ?>" width="200" class="rounded-lg border shadow mb-2">
        <?php else: ?>
          <p class="italic text-gray-500">Tidak ada bukti pembayaran.</p>
        <?php endif; ?>
      </div>

      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="font-semibold text-gray-700 block mb-1">Status Booking</label>
          <select name="status_booking" class="w-full border rounded-lg p-2">
            <option value="pending" <?= $booking['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
            <option value="confirmed" <?= $booking['status'] === 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
            <option value="cancelled" <?= $booking['status'] === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
          </select>
        </div>

        <div>
          <label class="font-semibold text-gray-700 block mb-1">Status Pembayaran</label>
          <select name="status_pembayaran" class="w-full border rounded-lg p-2">
            <option value="belum" <?= $booking['status_pembayaran'] === 'belum' ? 'selected' : ''; ?>>Belum</option>
            <option value="menunggu" <?= $booking['status_pembayaran'] === 'menunggu' ? 'selected' : ''; ?>>Menunggu</option>
            <option value="sudah" <?= $booking['status_pembayaran'] === 'sudah' ? 'selected' : ''; ?>>Sudah</option>
          </select>
        </div>
      </div>

      <div class="flex justify-between mt-6">
        <a href="admin_dashboard.php" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">⬅ Kembali</a>
        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">💾 Simpan Perubahan</button>
      </div>
    </form>
  </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
  const jamMulai = document.getElementById("jam_mulai");
  const jamSelesai = document.getElementById("jam_selesai");
  const hargaPerJam = parseFloat(document.getElementById("harga_per_jam").value);
  const totalDisplay = document.getElementById("total_bayar_display");

  function hitungTotal() {
    const mulai = jamMulai.value;
    const selesai = jamSelesai.value;
    if (!mulai || !selesai) return;

    const start = new Date(`1970-01-01T${mulai}:00`);
    const end = new Date(`1970-01-01T${selesai}:00`);

    let durasi = (end - start) / (1000 * 60 * 60);

    if (durasi > 0) {
      const total = durasi * hargaPerJam;
      totalDisplay.value = "Rp " + total.toLocaleString('id-ID');
    } else {
      totalDisplay.value = "Durasi tidak valid";
    }
  }

  jamMulai.addEventListener("change", hitungTotal);
  jamSelesai.addEventListener("change", hitungTotal);
});
</script>

<?php include "footer.php"; ?>
