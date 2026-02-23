<?php
require_once "config.php";
require_login();

// Pastikan hanya user biasa yang bisa akses
if (!is_user()) {
    header("Location: login.php?error=unauthorized");
    exit;
}

$page_title = "Dashboard Saya";
include "header.php";

// Ambil data booking berdasarkan username user login
$username = $_SESSION['user']['username'];

$stmt = $conn->prepare("
    SELECT b.*, u.nama_lengkap, l.nama_lapangan 
    FROM booking b
    JOIN users u ON b.id_user = u.id_user
    JOIN lapangan l ON b.id_lapangan = l.id_lapangan
    WHERE u.username = ?
    ORDER BY b.tanggal_booking DESC, b.jam_mulai ASC
");

$stmt->bind_param("s", $username);
$stmt->execute();
$res = $stmt->get_result();
$bookings = $res->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>

<div class="container mx-auto py-10">
  <h1 class="text-3xl font-bold mb-8 text-gray-800">🏆 Dashboard Saya</h1>

  <!-- Tombol Chat Admin -->
  <a href="chat.php" class="inline-block bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg mb-4">
    💬 Chat Admin
  </a>

  <?php if (empty($bookings)): ?>
    <div class="bg-yellow-50 text-yellow-700 p-4 rounded-lg shadow text-center">
      Anda belum memiliki booking. Yuk <a href="lapangan.php" class="underline text-green-700">pesan lapangan</a> sekarang!
    </div>
  <?php else: ?>
    <div class="overflow-x-auto bg-white shadow rounded-xl">
      <table class="min-w-full border-collapse text-sm" id="bookingTable">
        <thead class="bg-green-600 text-white">
          <tr>
            <th class="p-3 text-left">Lapangan</th>
            <th class="p-3 text-left">Tanggal</th>
            <th class="p-3 text-left">Jam</th>
            <th class="p-3 text-left">Total Bayar</th>
            <th class="p-3 text-left">Status</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($bookings as $b): ?>
            <?php
              $status = strtolower($b['status']);
              $class = match($status) {
                  'pending'   => 'bg-yellow-100 text-yellow-700',
                  'confirmed' => 'bg-green-100 text-green-700',
                  'cancelled' => 'bg-red-100 text-red-700',
                  default     => 'bg-gray-100 text-gray-600'
              };
            ?>
            <tr class="border-b hover:bg-gray-50 transition">
              <td class="p-3 font-medium"><?= htmlspecialchars($b['nama_lapangan']); ?></td>
              <td class="p-3"><?= htmlspecialchars(date('d M Y', strtotime($b['tanggal_booking']))); ?></td>
              <td class="p-3"><?= htmlspecialchars($b['jam_mulai']." - ".$b['jam_selesai']); ?></td>
              <td class="p-3 font-semibold text-green-600">
                Rp <?= number_format($b['total_bayar'],0,',','.'); ?>
              </td>
              <td class="p-3">
                <span class="px-3 py-1 rounded-full text-xs font-medium <?= $class; ?>">
                  <?= ucfirst($status); ?>
                </span>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>

<?php include "footer.php"; ?>
