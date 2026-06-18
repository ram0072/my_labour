<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'helpon_db', 3307);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Get booking ID from URL
if (!isset($_GET['booking_id'])) {
    echo "<script>alert('No booking selected.'); window.location.href='booking_hist.php';</script>";
    exit();
}

$booking_id = $_GET['booking_id'];
$user_id = $_SESSION['user_id'];

// Fetch booking details
$query = "SELECT b.booking_id, l.name AS laborer_name, b.booking_date, b.time 
          FROM booking b
          JOIN laborer_details l ON b.laborer_id = l.laborer_id
          WHERE b.booking_id = '$booking_id' AND b.customer_id = '$user_id'";

$result = $conn->query($query);

if ($result->num_rows == 0) {
    echo "<script>alert('Invalid booking.'); window.location.href='booking_hist.php';</script>";
    exit();
}

$booking = $result->fetch_assoc();

// Handle cancellation
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $cancel_reason = $conn->real_escape_string($_POST['cancel_reason']);

    // Delete booking
    $delete_query = "DELETE FROM booking WHERE booking_id = '$booking_id' AND customer_id = '$user_id'";
    if ($conn->query($delete_query)) {
        echo "<script>alert('Booking cancelled successfully.'); window.location.href='booking_hist.php';</script>";
    } else {
        echo "<script>alert('Error cancelling booking.'); window.location.href='booking_hist.php';</script>";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cancel Booking</title>
    <style>
    body {
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
        background: linear-gradient(#0A1A3A, #2C3E50); /* Updated: Navy to Gunmetal */
        color: #F5F5F5; /* Updated: Cool White */
    }

    .container {
        width: 50%;
        margin: 50px auto;
        background: rgba(44, 62, 80, 0.9); /* Updated: Gunmetal with transparency */
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
        text-align: center;
    }

    h2 {
        color: #F5F5F5; /* Updated: Cool White */
    }

    p {
        font-size: 16px;
        margin: 10px 0;
        color: #D4AF37; /* Updated: Gold */
    }

    label {
        font-size: 16px;
        font-weight: bold;
        color: #F5F5F5; /* Updated: Cool White */
    }

    select {
        padding: 10px;
        font-size: 16px;
        margin-top: 10px;
        width: 100%;
        border-radius: 5px;
        border: 1px solid #2C3E50; /* Updated: Gunmetal */
        background: #0A1A3A; /* Updated: Navy */
        color: #F5F5F5; /* Updated: Cool White */
    }

    button {
        padding: 12px 15px;
        background-color: #0A1A3A; /* Updated: Navy */
        color: #F5F5F5; /* Updated: Cool White */
        border: none;
        border-radius: 5px;
        cursor: pointer;
        margin-top: 15px;
        transition: 0.3s ease-in-out;
    }

    button:hover {
        background-color: #990000; /* Updated: Crimson Red for destructive action */
    }

    .back-btn {
        display: block;
        margin-top: 20px;
        text-decoration: none;
        color: #F5F5F5; /* Updated: Cool White */
        background: #0A1A3A; /* Updated: Navy */
        padding: 10px 15px;
        border-radius: 5px;
        transition: 0.3s;
    }

    .back-btn:hover {
        background: #990000; /* Updated: Crimson Red */
    }
</style>
</head>
<body>
    <div class="container">
        <h2>Cancel Booking</h2>
        <p><strong>Laborer Name:</strong> <?php echo htmlspecialchars($booking['laborer_name']); ?></p>
        <p><strong>Booking Date:</strong> <?php echo htmlspecialchars($booking['booking_date']); ?></p>
        <p><strong>Time:</strong> <?php echo htmlspecialchars($booking['time']); ?></p>

        <form method="POST">
            <label for="cancel_reason">Cancellation Reason:</label>
            <select name="cancel_reason" required>
                <option value="" disabled selected>Select a reason</option>
                <option value="Change of plans">Change of plans</option>
                <option value="Found another laborer">Found another laborer</option>
                <option value="Emergency situation">Emergency situation</option>
                <option value="Other">Other</option>
            </select>
            <button type="submit">Confirm Cancellation</button>
        </form>

        <a href="booking_hist.php" class="back-btn">Back to Booking History</a>
    </div>
</body>
</html>
