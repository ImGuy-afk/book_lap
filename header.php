<?php 
if (!isset($page_title)) $page_title = "Futsal Booking";
require_once "config.php"; 
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?= htmlspecialchars($page_title) ?></title>
  <link rel="icon" type="image/x-icon" href="favicon.ico">
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

  <style>
    :root { font-family: 'Poppins', sans-serif; }
    .btn-primary {
      background: linear-gradient(90deg, #10b981, #059669);
      color: white;
      transition: 0.2s;
    }
    .btn-primary:hover {
      transform: translateY(-3px);
      box-shadow: 0 10px 25px rgba(6, 95, 70, 0.12);
    }

    /* ===================== KALENDER STYLE ===================== */
    .calendar-grid {
      display: grid;
      grid-template-columns: repeat(7, 1fr);
      gap: 6px;
    }
    .calendar-day {
      padding: 10px;
      border-radius: 8px;
      text-align: center;
      font-weight: 600;
    }
    .cal-available { background: #d1fae5; }  /* hijau muda */
    .cal-partial   { background: #fef9c3; }  /* kuning */
    .cal-full      { background: #fecaca; }  /* merah */
    .cal-empty     { background: transparent; }
  </style>
</head>

<body class="flex flex-col min-h-screen bg-gray-50 text-gray-800">
<header class="bg-white shadow-sm">
  <div class="max-w-6xl mx-auto px-4 py-4 flex items-center justify-between">

    <a href="index.php" class="flex items-center gap-3">
      <div class="w-10 h-10 rounded-lg flex items-center justify-center text-white font-bold">
        <img src="images/hero_futsal.png"
           alt="futsal"
           class="rounded-xl object-contain w-full max-h-72">
      </div>
      <div>
        <div class="text-lg font-semibold">Hero Futsal</div>
        <div class="text-xs text-gray-500">Booking mudah & cepat</div>
      </div>
    </a>

    <?php
    $isLoggedIn = isset($_SESSION['user']);
    $isAdmin = $isLoggedIn && $_SESSION['user']['role'] === 'admin';
    $usernameDisplay = $isLoggedIn ? htmlspecialchars($_SESSION['user']['username']) : '';
    ?>

    <nav class="flex items-center gap-4">
      <a href="index.php" class="text-sm hover:text-green-600">Home</a>
      <a href="lapangan.php" class="text-sm hover:text-green-600">Lapangan</a>

      <?php if ($isLoggedIn): ?>

        <?php if ($isAdmin): ?>
          <a href="booking_create.php" class="text-sm hover:text-green-600">Booking</a>
        <?php else: ?>
          <a href="booking.php" class="text-sm hover:text-green-600">Booking</a>
          <a href="riwayat.php" class="text-sm hover:text-green-600">Riwayat</a>
        <?php endif; ?>

        <?php if ($isAdmin): ?>
          <a href="admin_chat.php" class="text-sm px-3 py-2 bg-yellow-400 hover:bg-yellow-500 text-green-900 rounded-md font-medium">💬 Chat</a>
        <?php else: ?>
          <a href="chat.php" class="text-sm px-3 py-2 bg-green-500 hover:bg-green-600 text-white rounded-md font-medium">💬 Chat Admin</a>
        <?php endif; ?>

        <?php if ($isAdmin): ?>
          <a href="admin_dashboard.php" class="btn-primary px-3 py-2 rounded-md text-sm">Dashboard</a>
          <a href="laporan.php" class="text-sm hover:text-green-600">Laporan</a>
          <a href="booking_list.php" class="text-sm hover:text-green-600">Riwayat Booking</a>

          <div class="relative ml-2">
            <button id="adminMenuBtn" class="flex items-center gap-2 px-3 py-2 bg-gray-100 rounded-md hover:bg-gray-200 text-sm">
              <span class="font-medium"><?= $usernameDisplay ?></span>
              <svg class="w-4 h-4" stroke="currentColor" fill="none" stroke-width="2"
                   viewBox="0 0 24 24"><path stroke-linecap="round"
                   d="M19 9l-7 7-7-7"/></svg>
            </button>

            <div id="adminMenu"
                 class="hidden absolute right-0 mt-2 w-48 bg-white shadow-lg rounded-md py-2 z-50">
              <a href="admin.php" class="block px-4 py-2 text-sm hover:bg-gray-100">Profil Admin</a>
              <a href="users.php" class="block px-4 py-2 text-sm hover:bg-gray-100">Kelola User</a>
              <a href="admin_chat.php" class="block px-4 py-2 text-sm hover:bg-gray-100">Pesan Masuk</a>
              <a href="logout.php" class="block px-4 py-2 text-sm text-red-500 hover:bg-gray-100">Logout</a>
            </div>
          </div>

        <?php else: ?>
          <a href="user_dashboard.php" class="btn-primary px-3 py-2 rounded-md text-sm">Dashboard</a>
          <a href="profile.php" class="ml-2 px-3 py-1 rounded-full text-sm bg-green-50 text-green-700 hover:bg-green-100 transition">
            <?= $usernameDisplay ?>
          </a>
          <a href="logout.php" class="ml-2 text-sm text-red-500">Logout</a>
        <?php endif; ?>

      <?php else: ?>
        <a href="register.php" class="text-sm">Register</a>
        <a href="login.php" class="ml-2 btn-primary px-3 py-2 rounded-md text-sm">Login</a>
      <?php endif; ?>
    </nav>

  </div>
</header>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const btn = document.getElementById('adminMenuBtn');
  const menu = document.getElementById('adminMenu');
  if (!btn || !menu) return;

  btn.addEventListener('click', e => {
    e.stopPropagation();
    menu.classList.toggle('hidden');
  });

  document.addEventListener('click', () => menu.classList.add('hidden'));
});
</script>

<main class="flex-grow max-w-6xl mx-auto px-4 py-8 w-full">
