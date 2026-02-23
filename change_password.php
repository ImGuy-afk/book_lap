<?php
require_once "config.php";
$page_title = "Ganti Password";
include "header.php";

if (!isset($_SESSION['user'])) {
    echo "<script>alert('Silakan login terlebih dahulu.'); window.location.href='login.php';</script>";
    exit;
}

$id_user = $_SESSION['user']['id_user'] ?? null;
$usernameSess = $_SESSION['user']['username'] ?? null;

if ($id_user) {
    $q = $conn->prepare("SELECT id_user, password FROM users WHERE id_user = ?");
    $q->bind_param("i", $id_user);
} else {
    $q = $conn->prepare("SELECT id_user, password FROM users WHERE username = ?");
    $q->bind_param("s", $usernameSess);
}
$q->execute();
$res = $q->get_result();
$user = $res->fetch_assoc();
$q->close();

if (!$user) {
    echo "<script>alert('User tidak ditemukan.'); window.location.href='profile.php';</script>";
    exit;
}
?>

<div class="max-w-3xl mx-auto py-10">

    <div class="bg-white rounded-xl shadow-lg p-8 border border-gray-100">

        <h2 class="text-3xl font-bold text-gray-800 mb-2">🔑 Ganti Password</h2>
        <p class="text-gray-500 mb-6">Perbarui kata sandi akun Anda untuk keamanan tambahan.</p>

        <form method="post" action="proses_change_password.php" class="space-y-5">
            <input type="hidden" name="id_user" value="<?= (int)$user['id_user'] ?>">

            <!-- Password Lama -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Password Lama</label>
                <input type="password" name="current_password" required
                       class="w-full border rounded-lg px-3 py-2 focus:ring focus:ring-blue-200 focus:outline-none">
            </div>

            <!-- Password Baru -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Password Baru</label>
                <input type="password" name="new_password" minlength="6" required
                       class="w-full border rounded-lg px-3 py-2 focus:ring focus:ring-blue-200 focus:outline-none">
                <p class="text-xs text-gray-500 mt-1">Minimal 6 karakter.</p>
            </div>

            <!-- Konfirmasi Password -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password Baru</label>
                <input type="password" name="confirm_password" minlength="6" required
                       class="w-full border rounded-lg px-3 py-2 focus:ring focus:ring-blue-200 focus:outline-none">
            </div>

            <!-- Tombol -->
            <div class="flex gap-4 pt-3">
                <button type="submit"
                        class="px-6 py-2 bg-green-600 text-white rounded-lg shadow hover:bg-green-700 transition">
                    Simpan Password
                </button>

                <a href="profile.php"
                   class="px-6 py-2 border rounded-lg hover:bg-gray-100 transition">
                    Batal
                </a>
            </div>

        </form>

    </div>

</div>

<?php include "footer.php"; ?>
