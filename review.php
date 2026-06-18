<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'helpon_db', 3307);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Ensure laborer_id is received via POST
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['laborer_id'])) {
    $laborer_id = $_POST['laborer_id'];
} else {
    echo "<script>alert('Laborer ID missing!'); window.location.href='home.php';</script>";
    exit();
}

$rating = "";
$comments = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_review'])) {
    if (isset($_SESSION['user_id'])) {
        $user_id = $_SESSION['user_id'];
        $rating = $_POST['rating'];
        $comments = $_POST['comments'];

        // Check if the review already exists
        $check_query = "SELECT * FROM review WHERE laborer_id='$laborer_id' AND user_id='$user_id'";
        $result = $conn->query($check_query);

        if ($result->num_rows > 0) {
            // Update the existing review
            $sql = "UPDATE review SET rating='$rating', comments='$comments' WHERE laborer_id='$laborer_id' AND user_id='$user_id'";
            $message = "Review updated successfully!";
        } else {
            // Insert a new review
            $sql = "INSERT INTO review (laborer_id, user_id, rating, comments) VALUES ('$laborer_id', '$user_id', '$rating', '$comments')";
            $message = "Review submitted successfully!";
        }

        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('$message'); window.location.href='home.html';</script>";
        } else {
            echo "<script>alert('Error submitting review: " . $conn->error . "');</script>";
        }
    } else {
        echo "<script>alert('User not logged in!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Review</title>
    <style>
    body {
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
        background: linear-gradient(#0A1A3A, #2C3E50); /* Navy to Gunmetal */
        background-size: 100vw 100vh;
        background-repeat: no-repeat;
        color: #F5F5F5; /* Cool White */
    }

    .container {
        width: 30%;
        margin: 50px auto;
        background: rgba(44, 62, 80, 0.9); /* Gunmetal with transparency */
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    h2 {
        text-align: center;
        color: #D4AF37; /* Gold */
    }

    form {
        width: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    label {
        width: 100%;
        text-align: left;
        margin-top: 10px;
        font-weight: bold;
        color: #F5F5F5; /* Cool White */
    }

    input, textarea {
        width: 100%;
        padding: 10px;
        margin-top: 5px;
        border: 2px solid #2C3E50; /* Gunmetal */
        border-radius: 5px;
        background: rgba(10, 26, 58, 0.5); /* Navy with transparency */
        color: #F5F5F5; /* Cool White */
        transition: all 0.3s ease-in-out;
    }

    input:hover, textarea:hover {
        border-color: #D4AF37; /* Gold */
    }

    input:focus, textarea:focus {
        outline: none;
        border-color: #D4AF37; /* Gold */
        box-shadow: 0 0 8px rgba(212, 175, 55, 0.5); /* Gold glow */
    }

    button {
        padding: 10px 15px;
        background-color: #0A1A3A; /* Navy */
        color: #F5F5F5; /* Cool White */
        border: none;
        border-radius: 5px;
        cursor: pointer;
        transition: 0.3s;
        margin-top: 15px;
    }

    button:hover {
        background-color: #2C3E50; /* Gunmetal */
    }

    .back-btn {
        position: absolute;
        top: 5px;
        left: 30px;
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

<h2>Submit Review</h2>
<div class="back-btn">
        <button class="link-back" onclick="history.back()">
            <img class="prof-back" src="back.png">
        </button>
    </div>
<form action="" method="POST" class="container">
    <label>Laborer ID:</label>
    <input type="text" name="laborer_id" value="<?php echo htmlspecialchars($laborer_id); ?>" readonly>

    <label>User ID:</label>
    <input type="text" name="user_id" value="<?php echo htmlspecialchars($_SESSION['user_id'] ?? ''); ?>" readonly>

    <label>Rating (1-5):</label>
    <input type="number" name="rating" min="1" max="5" required>

    <label>Comments:</label>
    <textarea name="comments" required></textarea>

    <button type="submit" name="submit_review">Submit Review</button>
</form>

</body>
</html>
