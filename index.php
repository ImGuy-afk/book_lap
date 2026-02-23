<?php
require_once "config.php";
$page_title = "Home";
include "header.php";

// ambil lapangan
$res = $conn->query("SELECT * FROM lapangan ORDER BY nama_lapangan");
$lapangan = [];
while($r = $res->fetch_assoc()) $lapangan[] = $r;
?>
<!-- Hero -->
<section class="grid md:grid-cols-2 gap-8 items-center mb-12">
  <div>
    <h1 class="text-4xl md:text-5xl font-bold text-gray-900 leading-snug">
      Booking Lapangan Futsal <span class="text-green-600">Mudah & Cepat</span>
    </h1>
    <p class="mt-4 text-gray-600 text-lg">
      Temukan lapangan terbaik, pilih jam, dan pesan langsung secara online.
      Praktis, cepat dan hemat waktu.
    </p>
    <div class="mt-6 flex gap-4">
      <a href="lapangan.php"
        class="px-6 py-3 rounded-xl bg-green-600 hover:bg-green-700 text-white shadow-lg transform hover:-translate-y-1 transition">
        Lihat Lapangan
      </a>
    </div>
  </div>

  <div class="flex justify-center">
    <div class="rounded-2xl shadow-xl bg-white p-4 w-full max-w-md">
      <img src="images/hero_futsal.png"
           alt="futsal"
           class="rounded-xl object-contain w-full max-h-72">
      <p class="text-center text-gray-500 text-sm mt-3">
        Main nyaman dengan fasilitas lengkap & harga bersahabat
      </p>
    </div>
  </div>
</section>

<!-- Daftar Lapangan -->
<section id="lapangan" class="mb-16">
  <div class="flex items-center justify-between mb-6">
    <h2 class="text-3xl font-bold text-gray-900">Daftar Lapangan</h2>
    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm shadow">
      Total: <?= count($lapangan) ?> lapangan
    </span>
  </div>

  <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
    <?php foreach($lapangan as $l): ?>
      <div class="bg-white border rounded-2xl shadow-md hover:shadow-xl p-4 transition transform hover:-translate-y-1">
        <img src="images/lapangan/<?= htmlspecialchars($l['gambar']) ?>"
              alt="<?= htmlspecialchars($l['nama_lapangan']) ?>"
              class="w-full h-44 object-cover rounded-xl mb-4">


        <div class="flex justify-between items-start">
          <div>
            <a href="lapangan_detail.php?id=<?= $l['id_lapangan'] ?>"
              class="text-xl font-semibold hover:text-green-600">
              <?= htmlspecialchars($l['nama_lapangan']) ?>
            </a>
            <span class="mt-1 inline-block px-3 py-1 text-xs bg-gray-200 rounded-full text-gray-700 capitalize">
              <?= htmlspecialchars($l['jenis']) ?>
            </span>
          </div>

          <div class="text-right">
            <div class="text-green-600 text-lg font-bold">
              Rp <?= number_format($l['harga_per_jam'],0,',','.') ?>/jam
            </div>
          </div>
        </div>

        <div class="mt-4 flex gap-2">
          <a href="lapangan_detail.php?id=<?= $l['id_lapangan'] ?>"
            class="flex-1 text-center px-4 py-2 rounded-lg border border-green-600 text-green-700 hover:bg-green-50 transition">
            Detail
          </a>
          <a href="booking.php?id_lapangan=<?= $l['id_lapangan'] ?>"
            class="flex-1 text-center px-4 py-2 rounded-lg bg-green-600 text-white hover:bg-green-700 transition">
            Booking
          </a>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<?php include "footer.php"; ?>
