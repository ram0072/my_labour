<?php
session_start(); // Start the session to store user data

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Database connection
    $conn = new mysqli('localhost', 'root', '', 'helpon_db');
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Get form data
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];

    // Check if the email exists
    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // Verify password
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['user_type'] = $user['user_type'];

            // Redirect based on user type
            if ($_SESSION['user_type'] == "customer") {
                echo "<script>alert('Login successful!'); window.location.href='booking.php';</script>";
            } else {
                echo "<script>alert('Login successful!'); window.location.href='labour.php';</script>";
            }
        } else {
            echo "<script>alert('Invalid password. Please try again.');</script>";
        }
    } else {
        echo "<script>alert('No user found with this email.');</script>";
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | HELPON</title>
  <style>
    @keyframes bgMove {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    @keyframes fadeSlide {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }

    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(-45deg, #0A1A3A, #2C3E50, #122B5E, #0B1F44);
      background-size: 400% 400%;
      animation: bgMove 10s ease infinite;
      margin: 0;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      color: #F5F5F5;
      overflow: hidden;
    }

    .login-container {
      background: rgba(44, 62, 80, 0.9);
      padding: 35px;
      border-radius: 14px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.4);
      width: 380px;
      text-align: center;
      animation: fadeSlide 1.2s ease-out;
      backdrop-filter: blur(6px);
      position: relative;
    }

    h2 {
      color: #FFD700;
      margin-bottom: 25px;
      letter-spacing: 1px;
      animation: fadeIn 1.5s ease;
    }

    .form-group {
      margin-bottom: 20px;
      position: relative;
    }

    .form-group label {
      display: block;
      font-weight: bold;
      margin-bottom: 5px;
      color: #F5F5F5;
    }

    .form-group input {
      width: 85%;
      padding: 12px;
      border: none;
      border-radius: 6px;
      background: rgba(10, 26, 58, 0.5);
      color: #F5F5F5;
      outline: none;
      font-size: 15px;
      transition: 0.3s ease;
      box-shadow: 0 0 0 rgba(255, 215, 0, 0);
    }

    input:focus {
      box-shadow: 0 0 8px rgba(255, 215, 0, 0.8);
      transform: scale(1.02);
    }

    input::placeholder {
      color: #D4AF37;
      letter-spacing: 0.5px;
    }

    .eye-icon {
      position: absolute;
      right: 30px;
      top: 50%;
      transform: translateY(-50%);
      cursor: pointer;
      color: #FFD700;
      font-size: 18px;
      transition: 0.3s ease;
    }

    .btn {
      width: 100%;
      background: linear-gradient(90deg, #FFD700, #F5F5F5);
      color: #0A1A3A;
      border: none;
      padding: 12px;
      border-radius: 6px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.4s ease;
      font-size: 16px;
      box-shadow: 0 0 12px rgba(255, 215, 0, 0.5);
    }

    .btn:hover {
      background: #FFD700;
      transform: translateY(-2px);
      box-shadow: 0 0 18px rgba(255, 215, 0, 0.8);
    }

    .register-link {
      color: #FFD700;
      text-decoration: none;
      margin-top: 12px;
      display: inline-block;
      transition: 0.3s;
    }

    .register-link:hover {
      text-decoration: underline;
      color: #fff;
    }

    .back-btn {
      position: absolute;
      top: 20px;
      left: 40px;
      z-index: 99;
    }

    .link-back {
      color: #F5F5F5;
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
      <img class="prof-back" src="back.png" alt="Back">
    </button>
  </div>

  <div class="login-container">
    <h2>Login</h2>
    <form method="POST" action="login.php">
      <div class="form-group">
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" placeholder="Enter your email" required>
      </div>
      <div class="form-group">
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" placeholder="Enter your password" required>
        <span class="eye-icon" onclick="togglePassword()">👁️</span>
      </div>
      <button type="submit" class="btn">Login</button>
    </form>
    <a href="register.php" class="register-link">Don't have an account? Register here</a>
  </div>

  <script>
    function togglePassword() {
      const passwordField = document.getElementById('password');
      if (passwordField.type === 'password') {
        passwordField.type = 'text';
      } else {
        passwordField.type = 'password';
      }
    }
  </script>
</body>
</html>
