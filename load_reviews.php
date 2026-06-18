<?php
$conn = new mysqli('localhost', 'root', '', 'helpon_db', 3307);
if ($conn->connect_error) die("DB Error");

$id = intval($_GET['laborer_id']);
$stmt = $conn->prepare("SELECT rating, comments FROM review WHERE laborer_id = ? ORDER BY review_date DESC");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$reviews = [];
while ($row = $result->fetch_assoc()) {
    $reviews[] = $row;
}
echo json_encode($reviews);
?>
