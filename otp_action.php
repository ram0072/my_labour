<?php
session_start();
header('Content-Type: application/json');

$conn = new mysqli('localhost', 'root', '', 'helpon_db', 3307);
if ($conn->connect_error) {
  echo json_encode(["status" => "error", "message" => "Database connection failed"]);
  exit();
}

$email = $_POST['email'] ?? '';
if (empty($email)) {
  echo json_encode(["status" => "error", "message" => "Email is required"]);
  exit();
}

// Check if user exists
$stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
  echo json_encode(["status" => "error", "message" => "No user found with this email"]);
  exit();
}

// Generate OTP
$otp = rand(100000, 999999);
$_SESSION['reset_email'] = $email;
$_SESSION['otp'] = $otp;
$_SESSION['otp_expiry'] = time() + 300; // 5 minutes validity

// Send OTP to email
$subject = "HELPON Password Reset OTP";
$message = "Your OTP for password reset is: $otp \nIt is valid for 5 minutes.";
$headers = "From: helpon-noreply@system.com";

if (mail($email, $subject, $message, $headers)) {
  echo json_encode(["status" => "success", "message" => "OTP sent successfully to your email"]);
} else {
  echo json_encode(["status" => "error", "message" => "Failed to send OTP. Try again."]);
}
?>
