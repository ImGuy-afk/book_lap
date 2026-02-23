<?php 
require_once "config.php";
require_login();
if (!is_admin()) die("Akses ditolak.");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_lap = intval($_POST['id_lapangan']);
    
    // Folder tempat QR kamu disimpan
    $dir = "images/qr/contoh qr/";
    if (!is_dir($dir)) mkdir($dir, 0777, true);

    // Simpan file ke folder itu
    $file = $_FILES['qr']['tmp_name'];
    $nama = basename($_FILES['qr']['name']);
    $path = $dir . time() . "_" . $nama;

    if (move_uploaded_file($file, $path)) {
        // Simpan path ke database
        $stmt = $conn->prepare("UPDATE lapangan SET qr_image=? WHERE id_lapangan=?");
        $stmt->bind_param("si", $path, $id_lap);
        $stmt->execute();
        $stmt->close();

        echo "<script>alert('✅ QR berhasil diupload ke $dir'); location='admin_dashboard.php';</script>";
    } else {
        echo "<script>alert('❌ Gagal upload QR!'); history.back();</script>";
    }
}
?>

<?php include "header.php"; ?>
<div class="max-w-lg mx-auto bg-white shadow-lg p-6 rounded-xl mt-10">
  <h2 class="text-xl font-bold mb-4 text-green-700">Upload QR Pembayaran Lapangan</h2>
  <form method="POST" enctype="multipart/form-data">
    <label class="block mb-2 font-medium">Pilih Lapangan</label>
    <select name="id_lapangan" required class="w-full border rounded-md p-2 mb-4">
      <?php
      $res = $conn->query("SELECT * FROM lapangan");
      while ($l = $res->fetch_assoc()):
      ?>
        <option value="<?= $l['id_lapangan'] ?>"><?= htmlspecialchars($l['nama_lapangan']) ?></option>
      <?php endwhile; ?>
    </select>

    <label class="block mb-2 font-medium">Upload Gambar QR</label>
    <input type="file" name="qr" accept="image/*" required class="w-full border p-2 rounded-md mb-4">
    <button type="submit" class="btn-primary px-4 py-2 rounded-md w-full">Upload</button>
  </form>
</div>
<?php include "footer.php"; ?>
