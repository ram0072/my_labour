<?php
session_start();

$conn = new mysqli('localhost', 'root', '', 'helpon_db', 3307);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Check user type
$user_query = "SELECT user_type FROM users WHERE user_id = '$user_id'";
$user_result = $conn->query($user_query);

if ($user_result->num_rows > 0) {
    $user_row = $user_result->fetch_assoc();
    $user_type = $user_row['user_type'];

    if ($user_type == 'customer') {
        echo "<script>alert('Access Denied: Customers are not allowed on this page.'); window.location.href='home.html';</script>";
        exit();
    }
}

// Fetch laborer_id
$laborer_query = "SELECT laborer_id, availability FROM laborer_details WHERE user_id = '$user_id'";
$laborer_result = $conn->query($laborer_query);

if ($laborer_result->num_rows > 0) {
    $laborer_row = $laborer_result->fetch_assoc();
    $laborer_id = $laborer_row['laborer_id'];
    $availability = $laborer_row['availability'];
} else {
    echo "<script>alert('No laborer found'); window.location.href='reglabour2.php';</script>";
    exit();
}

// Toggle status
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['toggle_status'])) {
    $new_availability = ($availability == 'available') ? 'unavailable' : 'available';
    $conn->query("UPDATE laborer_details SET availability='$new_availability' WHERE laborer_id='$laborer_id'");
    $availability = $new_availability;
}

// BOOKINGS
$query = "SELECT u.user_id AS customer_id, u.name, u.address, 
                 b.booking_date, b.time, b.additional_details 
          FROM booking b 
          JOIN users u ON b.customer_id = u.user_id 
          WHERE b.laborer_id = $laborer_id 
          ORDER BY b.booking_date DESC, b.time DESC";

$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Laborer Notifications</title>

<style>
body {
    font-family: Arial;
    background: linear-gradient(#0A1A3A, #2C3E50);
    color: #F5F5F5;
}

.container {
    width: 80%;
    margin: 50px auto;
    background: rgba(44,62,80,0.8);
    padding: 20px;
    border-radius: 8px;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th, td {
    border: 1px solid #2C3E50;
    padding: 10px;
    text-align: center;
}

th {
    background: #0A1A3A;
}

.status-btn {
    padding: 10px;
    background: gold;
    border: none;
    cursor: pointer;
}

/* 💬 CHAT BUTTON */
.chat-btn {
    background: #25D366;
    color: black;
    padding: 6px 10px;
    text-decoration: none;
    border-radius: 5px;
    font-weight: bold;
}
.chat-btn:hover {
    opacity: 0.8;
}
</style>
</head>

<body>

<div class="container">

<h2>Booking Notifications</h2>

<form method="post">
    <p>Status: <?php echo ucfirst($availability); ?></p>
    <button type="submit" name="toggle_status" class="status-btn">
        Toggle Status
    </button>
</form>

<?php if ($result->num_rows > 0): ?>
<table>
    <tr>
        <th>Customer ID</th>
        <th>Customer Name</th>
        <th>Address</th>
        <th>Booking Date</th>
        <th>Booking Time</th>
        <th>Details</th>
        <th>Chat</th> <!-- ✅ NEW COLUMN -->
    </tr>

    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?php echo $row['customer_id']; ?></td>
        <td><?php echo $row['name']; ?></td>
        <td><?php echo $row['address']; ?></td>
        <td><?php echo $row['booking_date']; ?></td>
        <td><?php echo $row['time']; ?></td>
        <td><?php echo $row['additional_details']; ?></td>

        <!-- 💬 CHAT BUTTON -->
        <td>
            <a class="chat-btn"
               href="chat.php?worker_id=<?php echo $row['customer_id']; ?>">
               Chat
            </a>
        </td>
    </tr>
    <?php endwhile; ?>

</table>
<?php else: ?>
<p>No bookings found</p>
<?php endif; ?>

</div>

</body>
</html>

<?php $conn->close(); ?>