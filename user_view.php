<?php
require_once "config.php";
require_login();
if(!is_admin()) die("Akses khusus admin!");

$page_title = "Detail User";

$id = intval($_GET['id'] ?? 0);
$q  = $conn->prepare("SELECT * FROM users WHERE id_user=?");
$q->bind_param("i", $id);
$q->execute();
$res = $q->get_result();
$user = $res->fetch_assoc();

include "header.php";

// Path foto & banner
$fotoPath   = !empty($user['foto'])   ? "uploads/foto/" . $user['foto']     : "uploads/images/default_avatar.png";
$bannerPath = !empty($user['banner']) ? "uploads/banner/" . $user['banner'] : "images/default_banner.jpg";
?>

<?php if(!$user): ?>
  <div class="max-w-xl mx-auto bg-white shadow rounded-xl p-8 text-center">
    <h2 class="text-xl font-semibold mb-4">User tidak ditemukan</h2>
    <a href="users.php" class="px-4 py-2 bg-blue-600 text-white rounded-md">Kembali</a>
  </div>
<?php else: ?>

<div class="max-w-3xl mx-auto mt-8 bg-white shadow-lg rounded-xl overflow-hidden">

    <!-- ================= BANNER ================= -->
    <div class="relative">
        <img src="<?= $bannerPath ?>" 
             class="w-full h-56 object-cover">

        <!-- Foto profil -->
        <div class="absolute -bottom-16 left-8">
            <img src="<?= $fotoPath ?>"
                 class="w-32 h-32 rounded-full border-4 border-white shadow-xl object-cover">
        </div>
    </div>

    <!-- ================= DETAIL ================= -->
    <div class="pt-20 px-8 pb-8">

        <h2 class="text-3xl font-bold mb-4"><?= htmlspecialchars($user['nama_lengkap'] ?: 'Tidak ada nama') ?></h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

            <div>
                <p class="text-gray-500 text-sm">ID User</p>
                <p class="font-medium"><?= htmlspecialchars($user['id_user']) ?></p>
            </div>

            <div>
                <p class="text-gray-500 text-sm">Username</p>
                <p class="font-medium">@<?= htmlspecialchars($user['username']) ?></p>
            </div>

            <div>
                <p class="text-gray-500 text-sm">Email</p>
                <p class="font-medium"><?= htmlspecialchars($user['email']) ?></p>
            </div>

            <div>
                <p class="text-gray-500 text-sm">Role</p>
                <span class="px-3 py-1 rounded-full text-xs 
                    <?= $user['role']=='admin'?'bg-red-100 text-red-700':'bg-green-100 text-green-700' ?>">
                    <?= ucfirst($user['role']) ?>
                </span>
            </div>

            <div>
                <p class="text-gray-500 text-sm">Tanggal Daftar</p>
                <p class="font-medium"><?= htmlspecialchars($user['created_at'] ?? '-') ?></p>
            </div>

            <div>
                <p class="text-gray-500 text-sm">Status</p>
                <span class="px-3 py-1 rounded-full text-xs bg-blue-100 text-blue-800">Aktif</span>
            </div>

        </div>

        <!-- Tombol -->
        <div class="mt-10 flex gap-4">
            <a href="users.php"
               class="px-5 py-2 border rounded-lg hover:bg-gray-100 transition">Kembali</a>

            <a href="user_edit.php?id=<?= $user['id_user'] ?>"
               class="px-5 py-2 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700 transition">
               Edit User
            </a>
        </div>

    </div>
</div>

<?php endif; ?>

<?php include "footer.php"; ?>
