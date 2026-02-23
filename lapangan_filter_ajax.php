<?php
require_once "config.php";

$isAdmin = isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin';

$jenis = $_POST['jenis'] ?? '';
$harga = $_POST['harga'] ?? '';

$query = "SELECT * FROM lapangan WHERE 1=1";
if ($jenis != '') $query .= " AND jenis='$jenis'";
if ($harga == "asc") $query .= " ORDER BY harga_per_jam ASC";
if ($harga == "desc") $query .= " ORDER BY harga_per_jam DESC";

$result = $conn->query($query);

while ($row = $result->fetch_assoc()):
?>
<div class="bg-white rounded-xl shadow p-5 hover:shadow-xl transition-all">

    <img src="images/lapangan/<?= $row['gambar'] ?>"
         class="w-full h-48 object-cover rounded-md mb-4 shadow">

    <h3 class="text-xl font-bold text-gray-900"><?= $row['nama_lapangan'] ?></h3>
    <p class="text-gray-600 mb-1 text-sm">
        <?= ucfirst($row['jenis']) ?> • Rp <?= number_format($row['harga_per_jam'], 0, ',', '.') ?>/jam
    </p>

    <div class="flex justify-between items-center mt-5">

        <?php if ($isAdmin): ?>
            <a href="booking_create.php?id_lapangan=<?= $row['id_lapangan'] ?>"
               class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg text-sm">Booking</a>

            <a href="lapangan_detail.php?id=<?= $row['id_lapangan'] ?>"
               class="px-4 py-2 bg-gray-700 hover:bg-black text-white rounded-lg text-sm">Detail</a>

            <div class="flex gap-2">
                <a href="lapangan_edit.php?id=<?= $row['id_lapangan'] ?>"
                   class="px-3 py-2 bg-yellow-500 hover:bg-yellow-600 text-white rounded-lg text-sm">Edit</a>

                <a href="lapangan_delete.php?id=<?= $row['id_lapangan'] ?>"
                   class="btn-delete px-3 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg text-sm">
                   Hapus
                </a>
            </div>
        <?php else: ?>

            <a href="booking.php?id_lapangan=<?= $row['id_lapangan'] ?>"
               class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg text-sm">Booking</a>

            <a href="lapangan_detail.php?id=<?= $row['id_lapangan'] ?>"
               class="px-4 py-2 bg-gray-700 hover:bg-black text-white rounded-lg text-sm">Lihat Detail</a>

        <?php endif; ?>

    </div>
</div>
<?php endwhile; ?>
