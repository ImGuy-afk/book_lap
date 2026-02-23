<?php
require_once "config.php";

$user_id = isset($_GET['user_id']) ? (int)$_GET['user_id'] : $_SESSION['user']['id_user'];
$mode = isset($_GET['mode']) ? $_GET['mode'] : 'user'; // admin / user

$stmt = $conn->prepare("
    SELECT sender, message, tanggal_kirim 
    FROM messages
    WHERE id_user = ?
    ORDER BY tanggal_kirim ASC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$last_date = "";

while ($row = $result->fetch_assoc()):

    /* ================================
       PENENTUAN POSISI BUBBLE
       ================================ */

    if ($mode == "admin") {
        // Admin melihat chat
        $rowClass  = ($row['sender'] == 'admin') ? 'right' : 'left';
        $bubbleCls = ($row['sender'] == 'admin') ? 'me' : 'admin';
    } else {
        // User melihat chat
        $rowClass  = ($row['sender'] == 'admin') ? 'left' : 'right';
        $bubbleCls = ($row['sender'] == 'admin') ? 'admin' : 'me';
    }

    /* ================================
       TAMPILKAN LABEL TANGGAL
       ================================ */

    $msg_date = date('Y-m-d', strtotime($row['tanggal_kirim']));
    $today = date('Y-m-d');
    $yesterday = date('Y-m-d', strtotime('-1 day'));

    if ($msg_date != $last_date):
        echo "<div class='text-center text-xs text-gray-500 my-4 font-semibold'>";
        if ($msg_date == $today) echo "Hari ini";
        elseif ($msg_date == $yesterday) echo "Kemarin";
        else echo date('d M Y', strtotime($msg_date));
        echo "</div>";
        $last_date = $msg_date;
    endif;
?>

<!-- ======= CHAT BUBBLE ======= -->
<div class="message-row <?= $rowClass ?>">
    <div>
        <div class="bubble <?= $bubbleCls ?>">
            <?= nl2br(htmlspecialchars($row['message'])) ?>
        </div>
        <div class="time">
            <?= date('H:i', strtotime($row['tanggal_kirim'])) ?>
        </div>
    </div>
</div>

<?php endwhile; ?>
