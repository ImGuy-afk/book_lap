<?php
require_once "config.php";
$page_title = "Profil Saya";
include "header.php";
?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php
// ===============================
// CEK LOGIN
// ===============================
if (!isset($_SESSION['user'])) {
    echo "<script>
        Swal.fire('Akses Ditolak', 'Silakan login terlebih dahulu.', 'warning')
            .then(() => window.location.href='login.php');
    </script>";
    exit;
}

// Ambil user dari session
$userId       = $_SESSION['user']['id_user'] ?? null;
$usernameSess = $_SESSION['user']['username'] ?? null;

// ===============================
// AMBIL DATA USER DARI DATABASE
// ===============================
if ($userId) {
    $stmt = $conn->prepare("
        SELECT id_user, nama_lengkap, email, username, role, foto, banner, created_at
        FROM users 
        WHERE id_user = ?
    ");
    $stmt->bind_param("i", $userId);
} else {
    $stmt = $conn->prepare("
        SELECT id_user, nama_lengkap, email, username, role, foto, banner, created_at
        FROM users 
        WHERE username = ?
    ");
    $stmt->bind_param("s", $usernameSess);
}

$stmt->execute();
$res  = $stmt->get_result();
$user = $res->fetch_assoc();
$stmt->close();

if (!$user) {
    echo "<script>
        Swal.fire('Error', 'User tidak ditemukan.', 'error')
            .then(() => window.location.href='login.php');
    </script>";
    exit;
}


// ===============================
// FIX PATH FOTO PROFIL
// ===============================
if (!empty($user['foto']) && file_exists("uploads/foto/" . $user['foto'])) {
    $foto = "uploads/foto/" . $user['foto'];
} else {
    $foto = "uploads/images/default_avatar.png";  // default
}

// ===============================
// FIX PATH BANNER
// ===============================
if (!empty($user['banner']) && file_exists("uploads/banner/" . $user['banner'])) {
    $banner = "uploads/banner/" . $user['banner'];
} else {
    $banner = "uploads/images/default_banner.jpg"; // default banner
}
?>

<!-- ================= COVER BANNER ================= -->
<div class="max-w-4xl mx-auto mt-6 shadow-lg rounded-xl overflow-hidden bg-white">

    <!-- Banner -->
    <div class="relative">
        <img src="<?= $banner ?>" class="w-full h-52 object-cover brightness-95">

        <!-- Foto Profil -->
        <div class="absolute -bottom-16 left-8">
            <img src="<?= $foto ?>" 
                class="w-36 h-36 rounded-full object-cover border-4 border-white shadow-xl">
        </div>
    </div>

    <!-- Nama & Info -->
    <div class="pt-20 px-8 pb-6">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">
                    <?= htmlspecialchars($user['nama_lengkap'] ?: '-') ?>
                </h1>

                <div class="text-gray-500">@<?= htmlspecialchars($user['username']) ?></div>

                <!-- Role -->
                <span class="mt-2 inline-block px-3 py-1 rounded-full text-sm 
                    <?= $user['role'] == 'admin' ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' ?>">
                    <?= ucfirst($user['role']) ?>
                </span>
            </div>

            <!-- Tombol -->
            <div class="flex mt-4 sm:mt-0 gap-3">
                <a href="edit_profile.php"
                    class="px-4 py-2 bg-blue-600 text-white rounded-lg font-medium shadow hover:bg-blue-700 transition">
                    ✏ Edit Profil
                </a>
                <a href="change_password.php"
                    class="px-4 py-2 bg-yellow-500 text-white rounded-lg font-medium shadow hover:bg-yellow-600 transition">
                    🔑 Password
                </a>
            </div>
        </div>

    </div>

</div>

<!-- =============== DETAIL INFO =================== -->

<div class="max-w-4xl mx-auto mt-6 bg-white p-8 rounded-xl shadow-md border">

    <h2 class="text-xl font-semibold mb-4">📄 Informasi Akun</h2>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

        <div class="p-4 bg-gray-50 rounded-lg border">
            <p class="text-xs text-gray-500">Nama Lengkap</p>
            <p class="font-medium"><?= htmlspecialchars($user['nama_lengkap'] ?: '-') ?></p>
        </div>

        <div class="p-4 bg-gray-50 rounded-lg border">
            <p class="text-xs text-gray-500">Email</p>
            <p class="font-medium"><?= htmlspecialchars($user['email']) ?></p>
        </div>

        <div class="p-4 bg-gray-50 rounded-lg border">
            <p class="text-xs text-gray-500">Username</p>
            <p class="font-medium"><?= htmlspecialchars($user['username']) ?></p>
        </div>

        <div class="p-4 bg-gray-50 rounded-lg border">
            <p class="text-xs text-gray-500">Terdaftar Sejak</p>
            <p class="font-medium"><?= htmlspecialchars($user['created_at']) ?></p>
        </div>
    </div>
</div>

<!-- =============== SWEETALERT =================== -->
<?php if (isset($_GET['success'])): ?>
<script>
Swal.fire({
    icon: 'success',
    title: 'Berhasil',
    text: '<?= htmlspecialchars($_GET['success']) ?>',
    showConfirmButton: false,
    timer: 1500
}).then(() => {
    window.location.href = 'profile.php';
});
</script>
<?php endif; ?>

<?php include "footer.php"; ?>
