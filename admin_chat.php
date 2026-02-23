<?php
require_once "config.php";
require_login();
if (!is_admin()) { header("Location: index.php"); exit; }

$users = [];
$q = "
  SELECT u.id_user, u.username,
         MAX(m.tanggal_kirim) AS last_time,
         SUM(CASE WHEN m.sender='user' AND m.is_read=0 THEN 1 ELSE 0 END) AS unread
  FROM users u
  LEFT JOIN messages m ON u.id_user=m.id_user
  WHERE u.role != 'admin'
  GROUP BY u.id_user
  ORDER BY last_time DESC
";
$res = $conn->query($q);
while ($r = $res->fetch_assoc()) $users[] = $r;

$active_id = isset($_GET['user_id']) ? (int)$_GET['user_id'] : ($users[0]['id_user'] ?? 0);
if ($active_id) {
  $conn->query("UPDATE messages SET is_read=1 WHERE id_user=$active_id AND sender='user'");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Admin Chat</title>
<link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">

<style>
/* ===== WhatsApp Style Chat Bubble ===== */

.chat-container {
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.message-row {
  display: flex;
  width: 100%;
}

.message-row.right { justify-content: flex-end; }
.message-row.left  { justify-content: flex-start; }

.bubble {
  max-width: 65%;
  padding: 10px 14px;
  border-radius: 12px;
  line-height: 1.4;
  box-shadow: 0 1px 1px rgba(0,0,0,0.15);
  font-size: 15px;
}

/* User bubble */
.bubble.user {
  background: #ffffff;
  border: 1px solid #ddd;
  border-radius: 12px 12px 12px 0;
}

/* Admin bubble */
.bubble.admin {
  background: #DCF8C6;
  border-radius: 12px 12px 0 12px;
}

.time {
  font-size: 11px;
  color: gray;
  margin-top: 4px;
  text-align: right;
}

#chatBox::-webkit-scrollbar { width: 6px; }
#chatBox::-webkit-scrollbar-thumb { background-color: #ccc; border-radius: 3px; }
</style>

</head>
<body class="bg-gray-100 flex flex-col h-screen">

<?php include "header.php"; ?>

<div class="flex flex-1 h-[calc(100vh-64px)]">

  <!-- Sidebar -->
  <div class="w-1/4 bg-white border-r overflow-y-auto">
    <div class="p-4 font-bold text-lg border-b">Daftar User</div>

    <?php foreach($users as $u): ?>
      <a href="?user_id=<?= $u['id_user'] ?>" 
         class="block px-4 py-3 hover:bg-gray-100 <?= $u['id_user']==$active_id?'bg-green-50':'' ?>">
         
        <div class="flex justify-between">
          <span><?= htmlspecialchars($u['username']) ?></span>

          <?php if($u['unread'] > 0): ?>
            <span class="bg-red-500 text-white text-xs px-2 py-1 rounded-full">
              <?= $u['unread'] ?>
            </span>
          <?php endif; ?>
        </div>

      </a>
    <?php endforeach; ?>
  </div>

  <!-- Chat Area -->
  <div class="w-3/4 flex flex-col">
    
    <!-- Header -->
    <div class="bg-green-600 text-white p-4 font-semibold">
      <?= $active_id ? "Chat dengan User #" . $active_id : "Pilih user untuk memulai chat" ?>
    </div>

    <!-- Chat Messages -->
    <div id="chatBox" class="flex-1 overflow-y-auto p-6 bg-gray-50">
      <div id="chatMessages" class="chat-container"></div>
    </div>

    <!-- Input -->
    <?php if($active_id): ?>
    <form id="chatForm" class="p-4 bg-white flex border-t gap-3 items-center">
      <input type="hidden" name="user_id" value="<?= $active_id ?>">
      
      <input name="message" required 
             class="flex-1 border rounded-full px-4 py-2 focus:outline-none" 
             placeholder="Ketik pesan...">
      
      <button class="bg-green-600 text-white px-5 py-2 rounded-full hover:bg-green-700">
        Kirim
      </button>
    </form>
    <?php endif; ?>

  </div>
</div>

<script>
function loadChat(){
  const box = document.getElementById("chatMessages");

  fetch("load_chat.php?user_id=<?= $active_id ?>&mode=admin")
    .then(r => r.text())
    .then(t => {
      box.innerHTML = t;
      document.getElementById("chatBox").scrollTop =
        document.getElementById("chatBox").scrollHeight;
    });
}

setInterval(loadChat, 1000);
loadChat();

document.getElementById("chatForm")?.addEventListener("submit", e => {
  e.preventDefault();
  const f = new FormData(e.target);
  f.append("is_admin", "1");

  fetch("send_message.php", { method: "POST", body: f })
    .then(() => {
      e.target.message.value = "";
      loadChat();
    });
});
</script>

</body>
</html>
