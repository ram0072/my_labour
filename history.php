<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'helpon_db', 3307);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id']; // Get user ID from session

// Fetch booking history along with laborer names
$query = "SELECT 
            b.booking_id, 
            b.laborer_id, 
            l.name AS laborer_name, 
            b.booking_date, 
            b.time, 
            b.additional_details
          FROM booking b
          JOIN laborer_details l ON b.laborer_id = l.laborer_id
          WHERE b.customer_id = '$user_id'
          ORDER BY b.booking_date DESC";

$result = mysqli_query($conn, $query);

// Debugging: Check for errors
if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking History</title>
    <style>
    body {
        font-family: Arial, sans-serif;
        margin: 20px;
        background: linear-gradient(#0A1A3A, #2C3E50); /* Updated: Navy to Gunmetal */
        background-size: 100vw 100vh;
        background-repeat: no-repeat;
        color: #F5F5F5; /* Updated: Cool White */
    }

    table {
        width: 100%;
        background: rgba(44, 62, 80, 0.8); /* Updated: Gunmetal with transparency */
        border-collapse: collapse;
    }

    th, td {
        border: 1px solid #2C3E50; /* Updated: Gunmetal */
        padding: 8px;
        text-align: left;
        color: #F5F5F5; /* Updated: Cool White */
    }

    th {
        background-color: #0A1A3A; /* Updated: Navy */
    }

    button {
        padding: 8px 12px;
        background-color: #0A1A3A; /* Updated: Navy */
        color: #F5F5F5; /* Updated: Cool White */
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }

    button:hover {
        background-color: #2C3E50; /* Updated: Gunmetal */
    }

    .back-btn {
        position: absolute;
        top: 5px;
        left: 30px;
    }

    .link-back {
        color: #F5F5F5; /* Updated: Cool White */
        text-decoration: none;
        background: transparent;
        border: none;
    }

    .link-back:hover {
        background: transparent;
    }

    .prof-back {
        height: 50px;
        width: 50px;
    }
</style>
</head>
<body>
    <h2><center>Your Booking History</center></h2>
	<div class="back-btn">
        <button class="link-back" onclick="history.back()">
            <img class="prof-back" src="back.png">
        </button>
    </div>
    
    <?php if (mysqli_num_rows($result) > 0): ?>
        <table>
            <tr>
                <th>Booking ID</th>
                <th>Laborer ID</th>
                <th>Laborer Name</th>
                <th>Booking Date</th>
                <th>Time</th>
                <th>Additional Details</th>
                <th>Reviews</th>
                <th>Action</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['booking_id']); ?></td>
                <td><?php echo htmlspecialchars($row['laborer_id']); ?></td>
                <td><?php echo htmlspecialchars($row['laborer_name']); ?></td>
                <td><?php echo htmlspecialchars($row['booking_date']); ?></td>
                <td><?php echo htmlspecialchars($row['time']); ?></td>
                <td><?php echo htmlspecialchars($row['additional_details']); ?></td>
                <td>
		  <?php if (strtotime($row['booking_date']) < time()): ?>
                    <form action='review.php' method='POST'>
                        <input type='hidden' name='laborer_id' value='<?php echo $row['laborer_id']; ?>'>
                        <button type='submit'>Give Review</button>
                    </form>
		   <?php else: ?>
                        <span style='color: grey;'>Available after work done</span>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if (strtotime($row['booking_date']) > time()): ?>
                        <form action='cancel_booking.php' method='GET'>
                            <input type='hidden' name='booking_id' value='<?php echo $row['booking_id']; ?>'>
                            <button type='submit' onclick="return confirm('Are you sure you want to cancel this booking?');">Cancel</button>
                        </form>
                    <?php else: ?>
                        <span style='color: grey;'>Past Booking</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>No bookings found.</p>
    <?php endif; ?>
</body>
</html>

<?php
mysqli_close($conn);
?>
