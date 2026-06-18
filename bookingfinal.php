<?php
session_start();

// Get laborer_id from POST and store it in session
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['laborer_id'])) {
    $_SESSION['laborer_id'] = $_POST['laborer_id'];
}

// Database connection
$conn = new mysqli('localhost', 'root', '', 'helpon_db', 3307);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email'], $_POST['booking_date'], $_POST['time'])) {
    $email = $conn->real_escape_string($_POST['email']);
    $laborer_id = $conn->real_escape_string($_SESSION['laborer_id']);
    $booking_date = $conn->real_escape_string($_POST['booking_date']);
    $time = $conn->real_escape_string($_POST['time']);
    $additional_details = $conn->real_escape_string($_POST['additional_details']);

    // Fetch customer_id using email
    $sql = "SELECT user_id FROM users WHERE email = '$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $customer_id = $row['user_id'];

        // Check if the laborer is already booked at the same date and time
        $check_sql = "SELECT * FROM booking WHERE laborer_id = '$laborer_id' AND booking_date = '$booking_date' AND time = '$time'";
        $check_result = $conn->query($check_sql);

        if ($check_result->num_rows > 0) {
            echo "<script>alert('This laborer is already booked at that time. Try another slot.');</script>";
        } else {
            $insert_sql = "INSERT INTO booking (customer_id, laborer_id, booking_date, time, additional_details, status, created_at) 
                           VALUES ('$customer_id', '$laborer_id', '$booking_date', '$time', '$additional_details', 'pending', NOW())";

            if ($conn->query($insert_sql) === TRUE) {
                echo "<script>alert('Booking Confirmed Successfully!'); window.location.href = 'home.html';</script>";
            } else {
                echo "<script>alert('Error: Unable to finalize booking.');</script>";
            }
        }
    } else {
        echo "<script>alert('Email not found. Please register first.');</script>";
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Finalize Booking</title>
<style>
    * {
        box-sizing: border-box;
        font-family: 'Poppins', sans-serif;
    }

    body {
        background: linear-gradient(135deg, #0A1A3A, #2C3E50);
        height: 100vh;
        margin: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #F5F5F5;
    }

    .container {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(12px);
        padding: 40px 30px;
        border-radius: 20px;
        width: 90%;
        max-width: 420px;
        box-shadow: 0 0 30px rgba(0, 0, 0, 0.3);
        animation: fadeIn 1s ease-in-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    h1 {
        text-align: center;
        font-size: 28px;
        color: #FFD700;
        margin-bottom: 25px;
    }

    .form-group {
        position: relative;
        margin-bottom: 25px;
    }

    input, textarea {
        width: 100%;
        padding: 12px;
        font-size: 16px;
        border: none;
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.15);
        color: #fff;
        outline: none;
    }

    label {
        position: absolute;
        top: 12px;
        left: 15px;
        color: #ccc;
        pointer-events: none;
        transition: 0.3s;
        font-size: 15px;
    }

    input:focus + label,
    input:valid + label,
    textarea:focus + label,
    textarea:valid + label {
        top: -10px;
        left: 10px;
        font-size: 13px;
        color: #FFD700;
    }

    button {
        width: 100%;
        padding: 12px;
        background-color: #FFD700;
        border: none;
        color: #0A1A3A;
        border-radius: 8px;
        font-size: 16px;
        font-weight: bold;
        cursor: pointer;
        transition: 0.3s;
    }

    button:hover {
        background-color: #fff;
        color: #0A1A3A;
        box-shadow: 0 0 15px #FFD700;
    }

    .back-btn {
        position: absolute;
        top: 25px;
        left: 25px;
    }

    .back-btn img {
        height: 45px;
        width: 45px;
        border-radius: 50%;
        transition: 0.3s;
    }

    .back-btn img:hover {
        transform: scale(1.1);
    }

    textarea {
        resize: none;
        height: 80px;
    }

    @media (max-width: 480px) {
        .container {
            width: 90%;
            padding: 25px 20px;
        }
    }
</style>
</head>
<body>
    <div class="back-btn">
        <button onclick="history.back()" style="background:none;border:none;">
            <img src="back.png" alt="Back">
        </button>
    </div>

    <div class="container">
        <h1>Finalize Booking</h1>
        <form method="POST">
            <div class="form-group">
                <input type="text" id="laborer_id" name="laborer_id" 
                       value="<?php echo $_GET['laborer_id'] ?? ''; ?>" readonly required>
                <label for="laborer_id">Laborer ID</label>
            </div>

            <div class="form-group">
                <input type="email" id="email" name="email" required>
                <label for="email">Enter Your Email</label>
            </div>

            <div class="form-group">
                <input type="date" id="booking_date" name="booking_date" required>
                <label for="booking_date">Booking Date</label>
            </div>

            <div class="form-group">
                <input type="time" id="time" name="time" required>
                <label for="time">Booking Time</label>
            </div>

            <div class="form-group">
                <textarea id="additional_details" name="additional_details" required></textarea>
                <label for="additional_details">Additional Details</label>
            </div>

            <button type="submit">Confirm Booking</button>
        </form>
    </div>
</body>
</html>
