<?php
// Cegah double session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "config.php";
$page_title = "Login";

include "header.php";
?>

<div class="flex justify-center items-center min-h-[80vh] bg-gray-50">
  <div class="card w-full max-w-md">
    <h2 class="text-2xl font-bold mb-6 text-center text-gray-800">Login</h2>

    <?php if (isset($_GET['success']) && $_GET['success'] === 'registered'): ?>
      <div class="mb-4 p-3 text-green-700 bg-green-100 rounded">
        ✅ Registrasi berhasil! Silakan login.
      </div>
    <?php endif; ?>

    <?php if (isset($_GET['error']) && $_GET['error'] === 'failed'): ?>
      <div class="mb-4 p-3 text-red-700 bg-red-100 rounded">
        ❌ Login gagal, coba lagi.
      </div>
    <?php endif; ?>

    <form method="post" action="proses_login.php" class="space-y-4">
      <div>
        <label class="block text-sm mb-1">Username</label>
        <input type="text" name="username" required
               class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:outline-none">
      </div>

      <div>
        <label class="block text-sm mb-1">Password</label>
        <input type="password" name="password" required
               class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:outline-none">
      </div>

      <button type="submit"
              class="w-full bg-green-600 hover:bg-green-700 text-white py-2 rounded-lg transition">
        Login
      </button>
    </form>

    <p class="mt-4 text-center text-sm text-gray-600">
      Belum punya akun? 
      <a href="register.php" class="text-green-600 font-medium hover:underline">Daftar di sini</a>
    </p>
  </div>
</div>

<?php include "footer.php"; ?>
