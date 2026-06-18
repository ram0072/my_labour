<?php
session_start();

// Database connection
$conn = new mysqli('localhost', 'root', '', 'helpon_db', 3307);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password']; // No need to escape this as bcrypt handles it securely

    // Fetch the hashed password from the database
    $query = "SELECT user_id, password, user_type FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
	
	//verify weather the user_type is labour
	if($row['user_type']=='customer'){
	   $message="<div class='error-message'>You are registered as a customer!</div>";
	}

	else{

        // Verify the entered password against the hashed password
        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['user_id']; // Store user_id in session
            header("Location: reglabour2.php"); // Redirect to reglabour2.php
            exit();
        } else {
            $message = "<div class='error-message'>Invalid email or password!</div>";
        }
	}
    } else {
        $message = "<div class='error-message'>Invalid email or password!</div>";
    }
}

mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify User</title>
    <style>
    body {
        background: linear-gradient(#0A1A3A, #2C3E50); /* Navy to Gunmetal */
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }

    .container {
        position: relative;
        max-width: 400px;
        background: rgba(44, 62, 80, 0.8); /* Gunmetal with transparency */
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        text-align: center;
        color: #F5F5F5; /* Cool White */
    }

    label {
        display: block;
        margin-top: 10px;
        font-weight: bold;
        color: #F5F5F5; /* Cool White */
    }

    input {
        width: 100%;
        padding: 10px;
        margin-top: 5px;
        border: 1px solid #2C3E50; /* Gunmetal */
        border-radius: 5px;
        background: rgba(10, 26, 58, 0.5); /* Navy with transparency */
        color: #F5F5F5; /* Cool White */
    }

    input::placeholder {
        color: #D4AF37; /* Gold */
    }

    .eye-icon {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        cursor: pointer;
        font-size: 18px;
        color: #D4AF37; /* Gold */
    }

    button {
        width: 100%;
        padding: 10px;
        margin-top: 15px;
        background-color: #0A1A3A; /* Navy */
        color: #F5F5F5; /* Cool White */
        border: none;
        border-radius: 5px;
        cursor: pointer;
        transition: 0.3s;
    }

    button:hover {
        background-color: #2C3E50; /* Gunmetal */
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
	  <div class="back-btn-pos"><button class="link-back" onclick="history.back()"><img class="prof-back" src="back.png"></button></div>
	</div>
    <div class="container">
        <h2>Verify User</h2>
        <form method="post">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" placeholder="Enter your email" required>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" placeholder="Enter your password" required>
	    <span class="eye-icon" onclick="togglePassword()">👁️</span>
            <button type="submit">Verify</button>
        </form>
        <?= $message ?>
    </div>
<script>
function togglePassword() {
        const passwordField = document.getElementById('password');
        const eyeIcon = document.querySelector('.eye-icon');
        
        if (passwordField.type === 'password') {
            passwordField.type = 'text'; // Show password
        } else {
            passwordField.type = 'password'; // Hide password
        }
    }
</script>
</body>
</html>
