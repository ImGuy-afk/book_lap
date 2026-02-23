<?php
require_once "config.php";
require_login();
if(!is_admin()) die("Akses khusus admin!");

$page_title = "Tambah User";

$errors = [];
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role     = $_POST['role'] ?? 'user';

    if($username=='' || $email=='' || $password==''){
        $errors[] = "Semua field wajib diisi.";
    }

    if(empty($errors)){
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $q = $conn->prepare("INSERT INTO users (username,email,password,role,created_at) VALUES (?,?,?,?,NOW())");
        $q->bind_param("ssss", $username, $email, $hash, $role);
        if($q->execute()){
            header("Location: users.php?msg=User berhasil ditambahkan");
            exit;
        } else {
            $errors[] = "Gagal menambahkan user. Mungkin email/username sudah digunakan.";
        }
    }
}

include "header.php";
?>

<div class="max-w-xl mx-auto mt-10 bg-white rounded-xl shadow-lg p-8">

    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Tambah User Baru</h1>
        <p class="text-gray-500 text-sm">Isi data berikut untuk membuat akun baru.</p>
    </div>

    <?php if(!empty($errors)): ?>
    <div class="mb-4 bg-red-100 border border-red-300 text-red-700 px-4 py-3 rounded-lg">
        <?= implode("<br>", $errors) ?>
    </div>
    <?php endif; ?>

    <form method="post" class="space-y-5">

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Username</label>
            <input type="text" name="username" required placeholder="Masukkan username"
                class="w-full border-2 border-gray-300 bg-gray-50 rounded-lg px-3 py-2
                       focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-300 transition">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
            <input type="email" name="email" required placeholder="Masukkan email"
                class="w-full border-2 border-gray-300 bg-gray-50 rounded-lg px-3 py-2
                       focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-300 transition">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
            <input type="password" name="password" required placeholder="Masukkan password"
                class="w-full border-2 border-gray-300 bg-gray-50 rounded-lg px-3 py-2
                       focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-300 transition">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Role User</label>
            <select name="role"
                class="w-full border-2 border-gray-300 bg-gray-50 rounded-lg px-3 py-2
                       focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-300 transition">
                <option value="user">User</option>
                <option value="admin">Admin</option>
            </select>
        </div>

        <div class="flex items-center gap-3 pt-4">
            <a href="users.php"
                class="px-5 py-2 border rounded-lg hover:bg-gray-100 transition">
                Batal
            </a>

            <button type="submit"
                class="px-5 py-2 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700 transition">
                Simpan
            </button>
        </div>

    </form>
</div>

<?php include "footer.php"; ?>
