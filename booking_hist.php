<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'helpon_db', 3307);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch booking history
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
if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Booking History | HELPoN</title>

<style>
/* Animated Gradient Background */
body {
    font-family: 'Poppins', sans-serif;
    margin: 0;
    min-height: 100vh;
    background: linear-gradient(135deg, #0A1A3A, #1E3A8A, #2C3E50);
    background-size: 400% 400%;
    animation: gradientMove 10s ease infinite;
    display: flex;
    justify-content: center;
    align-items: center;
    color: #fff;
}

@keyframes gradientMove {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

/* Container */
.container {
    width: 90%;
    max-width: 1000px;
    background: rgba(255, 255, 255, 0.08);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    padding: 30px;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
    animation: fadeIn 1s ease-in-out;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(15px); }
    to { opacity: 1; transform: translateY(0); }
}

/* Header */
h2 {
    text-align: center;
    font-size: 2rem;
    margin-bottom: 25px;
    color: #00BFFF;
    text-shadow: 0 0 20px #1E90FF;
}

/* Table */
table {
    width: 100%;
    border-collapse: collapse;
    border-radius: 10px;
    overflow: hidden;
}

th, td {
    padding: 14px 12px;
    text-align: center;
}

th {
    background-color: rgba(10, 26, 58, 0.9);
    color: #00BFFF;
    text-transform: uppercase;
    letter-spacing: 1px;
}

td {
    background-color: rgba(255, 255, 255, 0.1);
    transition: background 0.3s ease;
}

tr:hover td {
    background-color: rgba(255, 255, 255, 0.2);
}

/* Buttons */
button {
    padding: 8px 14px;
    border: none;
    border-radius: 6px;
    background: linear-gradient(90deg, #007BFF, #00BFFF);
    color: white;
    cursor: pointer;
    transition: 0.3s;
    font-weight: 500;
}

button:hover {
    transform: scale(1.05);
    background: linear-gradient(90deg, #00BFFF, #1E90FF);
}

/* Back Button */
.back-btn {
    position: absolute;
    top: 20px;
    left: 20px;
}

.back-btn img {
    width: 45px;
    height: 45px;
    cursor: pointer;
    filter: drop-shadow(0 0 5px #00BFFF);
    transition: 0.3s;
}

.back-btn img:hover {
    transform: scale(1.1);
}

/* Empty Message */
.empty-msg {
    text-align: center;
    font-size: 1.2rem;
    color: #eee;
    margin-top: 20px;
}
</style>
</head>

<body>
<div class="container">
    <div class="back-btn">
        <img src="back.png" alt="Back" onclick="history.back()">
    </div>

    <h2>Your Booking History</h2>

    <?php if (mysqli_num_rows($result) > 0): ?>
        <table>
            <tr>
                <th>Booking ID</th>
                <th>Laborer ID</th>
                <th>Laborer Name</th>
                <th>Booking Date</th>
                <th>Time</th>
                <th>Details</th>
                <th>Review</th>
                <th>Action</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?= htmlspecialchars($row['booking_id']); ?></td>
                <td><?= htmlspecialchars($row['laborer_id']); ?></td>
                <td><?= htmlspecialchars($row['laborer_name']); ?></td>
                <td><?= htmlspecialchars($row['booking_date']); ?></td>
                <td><?= htmlspecialchars($row['time']); ?></td>
                <td><?= htmlspecialchars($row['additional_details']); ?></td>
                <td>
                    <?php if (strtotime($row['booking_date']) < time()): ?>
                        <form action="review.php" method="POST">
                            <input type="hidden" name="laborer_id" value="<?= $row['laborer_id']; ?>">
                            <button type="submit">Give Review</button>
                        </form>
                    <?php else: ?>
                        <span style="color: #aaa;">After Work</span>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if (strtotime($row['booking_date']) > time()): ?>
                        <form action="cancel_booking.php" method="GET" onsubmit="return confirm('Cancel this booking?');">
                            <input type="hidden" name="booking_id" value="<?= $row['booking_id']; ?>">
                            <button type="submit" style="background: linear-gradient(90deg,#FF4B2B,#FF416C);">Cancel</button>
                        </form>
                    <?php else: ?>
                        <span style="color: #888;">Completed</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p class="empty-msg">You don’t have any bookings yet.</p>
    <?php endif; ?>
</div>
</body>
</html>

<?php
mysqli_close($conn);
?>
