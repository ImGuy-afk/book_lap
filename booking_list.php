<?php
require_once "config.php";
require_login();
if(!is_admin()) die("Akses khusus admin!");

$page_title = "Daftar Booking User";

$q = "SELECT b.id_booking, b.tanggal_booking, b.jam_mulai, b.jam_selesai, 
             b.total_bayar, b.status, u.username, l.nama_lapangan
      FROM booking b
      JOIN users u ON u.id_user = b.id_user
      JOIN lapangan l ON l.id_lapangan = b.id_lapangan
      ORDER BY b.tanggal_booking DESC, b.jam_mulai DESC";
$res = $conn->query($q);

include "header.php";
?>

<div class="max-w-6xl mx-auto mt-8 bg-white rounded-xl shadow-lg p-8">

    <!-- HEADER -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-6">
        <h2 class="text-3xl font-bold text-gray-800">Daftar Semua Booking</h2>

        <select id="filterStatus" 
                class="mt-4 sm:mt-0 border-2 border-gray-300 bg-gray-50 rounded-lg px-3 py-2 
                       focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-300 transition">
            <option value="all">Semua Status</option>
            <option value="pending">Pending</option>
            <option value="confirmed">Confirmed</option>
            <option value="cancel">Cancel</option>
        </select>
    </div>

    <!-- TABEL -->
    <div class="overflow-x-auto rounded-lg border border-gray-200">
        <table id="tblBookings" class="min-w-full text-sm">
            <thead class="bg-gray-100 text-gray-600 border-b">
                <tr>
                    <th class="py-3 px-4 text-left">User</th>
                    <th class="px-4 text-left">Tanggal</th>
                    <th class="px-4 text-left">Lapangan</th>
                    <th class="px-4 text-left">Jam</th>
                    <th class="px-4 text-left">Total</th>
                    <th class="px-4 text-left">Status</th>
                </tr>
            </thead>
            <tbody class="text-gray-700">
                <?php while($r = $res->fetch_assoc()): ?>
                <tr class="border-b booking-row hover:bg-gray-50 transition" 
                    data-status="<?= $r['status'] ?>">

                    <td class="py-3 px-4"><?= htmlspecialchars($r['username']) ?></td>

                    <td class="px-4"><?= htmlspecialchars($r['tanggal_booking']) ?></td>

                    <td class="px-4"><?= htmlspecialchars($r['nama_lapangan']) ?></td>

                    <td class="px-4">
                        <?= htmlspecialchars(substr($r['jam_mulai'],0,5)) ?> -
                        <?= htmlspecialchars(substr($r['jam_selesai'],0,5)) ?>
                    </td>

                    <td class="px-4 font-medium">
                        Rp <?= number_format($r['total_bayar'], 0, ',', '.') ?>
                    </td>

                    <td class="px-4">
                        <?php
                            $s = $r['status'];
                            $cls = 'bg-yellow-100 text-yellow-800';
                            if($s=='confirmed') $cls = 'bg-green-100 text-green-800';
                            if($s=='cancel')     $cls = 'bg-red-100 text-red-800';
                        ?>
                        <span class="px-3 py-1 rounded-full text-xs font-medium <?= $cls ?>">
                            <?= ucfirst($s) ?>
                        </span>
                    </td>

                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
document.getElementById('filterStatus').addEventListener('change', function(){
    const v = this.value;
    document.querySelectorAll('.booking-row').forEach(tr=>{
        if(v === 'all') tr.style.display = '';
        else tr.style.display = (tr.getAttribute('data-status') === v) ? '' : 'none';
    });
});
</script>

<?php include "footer.php"; ?>
