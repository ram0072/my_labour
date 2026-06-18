<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: reglabour.php"); // Redirect to reglabour.php if user_id is not set
    exit();
}

$userId = $_SESSION['user_id'];
$message = '';

// Database connection
$conn = new mysqli('localhost', 'root', '', 'helpon_db', 3307);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Fetch user type
$user_query = "SELECT user_type FROM users WHERE user_id = '$userId'";
$user_result = $conn->query($user_query);

if ($user_result->num_rows > 0) {
    $user_row = $user_result->fetch_assoc();
    $user_type = $user_row['user_type'];

    if ($user_type == 'customer') {
        echo "<script>alert('Access Denied: Customers are not allowed on this page.'); window.location.href='home.html';</script>";
        exit();
    }
}

// Enroll laborer
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['enroll'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $skills = mysqli_real_escape_string($conn, $_POST['skills']);
    $hourly_rate = mysqli_real_escape_string($conn, $_POST['hourly_rate']);
    $availability = mysqli_real_escape_string($conn, $_POST['availability']);

    $query = "INSERT INTO laborer_details (user_id, name, skills, hourly_rate, availability) 
              VALUES ('$userId', '$name', '$skills', '$hourly_rate', '$availability')";

    if (mysqli_query($conn, $query)) {
        $message = "<div class='success-message'>Laborer enrolled successfully!</div>";
    } else {
        $message = "<div class='error-message'>Error enrolling laborer: " . mysqli_error($conn) . "</div>";
    }
}

mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laborer Enrollment</title>
    <style>
    body {
        font-family: Arial, sans-serif;
        margin: 20px;
        background: linear-gradient(#0A1A3A, #2C3E50); /* Navy to Gunmetal */
        background-size: cover;
    }

    .container {
        max-width: 600px;
        margin: 50px auto;
        padding: 25px;
        background: rgba(44, 62, 80, 0.9); /* Gunmetal with transparency */
        border-radius: 15px;
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
        border: 2px solid rgba(245, 245, 245, 0.2); /* Cool White with transparency */
        color: #F5F5F5; /* Cool White */
    }

    .container:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.3);
    }

    h2 {
        text-align: center;
        color: #D4AF37; /* Gold */
    }

    label {
        display: block;
        margin-top: 10px;
        font-weight: bold;
        color: #F5F5F5; /* Cool White */
    }

    input, select, button {
        width: 100%;
        padding: 10px;
        margin-top: 5px;
        font-size: 16px;
        border: 2px solid #2C3E50; /* Gunmetal */
        border-radius: 8px;
        background: rgba(10, 26, 58, 0.5); /* Navy with transparency */
        color: #F5F5F5; /* Cool White */
        transition: all 0.3s ease-in-out;
    }

    select {
        appearance: none;
        position: relative;
        cursor: pointer;
    }

    select:hover, input:hover {
        border-color: #D4AF37; /* Gold */
    }

    select:focus, input:focus {
        outline: none;
        border-color: #D4AF37; /* Gold */
        box-shadow: 0 0 8px rgba(212, 175, 55, 0.5); /* Gold glow */
    }

    .dropdown-container {
        position: relative;
        width: 100%;
    }

    .dropdown-container::after {
        content: '\25BC';
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 16px;
        color: #D4AF37; /* Gold */
        pointer-events: none;
    }

    button {
        background-color: #0A1A3A; /* Navy */
        color: #F5F5F5; /* Cool White */
        border: none;
        cursor: pointer;
        margin-top: 15px;
    }

    button:hover {
        background-color: #2C3E50; /* Gunmetal */
    }

    .success-message {
        margin-top: 15px;
        color: #4CAF50;
        font-weight: bold;
    }

    .error-message {
        margin-top: 15px;
        color: #990000; /* Crimson Red */
        font-weight: bold;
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
        <h2>Laborer Enrollment Form</h2>
        <form method="post">
            <label for="user_id">User ID:</label>
            <input type="text" id="user_id" name="user_id" readonly value="<?= htmlspecialchars($userId) ?>">

            <label for="name">Name:</label>
            <input type="text" id="name" name="name" placeholder="Enter laborer's name" required>

            <label for="skills">Select Your Skill:</label>
            <div class="dropdown-container">
                <select id="skills" name="skills" required>
                    <option value="" disabled selected>Select a skill</option>
                    <option value="Electrician">Electrician</option>
                    <option value="Plumber">Plumber</option>
                    <option value="Carpenter">Carpenter</option>
                    <option value="Painter">Painter</option>
                    <option value="Cleaner">Cleaner</option>
                    <option value="Mechanic">Mechanic</option>
                    <option value="Gardener">Gardener</option>
                    <option value="Welder">Welder</option>
                    <option value="Multitasking">Multitasking</option> <!-- Unique feature -->
                </select>
            </div>

            <label for="hourly_rate">Hourly Rate:</label>
            <input type="number" id="hourly_rate" name="hourly_rate" placeholder="Enter hourly rate" step="0.01" required>

            <label for="availability">Availability:</label>
            <select id="availability" name="availability">
                <option value="available">Available</option>
                <option value="unavailable">Unavailable</option>
            </select>

            <button type="submit" name="enroll">Enroll</button>
        </form>
        <?= $message ?>
    </div>
</body>
</html>
