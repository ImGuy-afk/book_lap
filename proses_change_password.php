<?php
require_once "config.php";

// Kita akan menampilkan SweetAlert dan redirect ke login setelah password berhasil diubah.
// Karena proses logout dilakukan, lebih mudah menampilkan alert lalu redirect.

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: profile.php");
    exit;
}

$id_user = (int)($_POST['id_user'] ?? 0);
$current = trim($_POST['current_password'] ?? '');
$new = trim($_POST['new_password'] ?? '');
$confirm = trim($_POST['confirm_password'] ?? '');

if ($id_user <= 0 || $current === '' || $new === '' || $confirm === '') {
    echo "<script>alert('Semua field wajib diisi.'); window.location.href='change_password.php';</script>";
    exit;
}

if (strlen($new) < 6) {
    echo "<script>alert('Password baru minimal 6 karakter.'); window.location.href='change_password.php';</script>";
    exit;
}

if ($new !== $confirm) {
    echo "<script>alert('Konfirmasi password tidak cocok.'); window.location.href='change_password.php';</script>";
    exit;
}

// ambil password sekarang dari DB (plaintext sesuai permintaan)
$g = $conn->prepare("SELECT password FROM users WHERE id_user = ?");
$g->bind_param("i", $id_user);
$g->execute();
$rs = $g->get_result();
$row = $rs->fetch_assoc();
$g->close();

if (!$row) {
    echo "<script>alert('User tidak ditemukan.'); window.location.href='profile.php';</script>";
    exit;
}

$currentDb = $row['password'];

// cocokkan password lama (plaintext)
if ($current !== $currentDb) {
    echo "<script>alert('Password lama tidak cocok.'); window.location.href='change_password.php';</script>";
    exit;
}

// update password (plaintext per permintaan)
$u = $conn->prepare("UPDATE users SET password = ? WHERE id_user = ?");
if (!$u) {
    die("Prepare failed: " . $conn->error);
}
$u->bind_param("si", $new, $id_user);

if ($u->execute()) {
    // logout user supaya harus login ulang
    session_unset();
    session_destroy();

    // tampilkan SweetAlert kemudian redirect ke login
    echo '<!doctype html><html><head>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width,initial-scale=1">
      <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
      </head><body>';
    echo "<script>
      Swal.fire({
        icon: 'success',
        title: 'Berhasil',
        text: 'Password berhasil diubah. Silakan login kembali.',
        timer: 1800,
        showConfirmButton: false
      }).then(() => { window.location.href = 'login.php'; });
    </script>";
    echo '</body></html>';
    exit;
} else {
    echo "<script>alert('Gagal menyimpan password baru.'); window.location.href='change_password.php';</script>";
    exit;
}
