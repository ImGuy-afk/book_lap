<?php
require_once "config.php";
$page_title = "Register";
include "header.php";
?>

<div class="flex justify-center items-center min-h-[80vh] bg-gray-50">
  <div class="card w-full max-w-md">
    <h2 class="text-2xl font-bold mb-6 text-center text-gray-800">Registrasi</h2>

    <!-- Pesan error/sukses -->
    <?php if (isset($_GET['error'])): ?>
      <?php if ($_GET['error'] === 'empty_fields'): ?>
        <div class="mb-4 p-3 text-red-700 bg-red-100 rounded">
          ❌ Semua field wajib diisi.
        </div>
      <?php elseif ($_GET['error'] === 'short_password'): ?>
        <div class="mb-4 p-3 text-red-700 bg-red-100 rounded">
          ❌ Password minimal harus 6 karakter.
        </div>
      <?php elseif ($_GET['error'] === 'failed'): ?>
        <div class="mb-4 p-3 text-red-700 bg-red-100 rounded">
          ❌ Gagal menyimpan data. Silakan coba lagi.
        </div>
      <?php endif; ?>
    <?php elseif (isset($_GET['success']) && $_GET['success'] === 'registered'): ?>
      <div class="mb-4 p-3 text-green-700 bg-green-100 rounded">
        ✅ Registrasi berhasil. Silakan login.
      </div>
    <?php endif; ?>

    <!-- Form registrasi -->
    <form method="post" action="proses_register.php" class="space-y-4">
      <div>
        <label class="block text-sm mb-1">Username</label>
        <input type="text" name="username" required
               class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:outline-none">
      </div>

      <div>
        <label class="block text-sm mb-1">Email</label>
        <input type="email" name="email" required
               class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:outline-none">
      </div>

      <div>
        <label class="block text-sm mb-1">Nama Lengkap</label>
        <input type="text" name="nama_lengkap" required
               class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:outline-none">
      </div>

      <div>
        <label class="block text-sm mb-1">Password</label>
        <input type="password" name="password" minlength="6" required
               class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:outline-none"
               placeholder="Minimal 6 karakter">
      </div>

      <button type="submit"
              class="w-full bg-green-600 hover:bg-green-700 text-white py-2 rounded-lg transition">
        Daftar
      </button>
    </form>

    <p class="mt-4 text-center text-sm text-gray-600">
      Sudah punya akun?
      <a href="login.php" class="text-green-600 font-medium hover:underline">Login di sini</a>
    </p>
  </div>
</div>

<?php include "footer.php"; ?>
