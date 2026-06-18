<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Forgot Password | HELPON</title>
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
  h2 { color: #FFD700; margin-bottom: 20px; }
  input {
    width: 85%; padding: 10px; margin: 10px 0;
    border: none; border-radius: 5px;
    background: rgba(10,26,58,0.6);
    color: #F5F5F5; outline: none;
  }
  button {
    background: #FFD700; color: #0A1A3A;
    padding: 12px; border: none; border-radius: 6px;
    cursor: pointer; font-weight: bold; width: 100%;
  }
  button:hover { background: #F5F5F5; }
  .msg { margin-top: 10px; display: none; }
  a { color: #FFD700; text-decoration: none; }
</style>
</head>
<body>
  <div class="container">
    <h2>Forgot Password</h2>
    <p>Enter your registered email to receive an OTP.</p>
    <form id="otpForm">
      <input type="email" name="email" placeholder="Enter your email" required><br>
      <button type="submit">Send OTP</button>
      <p class="msg" id="msgBox"></p>
    </form>
    <p><a href="login.php">Back to Login</a></p>
  </div>

<script>
document.getElementById("otpForm").addEventListener("submit", function(e) {
  e.preventDefault();
  const formData = new FormData(this);
  const msg = document.getElementById("msgBox");
  msg.style.display = "block";
  msg.textContent = "Sending OTP...";
  fetch("otp_action.php", { method: "POST", body: formData })
    .then(res => res.json())
    .then(data => {
      msg.textContent = data.message;
      msg.style.color = data.status === "success" ? "#00ff7f" : "#ff4d4d";
      if (data.status === "success") {
        setTimeout(() => window.location.href = "verify_otp.php", 1200);
      }
    })
    .catch(() => msg.textContent = "Server error. Try again.");
});
</script>
</body>
</html>
