<?php
session_start();

$conn = new mysqli("localhost", "root", "", "helpon_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the user is logged in and is a laborer
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); // Redirect to login page if not authorized
    exit();
}

$user_id = $_SESSION['user_id'];

// Verify user type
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

// Fetch the laborer_id from the laborer_details table
$laborer_query = "SELECT laborer_id, availability FROM laborer_details WHERE user_id = '$user_id'";
$laborer_result = $conn->query($laborer_query);

if ($laborer_result->num_rows > 0) {
    $laborer_row = $laborer_result->fetch_assoc();
    $laborer_id = $laborer_row['laborer_id'];
    $availability = $laborer_row['availability']; // Fetch availability status
} else {
    echo "<script>alert('Error: No laborer details found, Do the labour registration in the registration page.'); window.location.href='reglabour2.php';</script>";
    exit();
}

// Toggle status if requested
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['toggle_status'])) {
    $new_availability = ($availability == 'available') ? 'unavailable' : 'available';
    $update_query = "UPDATE laborer_details SET availability = '$new_availability' WHERE laborer_id = '$laborer_id'";
    if ($conn->query($update_query) === TRUE) {
        $availability = $new_availability; // Update availability in the session
    }
}

// Retrieve necessary booking details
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laborer Notifications</title>
    <style>
    body {
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
        background: linear-gradient(#0A1A3A, #2C3E50); /* Navy to Gunmetal */
        background-size: cover;
        color: #F5F5F5; /* Cool White */
    }

    .container {
        width: 80%;
        margin: 50px auto;
        background: rgba(44, 62, 80, 0.8); /* Gunmetal with transparency */
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
        text-align: center;
    }

    h2 {
        color: #D4AF37; /* Gold */
    }

    table {
        width: 100%;
        background: rgba(44, 62, 80, 0.6); /* Gunmetal with transparency */
        border-collapse: collapse;
    }

    th, td {
        border: 1px solid #2C3E50; /* Gunmetal */
        padding: 10px;
        text-align: center;
        color: #F5F5F5; /* Cool White */
    }

    th {
        background-color: #0A1A3A; /* Navy */
    }

    .no-bookings {
        font-size: 18px;
        color: #D4AF37; /* Gold */
        margin-top: 20px;
    }

    .status-toggle {
        margin-top: 20px;
    }

    .status-btn {
        padding: 10px 20px;
        font-size: 16px;
        color: #F5F5F5; /* Cool White */
        border: none;
        border-radius: 5px;
        cursor: pointer;
        background-color: <?php echo ($availability == 'available') ? '#0A1A3A' : '#990000'; ?>; /* Navy or Crimson */
    }

    .status-btn:hover {
        background-color: #2C3E50; /* Gunmetal */
    }

    .back-btn {
        position: absolute;
        top: 20px;
        left: 40px;
    }

    .link-back {
        color: #F5F5F5; /* Cool White */
        text-decoration: none;
        background: transparent;
        border: none;
    }

    .link-back:hover {
        text-decoration: underline;
    }

    .prof-back {
        height: 50px;
        width: 50px;
    }
</style>
</head>
<body>
    <div class="back-btn">
        <button class="link-back" onclick="history.back()">
            <img class="prof-back" src="back.png">
        </button>
    </div>

    <div class="container">
        <h2>Booking Notifications</h2>

        <!-- Availability Toggle Button -->
        <form method="post">
            <div class="status-toggle">
                <p>Current Status: <span id="status-text"><?php echo ucfirst($availability); ?></span></p>
                <button type="submit" name="toggle_status" class="status-btn">
                    Set as <?php echo ($availability == 'available') ? 'Unavailable' : 'Available'; ?>
                </button>
            </div>
        </form>

        <?php if ($result->num_rows > 0): ?>
            <table>
                <tr>
                    <th>Customer ID</th>
                    <th>Customer Name</th>
                    <th>Address</th>
                    <th>Booking Date</th>
                    <th>Booking Time</th>
                    <th>Additional Details</th>
                </tr>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['customer_id']; ?></td>
                        <td><?php echo $row['name']; ?></td>
                        <td><?php echo $row['address']; ?></td>
                        <td><?php echo $row['booking_date']; ?></td>
                        <td><?php echo $row['time']; ?></td>
                        <td><?php echo $row['additional_details']; ?></td>
                    </tr>
                <?php endwhile; ?>
            </table>
        <?php else: ?>
            <p class="no-bookings">No new bookings.</p>
        <?php endif; ?>
    </div>
</body>
</html>

<?php
$conn->close(); // Close database connection
?>
