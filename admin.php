<?php
require_once "config.php";
require_login();
if(!is_admin()) die("Akses admin saja.");
$page_title = "Profil Admin";

include "header.php";
?>

<div class="max-w-2xl mx-auto mt-8">
  <div class="bg-white shadow-lg rounded-2xl p-8 border border-gray-200">

    <!-- Header -->
    <div class="flex items-center gap-4 mb-6">
      <div class="bg-green-100 text-green-600 w-14 h-14 rounded-full flex items-center justify-center text-2xl font-bold">
        <?= strtoupper($_SESSION['user']['username'][0]) ?>
      </div>
      <div>
        <h2 class="text-3xl font-semibold text-gray-800">Profil Admin</h2>
        <p class="text-gray-500 text-sm">Informasi akun administrator</p>
      </div>
    </div>

    <!-- Informasi Profil -->
    <div class="space-y-4">

      <div class="p-4 bg-gray-50 border rounded-xl flex justify-between items-center">
        <span class="font-medium text-gray-700">Username</span>
        <span class="text-gray-900"><?= htmlspecialchars($_SESSION['user']['username']) ?></span>
      </div>

      <div class="p-4 bg-gray-50 border rounded-xl flex justify-between items-center">
        <span class="font-medium text-gray-700">Role</span>
        <span class="px-3 py-1 bg-red-100 text-red-700 rounded-full text-sm font-semibold">
          Administrator
        </span>
      </div>

    </div>

    <!-- Tombol Dashboard -->
    <div class="mt-8 text-right">
      <a href="admin_dashboard.php" 
         class="px-5 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg shadow-md text-sm transition">
        ➜ Ke Dashboard
      </a>
    </div>

  </div>
</div>

<?php include "footer.php"; ?>
