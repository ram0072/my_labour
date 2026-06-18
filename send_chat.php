<?php
$conn = new mysqli('localhost','root','','helpon_db',3307);

if($conn->connect_error){
    die("DB Connection Failed");
}

// ================= SAFE INPUT =================
$sender = isset($_POST['sender']) ? intval($_POST['sender']) : 0;
$receiver = isset($_POST['receiver']) ? intval($_POST['receiver']) : 0;
$message = isset($_POST['message']) ? trim($_POST['message']) : "";

// ================= VALIDATION =================
if($sender == 0 || $receiver == 0 || $message == ""){
    die("Missing or invalid data");
}

// ================= INSERT =================
$stmt = $conn->prepare("
    INSERT INTO chat_messages(sender_id, receiver_id, message)
    VALUES (?, ?, ?)
");

$stmt->bind_param("iis", $sender, $receiver, $message);

if($stmt->execute()){
    echo "OK";
} else {
    echo "ERROR";
}

$stmt->close();
$conn->close();
?>