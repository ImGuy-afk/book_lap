<?php
require_once "config.php";
require_login();
if (!is_admin()) die("Akses ditolak.");
$page_title = "Tambah Lapangan";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama_lapangan'];
    $jenis = $_POST['jenis'];
    $harga = floatval($_POST['harga_per_jam']);
    $alamat = $_POST['alamat'];
    $ukuran = $_POST['ukuran'];
    $fasilitas = $_POST['fasilitas'];

    if (!$nama || !$jenis || !$harga) die("Data tidak lengkap");

    // --- Upload gambar lapangan ---
    $fileName = "";
    if (!empty($_FILES['gambar']['name'])) {
        $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
        $fileName = time() . "_" . rand(1000,9999) . "." . $ext;
        move_uploaded_file($_FILES['gambar']['tmp_name'], "images/lapangan/" . $fileName);
    }

    // === QR DEFAULT TANPA GENERATE ===
    $qrPath = "images/qr/qr1.png";

    $stmt = $conn->prepare("
        INSERT INTO lapangan (nama_lapangan, jenis, harga_per_jam, alamat, ukuran, fasilitas, gambar, qr_image, status)
        VALUES (?,?,?,?,?,?,?,?, 'tersedia')
    ");
    $stmt->bind_param("ssdsssss", $nama, $jenis, $harga, $alamat, $ukuran, $fasilitas, $fileName, $qrPath);
    $stmt->execute();

    header("Location: lapangan.php?msg=added");
    exit;
}

include "header.php";
?>
<div class="max-w-xl mx-auto bg-white p-6 rounded-xl shadow mt-10">
  <h2 class="text-2xl font-bold mb-5">Tambah Lapangan</h2>

  <form method="POST" enctype="multipart/form-data" class="space-y-4">

    <div>
      <label class="text-sm font-medium">Nama Lapangan</label>
      <input type="text" name="nama_lapangan" required class="w-full border rounded p-2">
    </div>

    <div>
      <label class="text-sm font-medium">Jenis Lapangan</label>
      <select name="jenis" required class="w-full border rounded p-2">
        <option value="">-- Pilih --</option>
        <option value="indoor">Indoor</option>
        <option value="outdoor">Outdoor</option>
      </select>
    </div>

    <div>
      <label class="text-sm font-medium">Harga Per Jam</label>
      <input type="number" name="harga_per_jam" required class="w-full border rounded p-2">
    </div>

    <div>
      <label class="text-sm font-medium">Alamat</label>
      <textarea name="alamat" class="w-full border rounded p-2" rows="2"></textarea>
    </div>

    <div>
      <label class="text-sm font-medium">Ukuran Lapangan</label>
      <input type="text" name="ukuran" placeholder="contoh : 25m x 14m" class="w-full border rounded p-2">
    </div>

    <div>
      <label class="text-sm font-medium">Fasilitas</label>
      <textarea name="fasilitas" placeholder="Toilet, Parkir, Mushola ..." class="w-full border rounded p-2" rows="3"></textarea>
    </div>

    <div>
      <label class="text-sm font-medium">Gambar</label>
      <input type="file" name="gambar" accept="image/*" class="w-full border rounded p-2" onchange="previewImg(event)">
      <img id="imgPreview" class="w-40 rounded-md mt-3 hidden">
    </div>

    <button class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg">Simpan</button>
  </form>
</div>

<script>
function previewImg(event) {
    var reader = new FileReader();
    reader.onload = function(){
        var output = document.getElementById('imgPreview');
        output.src = reader.result;
        output.classList.remove('hidden');
    };
    reader.readAsDataURL(event.target.files[0]);
}
</script>

<?php include "footer.php"; ?>
