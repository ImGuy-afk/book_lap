<?php
require_once "config.php";
require_login();
$page_title = "Riwayat Booking";

// ambil booking user
$stmt = $conn->prepare("
  SELECT b.*, l.nama_lapangan, l.jenis
  FROM booking b JOIN lapangan l ON l.id_lapangan=b.id_lapangan
  WHERE b.id_user = ? ORDER BY b.tanggal_booking DESC, b.jam_mulai DESC
");
$stmt->bind_param("i", $_SESSION['user']['id_user']);
$stmt->execute();
$res = $stmt->get_result();

include "header.php";
?>

<div class="max-w-5xl mx-auto mt-10">
  <div class="bg-white p-6 rounded-xl shadow-lg">
    <h2 class="text-2xl font-bold mb-6 flex items-center gap-2">
      <span class="text-green-600 text-3xl">📜</span> Riwayat Booking Saya
    </h2>

    <?php if ($res->num_rows === 0): ?>
      <div class="p-6 text-center text-gray-600">
        <img src="assets/empty.png" class="mx-auto w-40 opacity-80 mb-3">
        <p class="text-lg font-medium">Belum ada riwayat booking.</p>
        <a href="lapangan.php" class="mt-4 inline-block px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg">
          Booking Sekarang
        </a>
      </div>
    <?php else: ?>

    <div class="overflow-x-auto">
      <table class="min-w-full border-collapse text-sm">
        <thead>
          <tr class="bg-gray-100 text-gray-700 border-b">
            <th class="py-3 px-4 text-left">Tanggal</th>
            <th class="px-4 text-left">Lapangan</th>
            <th class="px-4 text-left">Jam</th>
            <th class="px-4 text-left">Total Bayar</th>
            <th class="px-4 text-center">Status</th>
          </tr>
        </thead>
        <tbody>
          <?php while($r = $res->fetch_assoc()): ?>
            <tr class="border-b hover:bg-gray-50 transition">
              <td class="py-3 px-4 font-medium"><?= htmlspecialchars($r['tanggal_booking']) ?></td>
              <td class="px-4">
                <span class="font-semibold text-gray-800"><?= htmlspecialchars($r['nama_lapangan']) ?></span>
                <div class="text-xs text-gray-500">(<?= htmlspecialchars($r['jenis']) ?>)</div>
              </td>
              <td class="px-4"><?= htmlspecialchars(substr($r['jam_mulai'],0,5)) ?> - <?= htmlspecialchars(substr($r['jam_selesai'],0,5)) ?></td>
              <td class="px-4 font-semibold text-green-600">Rp <?= number_format($r['total_bayar'],0,',','.') ?></td>
              <td class="px-4 text-center">
                <?php
                  $s = $r['status'];
                  $cls = 'bg-yellow-100 text-yellow-800';
                  if($s=='confirmed') $cls = 'bg-green-100 text-green-800';
                  if($s=='cancel') $cls = 'bg-red-100 text-red-800';
                ?>
                <span class="px-3 py-1 rounded-full text-xs font-semibold <?= $cls ?>"><?= ucfirst($s) ?></span>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>

    <?php endif; ?>
  </div>
</div>

<?php include "footer.php"; ?>
