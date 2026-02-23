<?php
require_once "config.php";
require_login();
if (!is_admin()) die("Hanya admin yang bisa mengakses.");

$page_title = "Kelola User";
include "header.php";

/* =============================
   SORTING
============================= */
$allowed_sort = [
    "id_user",
    "username",
    "nama_lengkap",
    "email",
    "role",
    "created_at"
];

$sort = $_GET['sort'] ?? "id_user";
$order = $_GET['order'] ?? "desc";

if (!in_array($sort, $allowed_sort)) $sort = "id_user";
if (!in_array(strtolower($order), ["asc", "desc"])) $order = "desc";

$next_order = ($order === "asc") ? "desc" : "asc";

function sort_icon($col, $sort, $order) {
    if ($col !== $sort) return "⬍";
    return $order === "asc" ? "▲" : "▼";
}

/* =============================
   GET DATA
============================= */
$q = "SELECT id_user, username, nama_lengkap, email, role, created_at
      FROM users
      ORDER BY $sort $order";
$res = $conn->query($q);
?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="bg-white shadow-lg rounded-xl p-6 border border-gray-200">

  <div class="flex items-center justify-between mb-6">
    <h2 class="text-2xl font-semibold text-gray-800">Kelola User</h2>

    <div class="flex gap-2">
      <a href="export/export_users_excel.php"
         class="px-3 py-2 bg-blue-500 hover:bg-blue-600 text-white text-xs rounded-md shadow">
         📘 Export Excel
      </a>

      <a href="export/export_users_pdf.php"
         class="px-3 py-2 bg-red-500 hover:bg-red-600 text-white text-xs rounded-md shadow">
         📕 Export PDF
      </a>

      <a href="user_add.php"
         class="px-4 py-2 bg-gradient-to-r from-green-500 to-green-600 text-white text-sm rounded-md shadow hover:shadow-lg transition">
         + Tambah User
      </a>
    </div>
  </div>

  <div class="overflow-x-auto rounded-lg border border-gray-200">
    <table class="min-w-full text-sm">
      <thead class="bg-gray-100 text-gray-700 text-left">
        <tr>
          <th class="py-3 px-4">
            <a href="?sort=id_user&order=<?= $next_order ?>" class="flex items-center gap-1 font-medium">ID <?= sort_icon("id_user", $sort, $order) ?></a>
          </th>

          <th class="px-4">
            <a href="?sort=username&order=<?= $next_order ?>" class="flex items-center gap-1 font-medium">Username <?= sort_icon("username", $sort, $order) ?></a>
          </th>

          <th class="px-4">
            <a href="?sort=nama_lengkap&order=<?= $next_order ?>" class="flex items-center gap-1 font-medium">Nama Lengkap <?= sort_icon("nama_lengkap", $sort, $order) ?></a>
          </th>

          <th class="px-4">
            <a href="?sort=email&order=<?= $next_order ?>" class="flex items-center gap-1 font-medium">Email <?= sort_icon("email", $sort, $order) ?></a>
          </th>

          <th class="px-4">
            <a href="?sort=role&order=<?= $next_order ?>" class="flex items-center gap-1 font-medium">Role <?= sort_icon("role", $sort, $order) ?></a>
          </th>

          <th class="px-4">
            <a href="?sort=created_at&order=<?= $next_order ?>" class="flex items-center gap-1 font-medium">Tanggal Daftar <?= sort_icon("created_at", $sort, $order) ?></a>
          </th>

          <th class="px-4 text-center font-medium">Aksi</th>
        </tr>
      </thead>

      <tbody>
        <?php while ($u = $res->fetch_assoc()): ?>
          <tr class="border-b hover:bg-gray-50 transition" id="row-<?= $u['id_user'] ?>">

            <td class="py-3 px-4"><?= $u['id_user'] ?></td>
            <td class="px-4"><?= htmlspecialchars($u['username']) ?></td>
            <td class="px-4"><?= htmlspecialchars($u['nama_lengkap']) ?></td>
            <td class="px-4"><?= htmlspecialchars($u['email']) ?></td>

            <td class="px-4">
              <span class="px-2 py-1 rounded-full text-xs 
                <?= $u['role']=='admin' ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' ?>">
                <?= ucfirst($u['role']) ?>
              </span>
            </td>

            <td class="px-4"><?= $u['created_at'] ?></td>

            <td class="px-4 text-center">
              <div class="flex gap-2 justify-center">

                <!-- Profil -->
                <a href="user_view.php?id=<?= $u['id_user'] ?>"
                   class="px-2 py-1 bg-blue-100 text-blue-700 rounded-md text-xs hover:bg-blue-200">
                  👁 Profil
                </a>

                <!-- Edit -->
                <a href="user_edit.php?id=<?= $u['id_user'] ?>"
                   class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded-md text-xs hover:bg-yellow-200">
                  ✏️ Edit
                </a>

                <!-- Delete -->
                <button 
                   class="btn-delete px-2 py-1 bg-red-100 text-red-700 rounded-md text-xs hover:bg-red-200"
                   data-id="<?= $u['id_user'] ?>">
                  🗑 Hapus
                </button>

              </div>
            </td>

          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
document.addEventListener("click", function(e) {
    if (e.target.classList.contains("btn-delete")) {

        let id = e.target.getAttribute("data-id");
        let row = document.getElementById("row-" + id);

        Swal.fire({
            title: "Hapus User?",
            text: "User akan dihapus permanen.",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d33",
            cancelButtonColor: "#3085d6",
            confirmButtonText: "Ya, hapus!",
            cancelButtonText: "Batal"
        }).then((result) => {
            if (result.isConfirmed) {

                fetch("user_delete.php?id=" + id)
                .then(r => r.text())
                .then(() => {

                    row.style.transition = "0.4s";
                    row.style.opacity = "0";
                    row.style.transform = "translateX(-20px)";
                    setTimeout(() => row.remove(), 400);

                    Swal.fire(
                        "Berhasil!",
                        "User sudah dihapus.",
                        "success"
                    );
                });

            }
        });
    }
});
</script>

<?php include "footer.php"; ?>
