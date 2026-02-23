<?php
require_once "config.php";
require_login();
if (!is_admin()) die("Akses ditolak.");

$selected_lapangan = intval($_GET['id_lapangan'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_user = intval($_POST['id_user']);
    $id_lapangan = intval($_POST['id_lapangan']);
    $tanggal = $_POST['tanggal_booking'];
    $jam_mulai = $_POST['jam_mulai'];
    $jam_selesai = $_POST['jam_selesai'];

    // VALIDASI SERVER-SIDE (backup)
    if (!$id_user || !$id_lapangan || !$tanggal || !$jam_mulai || !$jam_selesai) {
        die("Data tidak lengkap.");
    }

    $durasi = (strtotime($jam_selesai) - strtotime($jam_mulai)) / 3600;
    if ($durasi <= 0) die("Durasi harus lebih dari 0 jam.");

    // CEK BENTROK JADWAL
    $check = $conn->prepare("
        SELECT 1 FROM booking
        WHERE id_lapangan = ?
        AND tanggal_booking = ?
        AND (
            (jam_mulai < ? AND jam_selesai > ?)
            OR (jam_mulai < ? AND jam_selesai > ?)
            OR (jam_mulai >= ? AND jam_selesai <= ?)
        ) LIMIT 1
    ");
    $check->bind_param(
        "isssssss",
        $id_lapangan, $tanggal,
        $jam_selesai, $jam_selesai,
        $jam_mulai, $jam_mulai,
        $jam_mulai, $jam_selesai
    );
    $check->execute();

    if ($check->get_result()->num_rows > 0) {
        echo "<script>alert('Jadwal bentrok, pilih jam lain'); history.back();</script>";
        exit;
    }
    $check->close();

    // AMBIL HARGA
    $stmt = $conn->prepare("SELECT harga_per_jam FROM lapangan WHERE id_lapangan = ?");
    $stmt->bind_param("i", $id_lapangan);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    if (!$row) die("Lapangan tidak ditemukan.");

    $total = ((float)$row['harga_per_jam']) * $durasi;

    // INSERT BOOKING
    $ins = $conn->prepare("
        INSERT INTO booking
        (id_user, id_lapangan, tanggal_booking, jam_mulai, jam_selesai, total_bayar, status, status_pembayaran, dibuat_oleh, created_at)
        VALUES (?, ?, ?, ?, ?, ?, 'confirmed', 'sudah', 'admin', NOW())
    ");
    $ins->bind_param("iisssd", $id_user, $id_lapangan, $tanggal, $jam_mulai, $jam_selesai, $total);
    $ins->execute();

    header("Location: admin_dashboard.php?msg=booking_created");
    exit;
}

$users_q = $conn->query("SELECT id_user, nama_lengkap FROM users WHERE role = 'user' ORDER BY nama_lengkap");
$lapangan_q = $conn->query("SELECT id_lapangan, nama_lapangan FROM lapangan ORDER BY nama_lapangan");

$page_title = "Tambah Booking (Admin)";
include "header.php";
?>

<div class="max-w-3xl mx-auto mt-8">
  <div class="bg-white p-6 rounded-xl shadow">
    <h2 class="text-2xl font-semibold mb-4">Tambah Booking (Admin)</h2>

    <!-- ================= FORM ================= -->
    <form method="POST" class="space-y-4">

      <div>
        <label class="text-sm font-medium">User Pemesan</label>
        <select name="id_user" class="w-full border rounded p-2" required>
          <option value="">-- Pilih User --</option>
          <?php while ($u = $users_q->fetch_assoc()): ?>
            <option value="<?= $u['id_user'] ?>">
              <?= htmlspecialchars($u['nama_lengkap']) ?>
            </option>
          <?php endwhile; ?>
        </select>
      </div>

      <div class="grid sm:grid-cols-2 gap-3">
        <div>
          <label class="text-sm font-medium">Lapangan</label>
          <select name="id_lapangan" id="lapangan" class="w-full border rounded p-2" onchange="loadCalendar()" required>
            <option value="">-- Pilih Lapangan --</option>
            <?php while ($l = $lapangan_q->fetch_assoc()): ?>
              <option value="<?= $l['id_lapangan'] ?>" <?= ($selected_lapangan == $l['id_lapangan']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($l['nama_lapangan']) ?>
              </option>
            <?php endwhile; ?>
          </select>
        </div>

        <div>
          <label class="text-sm font-medium">Tanggal</label>
          <input type="date" name="tanggal_booking" class="w-full border rounded p-2" required>
        </div>
      </div>

      <div class="grid sm:grid-cols-2 gap-3">
        <div>
          <label class="text-sm font-medium">Jam Mulai</label>
          <input type="time" name="jam_mulai" class="w-full border rounded p-2" required>
        </div>

        <div>
          <label class="text-sm font-medium">Jam Selesai</label>
          <input type="time" name="jam_selesai" class="w-full border rounded p-2" required>
        </div>
      </div>

      <button type="submit" class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg text-sm">
        Simpan Booking
      </button>

    </form>
    <!-- =============== END FORM ================= -->

  </div>
</div>

<div class="max-w-3xl mx-auto mt-6 bg-white p-5 rounded-xl shadow">
  <h3 class="text-lg font-semibold mb-3">📅 Ketersediaan Jadwal Lapangan</h3>
  <div id="calendar-admin">Silakan pilih lapangan...</div>
</div>

<script>
function loadCalendar() {
    const lap = document.getElementById("lapangan").value;
    if (!lap) return;

    const container = document.getElementById("calendar-admin");
    container.innerHTML = "Loading...";

    fetch("calendar_status.php?id_lapangan=" + lap)
        .then(res => res.json())
        .then(res => {

            let html = `
                <div class='font-semibold text-center mb-3'>
                ${res.month_name} ${res.year}
                </div>

                <div class='grid grid-cols-7 gap-1 text-center font-semibold'>
                    <div>Min</div><div>Sen</div><div>Sel</div><div>Rab</div>
                    <div>Kam</div><div>Jum</div><div>Sab</div>
                </div>

                <div class='grid grid-cols-7 gap-1 text-center'>`;

            for (let i = 0; i < res.start_day; i++) {
                html += "<div class='p-3'></div>";
            }

            res.days.forEach(day => {
                let cls = "p-2 rounded text-sm ";
                if (day.status === "available") cls += "bg-green-100";
                if (day.status === "partial") cls += "bg-yellow-200";
                if (day.status === "full") cls += "bg-red-500 text-white";

                html += `<div class="${cls}">${day.day}</div>`;
            });

            html += "</div>";
            container.innerHTML = html;
        })
        .catch(() => {
            container.innerHTML = "Gagal memuat kalender";
        });
}

document.addEventListener("DOMContentLoaded", () => {
    if ("<?= $selected_lapangan ?>") loadCalendar();
});
</script>

<?php include "footer.php"; ?>
