<?php
require_once "config.php";

$id_user = $_GET['id_user'] ?? 0;

$stmt = $conn->prepare("SELECT * FROM messages WHERE id_user = ? ORDER BY created_at ASC");
$stmt->bind_param("i", $id_user);
$stmt->execute();
$result = $stmt->get_result();

$last_date = "";

while ($row = $result->fetch_assoc()):
    $current_date = date("d M Y", strtotime($row['created_at']));

    // Tampilkan header tanggal jika beda dari sebelumnya
    if ($current_date !== $last_date):
        $last_date = $current_date;
?>
        <div class="text-center text-xs text-gray-500 my-3 font-semibold">
            <?= $current_date ?>
        </div>
<?php
    endif;
?>

<div class="my-2 <?= $row['sender'] === 'admin' ? 'text-right' : 'text-left' ?>">
    <div class="<?= $row['sender'] === 'admin' ? 'bg-green-600 text-white ml-auto' : 'bg-gray-300 text-gray-800 mr-auto' ?> inline-block px-3 py-2 rounded-lg shadow">
        <?= htmlspecialchars($row['message']) ?>
    </div>
    <div class="text-xs text-gray-500 mt-1">
        <?= date("H:i", strtotime($row['created_at'])) ?>
    </div>
</div>

<?php endwhile; ?>
