<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'helpon_db', 3307);
if ($conn->connect_error) die("Connection failed");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $otp = $_POST['otp'] ?? '';
  $newpass = $_POST['newpass'] ?? '';

  if (!isset($_SESSION['otp']) || time() > $_SESSION['otp_expiry']) {
    $msg = "OTP expired. Please request a new one.";
  } elseif ($otp == $_SESSION['otp']) {
    $email = $_SESSION['reset_email'];
    $hashed = password_hash($newpass, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("UPDATE users SET password=? WHERE email=?");
    $stmt->bind_param("ss", $hashed, $email);
    $stmt->execute();

    unset($_SESSION['otp'], $_SESSION['reset_email'], $_SESSION['otp_expiry']);
    $msg = "Password reset successful! Redirecting to login...";
    echo "<script>alert('$msg'); window.location.href='login.php';</script>";
    exit();
  } else {
    $msg = "Invalid OTP. Try again.";
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Verify OTP | HELPON</title>
<style>
  body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(#0A1A3A, #2C3E50);
    display: flex; justify-content: center; align-items: center;
    height: 100vh; color: #F5F5F5; margin: 0;
  }
  .container {
    background: rgba(44,62,80,0.9);
    padding: 30px; border-radius: 10px;
    width: 400px; text-align: center;
  }
  h2 { color: #FFD700; margin-bottom: 15px; }
  input {
    width: 85%; padding: 10px; margin: 10px 0;
    border: none; border-radius: 5px;
    background: rgba(10,26,58,0.6);
    color: #F5F5F5;
  }
  button {
    background: #FFD700; color: #0A1A3A;
    padding: 12px; border: none; border-radius: 6px;
    cursor: pointer; font-weight: bold; width: 100%;
  }
  button:hover { background: #F5F5F5; }
  .msg { color: #FFD700; }
</style>
</head>
<body>
  <div class="container">
    <h2>Verify OTP</h2>
    <p>Enter the OTP sent to your email and set a new password.</p>
    <form method="POST">
      <input type="text" name="otp" placeholder="Enter OTP" required><br>
      <input type="password" name="newpass" placeholder="Enter New Password" required><br>
      <button type="submit">Reset Password</button>
    </form>
    <?php if(isset($msg)) echo "<p class='msg'>$msg</p>"; ?>
  </div>
</body>
</html>
