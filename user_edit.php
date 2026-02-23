<?php
require_once "config.php";
require_login();
if(!is_admin()) die("Akses admin saja.");

$id = intval($_GET['id']);
$q = $conn->query("SELECT * FROM users WHERE id_user=$id");
$user = $q->fetch_assoc();
if(!$user) die("User tidak ditemukan.");

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $nama = $conn->real_escape_string($_POST['nama_lengkap']);
    $email = $conn->real_escape_string($_POST['email']);
    $role = $conn->real_escape_string($_POST['role']);

    $conn->query("UPDATE users SET nama_lengkap='$nama', email='$email', role='$role' WHERE id_user=$id");
    header("Location: users.php");
    exit;
}

$page_title = "Edit User";
include "header.php";

// untuk tampilan foto kecil (optional)
$fotoPath = (!empty($user['foto'])) ? "uploads/foto/" . $user['foto'] : "uploads/images/default_avatar.png";
?>

<div class="max-w-xl mx-auto mt-10 bg-white shadow-lg rounded-xl p-8">

    <!-- Header -->
    <div class="flex items-center gap-4 mb-6">
        <img src="<?= $fotoPath ?>" class="w-16 h-16 rounded-full object-cover shadow">
        <div>
            <h2 class="text-2xl font-bold"><?= htmlspecialchars($user['nama_lengkap']) ?></h2>
            <p class="text-gray-500 text-sm">@<?= htmlspecialchars($user['username']) ?></p>
        </div>
    </div>

    <hr class="my-6">

    <!-- Form -->
    <form method="post" class="space-y-5">

        <div>
            <label class="block text-sm text-gray-600 font-medium mb-1">Nama Lengkap</label>
            <input type="text" name="nama_lengkap"
                   value="<?= htmlspecialchars($user['nama_lengkap']) ?>"
                   required
                   class="w-full border-gray-300 rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500">
        </div>

        <div>
            <label class="block text-sm text-gray-600 font-medium mb-1">Email</label>
            <input type="email" name="email"
                   value="<?= htmlspecialchars($user['email']) ?>"
                   required
                   class="w-full border-gray-300 rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500">
        </div>

        <div>
            <label class="block text-sm text-gray-600 font-medium mb-1">Role User</label>
            <select name="role"
                    class="w-full border-gray-300 rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500">
                <option value="user" <?= $user['role']=='user'?'selected':'' ?>>User</option>
                <option value="admin" <?= $user['role']=='admin'?'selected':'' ?>>Admin</option>
            </select>
        </div>

        <!-- Tombol -->
        <div class="flex items-center gap-3 pt-4">
            <button class="px-5 py-2 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700 transition">
                Simpan Perubahan
            </button>

            <a href="users.php"
               class="px-5 py-2 border rounded-lg hover:bg-gray-100 transition">
               Batal
            </a>
        </div>

    </form>
</div>

<?php include "footer.php"; ?>
