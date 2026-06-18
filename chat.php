<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$conn = new mysqli('localhost','root','','helpon_db',3307);

$sender_id = $_SESSION['user_id'];

// SAFE receiver check
$receiver_id = isset($_GET['worker_id']) ? intval($_GET['worker_id']) : 0;

if ($receiver_id == 0) {
    die("Invalid Worker ID");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>HELPON Chat</title>

<style>
body {
    margin: 0;
    font-family: Arial;
    background: #0b141a;
    color: white;
}

/* HEADER */
.header {
    background: #202c33;
    padding: 15px;
    text-align: center;
    font-weight: bold;
    color: #25D366;
}

/* CHAT BOX */
.chat-box {
    width: 100%;
    max-width: 500px;
    margin: auto;
    height: 100vh;
    display: flex;
    flex-direction: column;
}

/* MESSAGES */
.messages {
    flex: 1;
    overflow-y: auto;
    padding: 10px;
    background: #0b141a;
}

/* MESSAGE BUBBLES */
.msg {
    max-width: 70%;
    padding: 10px;
    margin: 6px;
    border-radius: 10px;
    word-wrap: break-word;
    font-size: 14px;
}

/* RIGHT SIDE (YOU) */
.me {
    background: #005c4b;
    margin-left: auto;
    text-align: right;
}

/* LEFT SIDE (OTHER) */
.other {
    background: #202c33;
    margin-right: auto;
}

/* INPUT AREA */
.input-box {
    display: flex;
    padding: 10px;
    background: #202c33;
}

input {
    flex: 1;
    padding: 10px;
    border: none;
    border-radius: 20px;
    outline: none;
}

button {
    margin-left: 10px;
    background: #25D366;
    border: none;
    padding: 10px 15px;
    border-radius: 50%;
    cursor: pointer;
    color: white;
}
</style>
</head>

<body>

<div class="chat-box">

<!-- HEADER -->
<div class="header">
    HELPON Chat 💬
</div>

<!-- MESSAGES -->
<div id="messages" class="messages"></div>

<!-- INPUT -->
<div class="input-box">
    <input type="text" id="msgBox" placeholder="Type a message">
    <button onclick="sendMsg()">➤</button>
</div>

</div>

<script>
const sender = <?php echo $sender_id; ?>;
const receiver = <?php echo $receiver_id; ?>;

// ================= LOAD MESSAGES =================
function loadMessages(){
    fetch("load_chat.php?sender="+sender+"&receiver="+receiver)
    .then(res => res.json())
    .then(data => {

        let box = document.getElementById("messages");
        box.innerHTML = "";

        data.forEach(m => {
            box.innerHTML += `
                <div class="msg ${m.sender_id == sender ? 'me' : 'other'}">
                    ${m.message}
                </div>
            `;
        });

        box.scrollTop = box.scrollHeight;
    })
    .catch(err => console.log("Load error:", err));
}

// ================= SEND MESSAGE =================
function sendMsg(){
    let msg = document.getElementById("msgBox").value.trim();

    if(msg === "") return;

    fetch("send_chat.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "sender="+sender+"&receiver="+receiver+"&message="+encodeURIComponent(msg)
    })
    .then(res => res.text())
    .then(data => {
        console.log("SEND:", data);
        document.getElementById("msgBox").value = "";
        loadMessages();
    })
    .catch(err => console.log("Send error:", err));
}

// ================= REAL TIME FEEL =================
setInterval(loadMessages, 1000);
loadMessages();
</script>

</body>
</html>