<?php
$conn = new mysqli('localhost', 'root', '', 'helpon_db', 3307);
if ($conn->connect_error) die("DB Error");

$skill = isset($_GET['skill']) ? $_GET['skill'] : "";
if ($skill) {
    $stmt = $conn->prepare("SELECT * FROM laborer_details WHERE skills = ?");
    $stmt->bind_param("s", $skill);
} else {
    $stmt = $conn->prepare("SELECT * FROM laborer_details");
}
$stmt->execute();
$result = $stmt->get_result();
$laborers = [];
while ($row = $result->fetch_assoc()) {
    $laborers[] = $row;
}
echo json_encode($laborers);
?>
