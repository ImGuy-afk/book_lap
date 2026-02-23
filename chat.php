<?php
require_once "config.php";
require_login();
if (is_admin()) header("Location: admin_chat.php");

$id_user = $_SESSION['user']['id_user'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Chat dengan Admin</title>
<link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">

<style>
/* ===== WhatsApp Style Chat Bubble ===== */

.chat-container {
  display: flex;
  flex-direction: column;
  gap: 10px;
}

.message-row {
  display: flex;
  width: 100%;
}

.message-row.right { justify-content: flex-end; }
.message-row.left  { justify-content: flex-start; }

.bubble {
  max-width: 70%;
  padding: 10px 14px;
  border-radius: 14px;
  line-height: 1.4;
  font-size: 15px;
  box-shadow: 0 1px 2px rgba(0,0,0,0.15);
}

/* user (saya) → kanan hijau */
.bubble.me {
  background: #DCF8C6;
  border-radius: 14px 14px 0 14px;
}

/* admin → kiri putih */
.bubble.admin {
  background: white;
  border: 1px solid #ddd;
  border-radius: 14px 14px 14px 0;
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

<div class="flex-1 flex justify-center items-center">
  <div class="bg-white w-full max-w-xl rounded-xl shadow flex flex-col h-[85vh]">

    <!-- Header -->
    <div class="bg-green-600 text-white px-4 py-3 font-semibold">
      Admin
    </div>

    <!-- Chat Messages -->
    <div id="chatBox" class="flex-1 overflow-y-auto p-4 bg-gray-50">
      <div id="chatMessages" class="chat-container"></div>
    </div>

    <!-- Input -->
    <form id="chatForm" class="p-4 flex gap-2 border-t bg-white">
      <input name="message" required class="flex-1 border rounded-full px-4 py-2 focus:outline-none" placeholder="Tulis pesan...">
      <button class="bg-green-600 text-white px-4 py-2 rounded-full">Kirim</button>
    </form>

  </div>
</div>

<script>
function loadChat(){
  fetch("load_chat.php?mode=user")
    .then(r => r.text())
    .then(t => {
      const box = document.getElementById("chatMessages");
      box.innerHTML = t;
      document.getElementById("chatBox").scrollTop =
        document.getElementById("chatBox").scrollHeight;
    });
}

setInterval(loadChat, 1000);
loadChat();

document.getElementById("chatForm").addEventListener("submit", e => {
  e.preventDefault();

  const f = new FormData(e.target);

  fetch("send_message.php", { method:"POST", body:f })
    .then(() => {
      e.target.message.value = "";
      loadChat();
    });
});
</script>

</body>
</html>
