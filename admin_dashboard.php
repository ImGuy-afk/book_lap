<?php 
require_once "config.php";
require_login();

// Pastikan hanya admin yang bisa mengakses
if (!is_admin()) {
    header("Location: login.php?error=unauthorized");
    exit;
}

$page_title = "Dashboard Admin";
include "header.php";

// Ambil semua data booking + relasi dengan user & lapangan
$sql = "SELECT b.*, u.nama_lengkap, l.nama_lapangan 
        FROM booking b
        JOIN users u ON b.id_user = u.id_user
        JOIN lapangan l ON b.id_lapangan = l.id_lapangan
        ORDER BY b.tanggal_booking DESC, b.jam_mulai ASC";

$res = $conn->query($sql);
$bookings = [];
while ($r = $res->fetch_assoc()) {
    $bookings[] = $r;
}
?>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="container mx-auto py-10">
  <h1 class="text-3xl font-bold mb-8 text-gray-800">📊 Dashboard Admin</h1>

  <!-- Tombol Tambah & Logout -->
  <div class="mb-6 flex justify-between items-center">
    <a href="booking_create.php"
       class="px-4 py-2 rounded bg-green-600 hover:bg-green-700 text-white">+ Tambah Booking</a>
    
    <div class="flex gap-2">
      <a href="logout.php" 
         class="px-4 py-2 rounded bg-red-600 hover:bg-red-700 text-white">Logout</a>
    </div>
  </div>

  <!-- Tabel Booking -->
  <div class="overflow-x-auto bg-white shadow-lg rounded-xl border border-gray-200">
    <table class="min-w-full border-collapse text-sm">
      <thead class="bg-green-600 text-white">
        <tr>
          <th class="p-3 text-left">User</th>
          <th class="p-3 text-left">Lapangan</th>
          <th class="p-3 text-left">Tanggal</th>
          <th class="p-3 text-left">Jam</th>
          <th class="p-3 text-left">Total Bayar</th>
          <th class="p-3 text-left">Bukti / QR</th>
          <th class="p-3 text-left">Status Booking</th>
          <th class="p-3 text-left">Status Pembayaran</th>
          <th class="p-3 text-left">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($bookings)): ?>
          <tr>
            <td colspan="9" class="text-center p-5 text-gray-500">Belum ada data booking.</td>
          </tr>
        <?php else: ?>
          <?php foreach($bookings as $b): ?>
            <?php 
              // Status Booking
              $status_booking = strtolower(trim($b['status'] ?? 'pending'));
              switch ($status_booking) {
                case 'pending': $class_booking = 'bg-yellow-100 text-yellow-700'; break;
                case 'confirmed': $class_booking = 'bg-green-100 text-green-700'; break;
                case 'cancelled': $class_booking = 'bg-red-100 text-red-700'; break;
                default: $class_booking = 'bg-gray-100 text-gray-700';
              }

              // Status Pembayaran
              $status_bayar = strtolower(trim($b['status_pembayaran'] ?? 'belum'));
              switch ($status_bayar) {
                case 'sudah': $class_bayar = 'bg-green-100 text-green-700'; break;
                case 'menunggu': $class_bayar = 'bg-yellow-100 text-yellow-700'; break;
                case 'belum': $class_bayar = 'bg-red-100 text-red-700'; break;
                default: $class_bayar = 'bg-gray-100 text-gray-700';
              }

              // Path QR / Bukti pembayaran
              $qr_path = !empty($b['bukti_pembayaran'])
                        ? 'uploads/bukti/' . $b['bukti_pembayaran']
                        : (!empty($b['qr_code']) ? 'images/qr/' . $b['qr_code'] : null);
            ?>
            <tr class="border-b hover:bg-gray-50 transition">
              <td class="p-3"><?= htmlspecialchars($b['nama_lengkap']); ?></td>
              <td class="p-3"><?= htmlspecialchars($b['nama_lapangan']); ?></td>
              <td class="p-3"><?= htmlspecialchars($b['tanggal_booking']); ?></td>
              <td class="p-3"><?= htmlspecialchars($b['jam_mulai']." - ".$b['jam_selesai']); ?></td>

              <td class="p-3 font-semibold text-green-600">
                Rp <?= number_format($b['total_bayar'], 0, ',', '.'); ?>
              </td>

              <td class="p-3 text-center">
                <?php if ($qr_path && file_exists($qr_path)): ?>
                  <img src="<?= htmlspecialchars($qr_path); ?>" width="80" class="rounded shadow mx-auto">
                <?php else: ?>
                  <span class="text-gray-400 italic">Tidak ada bukti</span>
                <?php endif; ?>
              </td>

              <td class="p-3">
                <span class="px-3 py-1 rounded-full text-xs font-medium <?= $class_booking; ?>">
                  <?= ucfirst($status_booking); ?>
                </span>
              </td>

              <td class="p-3">
                <span class="px-3 py-1 rounded-full text-xs font-medium <?= $class_bayar; ?>">
                  <?= ucfirst($status_bayar); ?>
                </span>
              </td>

              <td class="p-3 flex flex-wrap gap-2">

                <!-- EDIT -->
                <a href="booking_edit.php?id=<?= $b['id_booking']; ?>"
                   class="px-3 py-1 rounded bg-blue-500 hover:bg-blue-600 text-white text-xs">Edit</a>

                <!-- DELETE pakai SWEETALERT -->
                <button 
                  class="btn-delete px-3 py-1 rounded bg-red-500 hover:bg-red-600 text-white text-xs"
                  data-id="<?= $b['id_booking']; ?>">
                  Delete
                </button>

                <!-- CHAT -->
                <a href="chat.php?user_id=<?= $b['id_user']; ?>"
                   class="px-3 py-1 rounded bg-green-600 hover:bg-green-700 text-white text-xs">💬 Chat</a>

              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- SWEETALERT DELETE SCRIPT -->
<script>
document.querySelectorAll('.btn-delete').forEach(btn => {
    btn.addEventListener('click', function () {
        const id = this.getAttribute('data-id');

        Swal.fire({
            title: "Hapus Booking?",
            text: "Data yang dihapus tidak dapat dikembalikan!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d33",
            cancelButtonColor: "#3085d6",
            confirmButtonText: "Ya, hapus!",
            cancelButtonText: "Batal",
            background: "#ffffff",
            backdrop: `rgba(0,0,0,0.4)`
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = "booking_delete.php?id=" + id;
            }
        });
    });
});
</script>

<?php include "footer.php"; ?>
