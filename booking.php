<?php
require_once "config.php";
require_login();
$page_title = "Booking Lapangan";
include "header.php";

$res = $conn->query("SELECT * FROM lapangan ORDER BY nama_lapangan");
$lapangan = [];
while($r = $res->fetch_assoc()) $lapangan[] = $r;

$pref_id = intval($_GET['id_lapangan'] ?? 0);
?>

<div class="max-w-3xl mx-auto mt-8">
  <div class="bg-white p-6 rounded-xl shadow">
    <h2 class="text-2xl font-semibold mb-4">Form Booking Lapangan</h2>

    <form method="post" action="proses_booking.php" id="bookingForm" class="space-y-4">

      <!-- PILIH LAPANGAN -->
      <div>
        <label class="text-sm font-medium">Pilih Lapangan</label>
        <select id="id_lapangan" name="id_lapangan" required
          class="w-full border rounded-lg p-3 bg-gray-50 focus:ring-green-500 focus:border-green-500">
          <option value="">-- Pilih Lapangan --</option>
          <?php foreach($lapangan as $l): ?>
            <option value="<?= $l['id_lapangan'] ?>"
              data-harga="<?= $l['harga_per_jam'] ?>"
              <?= ($l['id_lapangan']==$pref_id?'selected':'') ?>>
              <?= htmlspecialchars($l['nama_lapangan']) ?> (<?= ucfirst($l['jenis']) ?>) - Rp
              <?= number_format($l['harga_per_jam'],0,',','.') ?>/jam
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <!-- DATE & TIME -->
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="text-sm font-medium">Tanggal Booking</label>
          <input type="date" name="tanggal_booking" required
            class="w-full border rounded-lg p-3 bg-gray-50 focus:ring-green-500 focus:border-green-500">
        </div>

        <div>
          <label class="text-sm font-medium">Jam Mulai</label>
          <input type="time" id="jam_mulai" name="jam_mulai" required
            class="w-full border rounded-lg p-3 bg-gray-50 focus:ring-green-500 focus:border-green-500">
        </div>

        <div>
          <label class="text-sm font-medium">Jam Selesai</label>
          <input type="time" id="jam_selesai" name="jam_selesai" required
            class="w-full border rounded-lg p-3 bg-gray-50 focus:ring-green-500 focus:border-green-500">
        </div>

        <div>
          <label class="text-sm font-medium">Total Bayar</label>
          <input type="text" id="total_display" readonly
            class="w-full border rounded-lg p-3 bg-gray-100 text-gray-700">
          <input type="hidden" name="total_bayar" id="total_bayar">
        </div>
      </div>

      <!-- ACTION BUTTONS -->
      <div class="flex justify-end gap-3">
        <a href="lapangan.php"
          class="px-4 py-2 rounded-lg border border-gray-300 hover:bg-gray-100 transition">
          Batal
        </a>
        <button type="submit"
          class="px-5 py-2 rounded-lg bg-green-600 text-white hover:bg-green-700 transition">
          Simpan Booking
        </button>
      </div>
    </form>
  </div>
</div>

<script>
function hitungTotal(){
  const sel = document.getElementById('id_lapangan');
  const harga = parseFloat(sel.options[sel.selectedIndex]?.getAttribute('data-harga') || 0);
  const jm = document.getElementById('jam_mulai').value;
  const js = document.getElementById('jam_selesai').value;

  if(!harga || !jm || !js){
    document.getElementById('total_display').value = "";
    document.getElementById('total_bayar').value = "";
    return;
  }

  const [hm, mm] = jm.split(':').map(Number);
  const [hs, ms] = js.split(':').map(Number);
  const menit = (hs*60+ms) - (hm*60+mm);

  if (menit <= 0) {
    document.getElementById('total_display').value = "Jam selesai harus > jam mulai";
    document.getElementById('total_bayar').value = "";
    return;
  }

  const total = (menit/60) * harga;
  document.getElementById('total_display').value = "Rp " + Math.round(total).toLocaleString('id-ID');
  document.getElementById('total_bayar').value = total.toFixed(2);
}

['id_lapangan','jam_mulai','jam_selesai'].forEach(id=>{
  document.getElementById(id).addEventListener('change', hitungTotal);
});
</script>

<?php include "footer.php"; ?>
