<?php
require_once "config.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: profile.php");
    exit;
}

$id_user = (int)($_POST['id_user'] ?? 0);
$nama = trim($_POST['nama_lengkap']);
$email = trim($_POST['email']);
$username = trim($_POST['username']);

if ($id_user <= 0) {
    header("Location: edit_profile.php");
    exit;
}

// ================= CEK DUPLIKAT USERNAME / EMAIL ====================
$cek = $conn->prepare("SELECT id_user FROM users 
                       WHERE (username = ? OR email = ?) 
                       AND id_user <> ?");
$cek->bind_param("ssi", $username, $email, $id_user);
$cek->execute();
$res = $cek->get_result();

if ($res->num_rows > 0) {
    echo "<script>
        alert('Username atau email sudah digunakan!');
        window.location.href='edit_profile.php';
    </script>";
    exit;
}
$cek->close();


// ================== AMBIL DATA USER LAMA (UNTUK DELETE FILE) ==================
$q = $conn->prepare("SELECT foto, banner FROM users WHERE id_user = ?");
$q->bind_param("i", $id_user);
$q->execute();
$old = $q->get_result()->fetch_assoc();
$q->close();

$oldFoto = $old['foto'];
$oldBanner = $old['banner'];

// ================== PROSES UPLOAD FOTO ==================
$fotoName = $oldFoto;

if (!empty($_FILES['foto']['name'])) {
    $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
    $newName = "FOTO_" . time() . "_" . rand(100,999) . "." . $ext;

    $path = "uploads/foto/" . $newName;

    if (move_uploaded_file($_FILES['foto']['tmp_name'], $path)) {
        // hapus foto lama jika bukan default
        if (!empty($oldFoto) && file_exists("uploads/foto/" . $oldFoto)) {
            unlink("uploads/foto/" . $oldFoto);
        }
        $fotoName = $newName;
    }
}

// ================== PROSES UPLOAD BANNER ==================
$bannerName = $oldBanner;

if (!empty($_FILES['banner']['name'])) {
    $ext = pathinfo($_FILES['banner']['name'], PATHINFO_EXTENSION);
    $newBanner = "BANNER_" . time() . "_" . rand(100,999) . "." . $ext;

    $path = "uploads/banner/" . $newBanner;

    if (move_uploaded_file($_FILES['banner']['tmp_name'], $path)) {
        // hapus banner lama
        if (!empty($oldBanner) && file_exists("uploads/banner/" . $oldBanner)) {
            unlink("uploads/banner/" . $oldBanner);
        }
        $bannerName = $newBanner;
    }
}


// ================== UPDATE USER ===================
$upd = $conn->prepare("UPDATE users SET 
                        nama_lengkap = ?, 
                        email = ?, 
                        username = ?, 
                        foto = ?, 
                        banner = ?
                       WHERE id_user = ?");

$upd->bind_param("sssssi", $nama, $email, $username, $fotoName, $bannerName, $id_user);

if ($upd->execute()) {

    // UPDATE SESSION
    $_SESSION['user']['nama_lengkap'] = $nama;
    $_SESSION['user']['email'] = $email;
    $_SESSION['user']['username'] = $username;
    $_SESSION['user']['foto'] = $fotoName;
    $_SESSION['user']['banner'] = $bannerName;

    header("Location: profile.php?success=Profil berhasil diperbarui");
    exit;

} else {
    echo "<script>alert('Gagal menyimpan perubahan!'); window.location.href='edit_profile.php';</script>";
}
