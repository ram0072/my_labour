<?php
header("Content-Type: application/json");

$conn = new mysqli('localhost','root','','helpon_db',3307);

if($conn->connect_error){
    echo json_encode([]);
    exit();
}

// ================= SAFE INPUT =================
$sender = isset($_GET['sender']) ? intval($_GET['sender']) : 0;
$receiver = isset($_GET['receiver']) ? intval($_GET['receiver']) : 0;

// ================= VALIDATION =================
if($sender == 0 || $receiver == 0){
    echo json_encode([]);
    exit();
}

// ================= QUERY =================
$sql = "SELECT * FROM chat_messages 
WHERE (sender_id=? AND receiver_id=?) 
OR (sender_id=? AND receiver_id=?) 
ORDER BY created_at ASC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("iiii", $sender, $receiver, $receiver, $sender);
$stmt->execute();

$result = $stmt->get_result();

$data = [];

while($row = $result->fetch_assoc()){
    $data[] = $row;
}

echo json_encode($data);

$stmt->close();
$conn->close();
?>