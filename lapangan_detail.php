<?php
require_once "config.php";
$page_title = "Detail Lapangan";

$id = intval($_GET['id'] ?? 0);

$stmt = $conn->prepare("SELECT * FROM lapangan WHERE id_lapangan=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
$lap = $res->fetch_assoc();

$isLoggedIn = isset($_SESSION['user']);
$isAdmin = ($isLoggedIn && $_SESSION['user']['role'] === 'admin');

include "header.php";
?>

<section class="max-w-6xl mx-auto mt-10 mb-16">

<?php if (!$lap): ?>
    <div class="bg-white shadow-md p-6 text-center rounded-xl">
        <p class="text-gray-600 text-lg">❌ Maaf, detail lapangan tidak tersedia.</p>
        <a href="lapangan.php" class="mt-4 inline-block px-5 py-2 rounded-lg bg-gray-800 text-white">Kembali</a>
    </div>
<?php else: ?>

    <h1 class="text-4xl font-extrabold text-gray-900 mb-2"><?= htmlspecialchars($lap['nama_lapangan']) ?></h1>
    <p class="text-gray-500 mb-6">
        Lapangan <?= htmlspecialchars($lap['jenis']) ?> • <?= htmlspecialchars($lap['ukuran'] ?? '-') ?>
    </p>

    <div class="grid md:grid-cols-3 gap-8">

        <!-- GAMBAR -->
        <div class="md:col-span-2 bg-white p-5 rounded-xl shadow-lg">
            <img src="images/lapangan/<?= htmlspecialchars($lap['gambar']) ?>"
                onerror="this.src='assets/no-image.png'"
                class="w-full h-80 rounded-xl object-cover shadow-md mb-4">

            <h2 class="text-xl font-bold mb-2">📍 Lokasi</h2>
            <p class="text-gray-700 text-sm leading-relaxed">
                <?= nl2br(htmlspecialchars($lap['alamat'] ?? 'Alamat tidak tersedia')) ?>
            </p>
        </div>

        <!-- SIDEBAR -->
        <aside class="bg-white p-6 rounded-xl shadow-lg flex flex-col justify-between">
            <div>
                <h3 class="font-semibold text-gray-700 text-sm">💸 Harga / Jam</h3>
                <div class="text-3xl font-extrabold text-green-600 mb-4">
                    Rp <?= number_format($lap['harga_per_jam'], 0, ',', '.') ?>
                </div>

                <h3 class="font-semibold text-gray-700 text-sm">🏷 Jenis Lapangan</h3>
                <p class="text-gray-900 font-medium mb-3"><?= htmlspecialchars($lap['jenis']) ?></p>

                <h3 class="font-semibold text-gray-700 text-sm">📏 Ukuran</h3>
                <p class="text-gray-900 font-medium mb-3"><?= htmlspecialchars($lap['ukuran'] ?? '-') ?></p>

                <h3 class="font-semibold text-gray-700 text-sm">🎁 Fasilitas</h3>
                <p class="text-gray-700 mb-4 text-sm"><?= nl2br(htmlspecialchars($lap['fasilitas'] ?? '-')) ?></p>
            </div>

            <div class="flex gap-3 mt-6">
                <?php if ($isAdmin): ?>
                    <a href="booking_create.php?id_lapangan=<?= $lap['id_lapangan'] ?>"
                       class="flex-1 text-center bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-xl shadow">
                       Booking (Admin)
                    </a>
                <?php else: ?>
                    <a href="booking.php?id_lapangan=<?= $lap['id_lapangan'] ?>"
                       class="flex-1 text-center bg-green-600 hover:bg-green-700 text-white font-semibold py-3 rounded-xl shadow">
                       Booking Sekarang
                    </a>
                <?php endif; ?>

                <a href="lapangan.php"
                   class="flex-1 text-center border border-gray-400 hover:bg-gray-100 font-semibold py-3 rounded-xl">
                    Kembali
                </a>
            </div>
        </aside>
    </div>

    <!-- KALENDER -->
    <div class="bg-white mt-10 p-6 rounded-xl shadow-lg">
        <h2 class="text-xl font-bold mb-4">📅 Ketersediaan Jadwal</h2>

        <div class="flex items-center justify-between mb-3">
            <button onclick="changeMonth(-1)"
                class="px-3 py-1 bg-gray-200 rounded hover:bg-gray-300">⬅</button>
            <h3 id="cal-title" class="font-bold"></h3>
            <button onclick="changeMonth(1)"
                class="px-3 py-1 bg-gray-200 rounded hover:bg-gray-300">➡</button>
        </div>

        <div class="grid grid-cols-7 gap-1 font-semibold mb-1 text-center">
            <div>Min</div><div>Sen</div><div>Sel</div><div>Rab</div>
            <div>Kam</div><div>Jum</div><div>Sab</div>
        </div>

        <div id="calendar-grid" class="grid grid-cols-7 gap-1"></div>

        <p class="mt-4 text-xs text-gray-600">
            🟢 Tersedia • 🟡 Sebagian terisi • 🔴 Penuh
        </p>
    </div>

<?php endif; ?>
</section>

<script>
let currentMonth = new Date().getMonth() + 1;
let currentYear = new Date().getFullYear();

document.addEventListener("DOMContentLoaded", () => loadCalendar());

function changeMonth(dir){
    currentMonth += dir;
    if(currentMonth < 1){ currentMonth = 12; currentYear--; }
    if(currentMonth > 12){ currentMonth = 1; currentYear++; }
    loadCalendar();
}

function loadCalendar(){
    const grid = document.getElementById("calendar-grid");
    const title = document.getElementById("cal-title");
    grid.innerHTML = "Loading...";

    fetch(`calendar_status.php?id_lapangan=<?= $lap['id_lapangan'] ?>&month=${currentMonth}&year=${currentYear}`)
    .then(r => r.json())
    .then(res => {
        title.innerText = `${res.month_name} ${res.year}`;
        grid.innerHTML = "";

        for(let i = 1; i <= res.start_day; i++){
            grid.innerHTML += `<div class="p-3"></div>`;
        }

        res.days.forEach(d=>{
            let cls = "p-2 rounded text-xs text-center ";
            if(d.status === "available") cls += "bg-green-100";
            else if(d.status === "partial") cls += "bg-yellow-200";
            else if(d.status === "full") cls += "bg-red-500 text-white";

            grid.innerHTML += `<div class="${cls}">${d.day}</div>`;
        });
    });
}
</script>

<?php include "footer.php"; ?>
