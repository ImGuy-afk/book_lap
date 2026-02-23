<?php
require_once "config.php";
$page_title = "Daftar Lapangan";
include "header.php";

$isAdmin = isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin';
?>

<section class="mb-10 text-center">
  <h1 class="text-4xl font-bold text-gray-900">Pilih Lapangan Futsal Favoritmu</h1>
  <p class="mt-3 text-gray-600">Cari lapangan sesuai kebutuhanmu.</p>
</section>

<?php if ($isAdmin): ?>
<div class="text-center mb-6">
  <a href="lapangan_add.php"
     class="px-5 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
     ➕ Tambah Lapangan
  </a>
</div>
<?php endif; ?>

<div class="flex flex-wrap gap-4 mb-8 justify-center">
  <select id="filter-jenis" class="px-4 py-2 border rounded-lg">
      <option value="">Semua Jenis</option>
      <option value="indoor">Indoor</option>
      <option value="outdoor">Outdoor</option>
  </select>

  <select id="filter-harga" class="px-4 py-2 border rounded-lg">
      <option value="">Filter Harga</option>
      <option value="asc">Termurah → Termahal</option>
      <option value="desc">Termahal → Termurah</option>
  </select>
</div>

<div id="lapangan-container" class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8"></div>

<script>
loadLapangan();

document.getElementById('filter-jenis').addEventListener('change', loadLapangan);
document.getElementById('filter-harga').addEventListener('change', loadLapangan);

function loadLapangan() {
    let fd = new FormData();
    fd.append("jenis", document.getElementById('filter-jenis').value);
    fd.append("harga", document.getElementById('filter-harga').value);

    fetch("lapangan_filter_ajax.php", { method: "POST", body: fd })
    .then(res => res.text())
    .then(html => {
        document.getElementById('lapangan-container').innerHTML = html;
    });
}

// DELETE NORMAL CONFIRM
document.addEventListener("click", function(e) {
    const btn = e.target.closest(".btn-delete");
    if (!btn) return;

    let id = btn.getAttribute("data-id");
    if (confirm("Yakin ingin menghapus lapangan ini?")) {
        window.location.href = "lapangan_delete.php?id=" + id;
    }
});
</script>

<?php include "footer.php"; ?>
