<?php
require_once "config.php";
$page_title = "Edit Profil";
include "header.php";

if (!isset($_SESSION['user'])) {
    echo "<script>alert('Silakan login terlebih dahulu.'); window.location.href='login.php';</script>";
    exit;
}

$userId = $_SESSION['user']['id_user'] ?? null;
$usernameSess = $_SESSION['user']['username'] ?? null;

if ($userId) {
    $s = $conn->prepare("SELECT id_user, nama_lengkap, email, username, foto, banner 
                         FROM users WHERE id_user = ?");
    $s->bind_param("i", $userId);
} else {
    $s = $conn->prepare("SELECT id_user, nama_lengkap, email, username, foto, banner 
                         FROM users WHERE username = ?");
    $s->bind_param("s", $usernameSess);
}

$s->execute();
$r = $s->get_result();
$user = $r->fetch_assoc();
$s->close();

if (!$user) {
    echo "<script>alert('User tidak ditemukan.'); window.location.href='profile.php';</script>";
    exit;
}

// Foto & banner path fix
$foto = !empty($user['foto'])
        ? "uploads/foto/" . $user['foto']
        : "uploads/images/default_avatar.png";

$banner = !empty($user['banner'])
          ? "uploads/banner/" . $user['banner']
          : "uploads/banner/default_banner.jpg";
?>

<div class="max-w-4xl mx-auto py-10">

    <div class="bg-white shadow-lg rounded-lg overflow-hidden">
        
        <!-- ================= COVER BANNER ================= -->
        <div class="relative">
            <img id="bannerPreview" 
                 src="<?= $banner ?>" 
                 class="w-full h-52 object-cover">

            <label class="absolute bottom-2 right-2 bg-black/60 text-white text-xs px-3 py-1 rounded cursor-pointer">
                Ganti Banner
                <input type="file" name="banner" id="bannerInput" accept="image/*" class="hidden" form="formEdit">
            </label>
        </div>

        <!-- FOTO PROFIL -->
        <div class="relative px-8 pt-6 pb-4">

            <div class="flex items-center gap-6">

                <div class="relative">
                    <img id="fotoPreview" 
                         src="<?= $foto ?>" 
                         class="w-32 h-32 rounded-full object-cover border-4 border-white shadow-lg">

                    <label class="absolute bottom-0 right-0 bg-black/70 text-white text-xs px-2 py-1 rounded cursor-pointer">
                        Ganti
                        <input type="file" name="foto" id="fotoInput" accept="image/*" class="hidden" form="formEdit">
                    </label>
                </div>

                <div>
                    <h2 class="text-2xl font-semibold">Edit Profil</h2>
                    <p class="text-gray-500 text-sm">Perbarui informasi profil Anda</p>
                </div>

            </div>
        </div>

        <hr>

        <!-- ================= FORM ================= -->
        <form id="formEdit" method="post" action="proses_edit_profile.php" enctype="multipart/form-data" class="p-8 space-y-5">

            <input type="hidden" name="id_user" value="<?= (int)$user['id_user'] ?>">

            <!-- Nama Lengkap -->
            <div>
                <label class="block font-medium text-sm mb-1">Nama Lengkap</label>
                <input type="text" name="nama_lengkap"
                       value="<?= htmlspecialchars($user['nama_lengkap']) ?>"
                       required
                       class="w-full border rounded-lg px-3 py-2">
            </div>

            <!-- Email -->
            <div>
                <label class="block font-medium text-sm mb-1">Email</label>
                <input type="email" name="email"
                       value="<?= htmlspecialchars($user['email']) ?>"
                       required
                       class="w-full border rounded-lg px-3 py-2">
            </div>

            <!-- Username -->
            <div>
                <label class="block font-medium text-sm mb-1">Username</label>
                <input type="text" name="username"
                       value="<?= htmlspecialchars($user['username']) ?>"
                       required
                       class="w-full border rounded-lg px-3 py-2">
            </div>

            <!-- Tombol -->
            <div class="flex gap-4 pt-3">
                <button type="submit"
                        class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                    Simpan Perubahan
                </button>

                <a href="profile.php"
                   class="px-6 py-2 border rounded-lg hover:bg-gray-100">
                    Batal
                </a>
            </div>

        </form>
    </div>

</div>

<!-- =============== PREVIEW IMAGE JS =============== -->
<script>
document.getElementById("fotoInput").addEventListener("change", function(e) {
    const file = e.target.files[0];
    if (!file) return;

    if (file.size > 2 * 1024 * 1024) {
        alert("Ukuran foto maksimal 2MB!");
        e.target.value = "";
        return;
    }

    document.getElementById("fotoPreview").src = URL.createObjectURL(file);
});

document.getElementById("bannerInput").addEventListener("change", function(e) {
    const file = e.target.files[0];
    if (!file) return;

    if (file.size > 3 * 1024 * 1024) {
        alert("Ukuran banner maksimal 3MB!");
        e.target.value = "";
        return;
    }

    document.getElementById("bannerPreview").src = URL.createObjectURL(file);
});
</script>

<?php include "footer.php"; ?>
