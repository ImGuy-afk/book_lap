<?php
require_once "config.php";
require_login();
if(!is_admin()) die("Akses khusus admin!");

$page_title = "Laporan Keuangan";

// Ambil parameter
$jenis = $_GET['jenis'] ?? 'harian';
$filter = $_GET['filter'] ?? '';

$data = [];
$total_semua = 0;

// --- Query ---
function getData($conn, $jenis, $filter) {

    if ($jenis === 'harian') {
        if ($filter) {
            $sql = "SELECT DATE(tanggal_booking) AS periode, SUM(total_bayar) AS total
                    FROM booking
                    WHERE status='confirmed' AND DATE(tanggal_booking)=?
                    GROUP BY DATE(tanggal_booking)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("s", $filter);
            $stmt->execute();
            return $stmt->get_result();
        } else {
            return $conn->query("SELECT DATE(tanggal_booking) AS periode, SUM(total_bayar) AS total
                                 FROM booking
                                 WHERE status='confirmed'
                                 GROUP BY DATE(tanggal_booking)
                                 ORDER BY tanggal_booking DESC");
        }
    }

    if ($jenis === 'bulanan') {
        if ($filter) {
            [$year, $month] = explode("-", $filter);

            $sql = "SELECT CONCAT(YEAR(tanggal_booking), '-', LPAD(MONTH(tanggal_booking),2,'0')) AS periode,
                           SUM(total_bayar) AS total
                    FROM booking
                    WHERE status='confirmed' AND YEAR(tanggal_booking)=? AND MONTH(tanggal_booking)=?
                    GROUP BY YEAR(tanggal_booking), MONTH(tanggal_booking)";

            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ii", $year, $month);
            $stmt->execute();
            return $stmt->get_result();
        } 
        else {
            return $conn->query("SELECT CONCAT(YEAR(tanggal_booking), '-', LPAD(MONTH(tanggal_booking),2,'0')) AS periode,
                                 SUM(total_bayar) AS total
                                 FROM booking
                                 WHERE status='confirmed'
                                 GROUP BY YEAR(tanggal_booking), MONTH(tanggal_booking)
                                 ORDER BY YEAR(tanggal_booking) DESC, MONTH(tanggal_booking) DESC");
        }
    }

    // Tahunan
    if ($filter) {
        $sql = "SELECT YEAR(tanggal_booking) AS periode, SUM(total_bayar) AS total
                FROM booking
                WHERE status='confirmed' AND YEAR(tanggal_booking)=?
                GROUP BY YEAR(tanggal_booking)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $filter);
        $stmt->execute();
        return $stmt->get_result();
    } 
    else {
        return $conn->query("SELECT YEAR(tanggal_booking) AS periode, SUM(total_bayar) AS total
                             FROM booking
                             WHERE status='confirmed'
                             GROUP BY YEAR(tanggal_booking)
                             ORDER BY YEAR(tanggal_booking) DESC");
    }
}

$res = getData($conn, $jenis, $filter);

while($row = $res->fetch_assoc()) {
    $data[] = $row;
    $total_semua += $row['total'];
}

include "header.php";
?>

<!-- HEADER -->
<div class="mb-6">
  <h1 class="text-3xl font-bold text-gray-800">📊 Laporan Keuangan</h1>
  <p class="text-gray-500 mt-1">Pantau pendapatan harian, bulanan, atau tahunan.</p>
</div>

<!-- CARD -->
<div class="bg-white shadow-lg rounded-xl p-6 border border-gray-100">

  <!-- FILTER BAR -->
  <div class="flex flex-wrap items-end justify-between gap-4 mb-6">

    <form method="get" class="flex flex-wrap gap-3">
      <div>
        <label class="block text-xs text-gray-500 mb-1">Jenis Laporan</label>
        <select name="jenis" onchange="this.form.submit()" 
                class="rounded-lg border-gray-300 p-2">
          <option value="harian"   <?= $jenis=='harian'?'selected':'' ?>>Harian</option>
          <option value="bulanan"  <?= $jenis=='bulanan'?'selected':'' ?>>Bulanan</option>
          <option value="tahunan"  <?= $jenis=='tahunan'?'selected':'' ?>>Tahunan</option>
        </select>
      </div>

      <div>
        <label class="block text-xs text-gray-500 mb-1">Filter</label>

        <?php if($jenis=='harian'): ?>
          <input type="date" name="filter" value="<?= htmlspecialchars($filter) ?>"
                 class="rounded-lg border-gray-300 p-2">
        <?php elseif($jenis=='bulanan'): ?>
          <input type="month" name="filter" value="<?= htmlspecialchars($filter) ?>"
                 class="rounded-lg border-gray-300 p-2">
        <?php else: ?>
          <input type="number" name="filter" placeholder="Tahun" value="<?= htmlspecialchars($filter) ?>"
                 class="rounded-lg border-gray-300 p-2 w-28">
        <?php endif; ?>
      </div>

      <button class="px-4 py-2 bg-green-600 text-white rounded-lg shadow hover:bg-green-700 transition">
        Terapkan
      </button>
    </form>

    <!-- EXPORT BUTTONS -->
    <div class="flex gap-3">
      <a href="export/export_laporan_excel.php?jenis=<?= $jenis ?>&filter=<?= $filter ?>"
         class="px-4 py-2 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700 transition flex items-center gap-2">
         📄 Excel
      </a>

      <a href="export/export_laporan_pdf.php?jenis=<?= $jenis ?>&filter=<?= $filter ?>"
         class="px-4 py-2 bg-red-600 text-white rounded-lg shadow hover:bg-red-700 transition flex items-center gap-2">
         🧾 PDF
      </a>
    </div>

  </div>

  <!-- TABLE -->
  <div class="overflow-x-auto rounded-lg border">
    <table class="min-w-full text-sm">
      <thead class="bg-gray-100 border-b">
        <tr class="text-gray-600">
          <th class="py-3 px-4 text-left">Periode</th>
          <th class="px-4 text-left">Total Pendapatan</th>
        </tr>
      </thead>

      <tbody>
        <?php if(empty($data)): ?>
          <tr>
            <td colspan="2" class="py-4 text-center text-gray-500">
              Belum ada data transaksi.
            </td>
          </tr>

        <?php else: ?>
          <?php foreach($data as $d): ?>
            <tr class="border-b hover:bg-gray-50 transition">
              <td class="py-3 px-4"><?= htmlspecialchars($d['periode']) ?></td>
              <td class="px-4 font-semibold text-green-700">
                Rp <?= number_format($d['total'],0,',','.') ?>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>

      <?php if(!empty($data)): ?>
      <tfoot>
        <tr class="bg-green-50 font-bold">
          <td class="py-3 px-4">Total Semua</td>
          <td class="px-4 text-green-700">
            Rp <?= number_format($total_semua,0,',','.') ?>
          </td>
        </tr>
      </tfoot>
      <?php endif; ?>

    </table>
  </div>

</div>

<?php include "footer.php"; ?>
