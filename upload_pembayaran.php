<?php
require_once "config.php";
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_booking = intval($_POST['id_booking'] ?? 0);
    $id_user = $_SESSION['user']['id_user'] ?? 0;

    // Validasi dasar
    if (!$id_booking || !$id_user || empty($_FILES['bukti']['name'])) {
        die("Data tidak valid!");
    }

    // Folder penyimpanan bukti
    $folder = "uploads/bukti/";
    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    // Buat nama file unik agar tidak bentrok
    $ext = strtolower(pathinfo($_FILES['bukti']['name'], PATHINFO_EXTENSION));
    $nama_file = "bukti_" . time() . "_" . rand(100,999) . "." . $ext;
    $path = $folder . $nama_file;

    // Validasi tipe file agar hanya gambar
    $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
    if (!in_array($ext, $allowed_types)) {
        die("Format file tidak didukung. Gunakan JPG, PNG, atau GIF.");
    }

    // Pindahkan file ke folder tujuan
    if (!move_uploaded_file($_FILES['bukti']['tmp_name'], $path)) {
        die("Gagal mengunggah bukti pembayaran.");
    }

    // Update database: simpan nama file + ubah status pembayaran
    $stmt = $conn->prepare("
        UPDATE booking 
        SET bukti_pembayaran = ?, 
            status_pembayaran = 'menunggu' 
        WHERE id_booking = ? AND id_user = ?
    ");
    $stmt->bind_param("sii", $nama_file, $id_booking, $id_user);
    $stmt->execute();

    // Cek apakah data berhasil diperbarui
    if ($stmt->affected_rows > 0) {
        echo "<script>
            alert('✅ Bukti pembayaran berhasil diupload! Tunggu konfirmasi admin.');
            window.location = 'riwayat.php';
        </script>";
    } else {
        echo "<script>
            alert('❌ Gagal memperbarui data pembayaran.');
            window.location = 'riwayat.php';
        </script>";
    }

    $stmt->close();
}
exit;
?>
