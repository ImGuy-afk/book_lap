<?php
require_once "config.php";
require_login();
if (!is_admin()) die("Akses ditolak.");
$page_title = "Edit Lapangan";

$id = intval($_GET['id'] ?? 0);
$q = $conn->prepare("SELECT * FROM lapangan WHERE id_lapangan=?");
$q->bind_param("i", $id);
$q->execute();
$data = $q->get_result()->fetch_assoc();
if (!$data) die("Data tidak ditemukan.");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama_lapangan'];
    $jenis = $_POST['jenis'];
    $harga = floatval($_POST['harga_per_jam']);
    $alamat = $_POST['alamat'];
    $ukuran = $_POST['ukuran'];
    $fasilitas = $_POST['fasilitas'];
    $fileName = $data['gambar'];

    if (!empty($_FILES['gambar']['name'])) {
        if ($fileName && file_exists("images/lapangan/" . $fileName)) {
            unlink("images/lapangan/" . $fileName);
        }
        $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
        $fileName = time() . "_" . rand(1000,9999) . "." . $ext;
        move_uploaded_file($_FILES['gambar']['tmp_name'], "images/lapangan/" . $fileName);
    }

    $stmt = $conn->prepare("
        UPDATE lapangan SET nama_lapangan=?, jenis=?, harga_per_jam=?, alamat=?, ukuran=?, fasilitas=?, gambar=?
        WHERE id_lapangan=?
    ");
    $stmt->bind_param("ssdssssi", $nama, $jenis, $harga, $alamat, $ukuran, $fasilitas, $fileName, $id);
    $stmt->execute();

    header("Location: lapangan.php?msg=updated");
    exit;
}

include "header.php";
?>

<div class="max-w-xl mx-auto bg-white p-6 rounded-xl shadow mt-10">
  <h2 class="text-2xl font-bold mb-5">Edit Lapangan</h2>

  <form method="POST" enctype="multipart/form-data" class="space-y-4">

    <div>
      <label class="text-sm font-medium">Nama Lapangan</label>
      <input type="text" name="nama_lapangan" value="<?= htmlspecialchars($data['nama_lapangan']) ?>" required class="w-full border rounded p-2">
    </div>

    <div>
      <label class="text-sm font-medium">Jenis Lapangan</label>
      <select name="jenis" required class="w-full border rounded p-2">
        <option value="indoor" <?= $data['jenis']=='indoor'?'selected':'' ?>>Indoor</option>
        <option value="outdoor" <?= $data['jenis']=='outdoor'?'selected':'' ?>>Outdoor</option>
      </select>
    </div>

    <div>
      <label class="text-sm font-medium">Harga Per Jam</label>
      <input type="number" name="harga_per_jam" value="<?= $data['harga_per_jam'] ?>" required class="w-full border rounded p-2">
    </div>

    <div>
      <label class="text-sm font-medium">Alamat</label>
      <textarea name="alamat" class="w-full border rounded p-2" rows="2"><?= htmlspecialchars($data['alamat']) ?></textarea>
    </div>

    <div>
      <label class="text-sm font-medium">Ukuran</label>
      <input type="text" name="ukuran" value="<?= htmlspecialchars($data['ukuran']) ?>" class="w-full border rounded p-2">
    </div>

    <div>
      <label class="text-sm font-medium">Fasilitas</label>
      <textarea name="fasilitas" class="w-full border rounded p-2" rows="3"><?= htmlspecialchars($data['fasilitas']) ?></textarea>
    </div>

    <div>
      <label class="text-sm font-medium">Gambar</label><br>
      <?php if ($data['gambar']): ?>
        <img src="images/lapangan/<?= $data['gambar'] ?>" class="w-40 rounded mb-3 shadow" id="previewOld">
      <?php endif; ?>
      <input type="file" name="gambar" accept="image/*" onchange="previewImg(event)" class="w-full border rounded p-2">
      <img id="imgPreview" class="w-40 rounded mt-3 hidden">
    </div>

    <button class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg">Update</button>
  </form>
</div>

<script>
function previewImg(event) {
    var reader = new FileReader();
    reader.onload = function(){
        var img = document.getElementById('imgPreview');
        img.src = reader.result;
        img.classList.remove('hidden');
        document.getElementById('previewOld')?.classList.add('hidden');
    };
    reader.readAsDataURL(event.target.files[0]);
}
</script>

<?php include "footer.php"; ?>
