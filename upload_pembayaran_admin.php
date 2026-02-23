<?php
require_once "config.php";
require_login();
if (!is_admin()) die("Akses ditolak.");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id_booking = intval($_POST['id_booking']);
    if (!$id_booking || empty($_FILES['bukti']['name'])) {
        die("Data tidak valid!");
    }

    // Folder upload
    $folder = "uploads/bukti/";
    if (!is_dir($folder)) mkdir($folder, 0777, true);

    // Ekstensi
    $ext = strtolower(pathinfo($_FILES['bukti']['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg','jpeg','png','gif'];

    if (!in_array($ext, $allowed)) {
        die("Format file tidak didukung.");
    }

    // Nama unik
    $nama_file = "admin_bukti_" . time() . "_" . rand(100,999) . "." . $ext;
    $path = $folder . $nama_file;

    if (!move_uploaded_file($_FILES['bukti']['tmp_name'], $path)) {
        die("Gagal mengunggah bukti.");
    }

    // Update database (TIDAK membatasi id_user)
    $stmt = $conn->prepare("
        UPDATE booking
        SET bukti_pembayaran = ?, 
            status_pembayaran = 'paid',
            status = 'confirmed'
        WHERE id_booking = ?
    ");
    $stmt->bind_param("si", $nama_file, $id_booking);
    $stmt->execute();

    echo "<script>
        alert('Bukti pembayaran berhasil diupload! Booking dikonfirmasi.');
        window.location = 'admin_dashboard.php';
    </script>";
}
exit;
?>
