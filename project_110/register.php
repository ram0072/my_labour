<?php
// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn = new mysqli('localhost', 'root', '', 'helpon_db');
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $phone = $conn->real_escape_string($_POST['phone']);
    $address = $conn->real_escape_string($_POST['address']);
    $user_type = $conn->real_escape_string($_POST['user_type']);

    $check_email = $conn->query("SELECT * FROM users WHERE email='$email'");
    if ($check_email->num_rows > 0) {
        echo "<script>alert('⚠️ Email already registered! Please log in or use another email.'); window.location.href='login.php';</script>";
        exit;
    }

    // File upload
    $target_dir = "uploads/";
    if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
    $file_name = $_FILES['identity_proof']['name'];
    $file_tmp = $_FILES['identity_proof']['tmp_name'];
    $file_ext = pathinfo($file_name, PATHINFO_EXTENSION);
    $new_file_name = $target_dir . uniqid() . "_proof." . $file_ext;
    $allowed_extensions = ['jpg', 'jpeg', 'png', 'pdf'];

    if (in_array(strtolower($file_ext), $allowed_extensions)) {
        if (move_uploaded_file($file_tmp, $new_file_name)) {
            $image_path = $conn->real_escape_string($new_file_name);
        } else {
            echo "<script>alert('Error uploading file.');</script>";
            exit;
        }
    } else {
        echo "<script>alert('Invalid file type. Only JPG, PNG, and PDF allowed.');</script>";
        exit;
    }

    $sql = "INSERT INTO users (name, email, password, phone, address, user_type, identity_proof)
            VALUES ('$name', '$email', '$password', '$phone', '$address', '$user_type', '$image_path')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('🎉 Registration Successful! You can now log in.'); window.location.href='login.php';</script>";
    } else {
        echo "<script>alert('Database Error: " . $conn->error . "');</script>";
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register | HELPON</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap');

body {
  margin: 0;
  height: 100vh;
  background: radial-gradient(circle at top left, #0A1A3A, #1b2735, #000);
  overflow: hidden;
  display: flex;
  justify-content: center;
  align-items: center;
  font-family: 'Poppins', sans-serif;
  color: white;
}

/* Floating particles background */
canvas#particles {
  position: fixed;
  top: 0; left: 0;
  width: 100%; height: 100%;
  z-index: 0;
}

/* Glassmorphism form container */
.register-container {
  position: relative;
  z-index: 1;
  width: 400px;
  padding: 30px 40px;
  background: rgba(255, 255, 255, 0.1);
  border-radius: 20px;
  backdrop-filter: blur(20px);
  box-shadow: 0 0 30px rgba(212,175,55,0.3);
  animation: fadeIn 1s ease;
  border: 1px solid rgba(255,255,255,0.2);
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(40px); }
  to { opacity: 1; transform: translateY(0); }
}

h2 {
  text-align: center;
  color: #FFD700;
  margin-bottom: 25px;
  font-weight: 700;
  font-size: 26px;
  text-shadow: 0 0 10px #D4AF37;
}

.form-group {
  position: relative;
  margin-bottom: 20px;
}

input, select {
  width: 100%;
  padding: 10px 12px;
  border: none;
  border-radius: 10px;
  background: rgba(255,255,255,0.15);
  color: #fff;
  font-size: 15px;
  outline: none;
}

input:focus, select:focus {
  background: rgba(255,255,255,0.25);
  box-shadow: 0 0 10px #FFD700;
}

/* Floating labels */
label {
  position: absolute;
  top: 12px;
  left: 12px;
  color: #ccc;
  pointer-events: none;
  transition: 0.3s ease;
  font-size: 14px;
}

input:focus + label,
input:not(:placeholder-shown) + label,
select:focus + label,
select:not(:placeholder-shown) + label {
  top: -10px;
  left: 10px;
  background: rgba(10,26,58,0.8);
  padding: 0 5px;
  font-size: 12px;
  color: #FFD700;
}

.eye-icon {
  position: absolute;
  right: 15px;
  top: 12px;
  cursor: pointer;
  color: #FFD700;
}

.btn {
  width: 100%;
  padding: 12px;
  border: none;
  border-radius: 10px;
  background: linear-gradient(135deg, #FFD700, #D4AF37);
  color: #0A1A3A;
  font-weight: 700;
  cursor: pointer;
  transition: 0.4s;
  font-size: 16px;
}

.btn:hover {
  transform: scale(1.05);
  box-shadow: 0 0 15px #FFD700;
}

.login-link {
  display: block;
  text-align: center;
  color: #FFD700;
  text-decoration: none;
  font-size: 14px;
  margin-top: 10px;
}

.login-link:hover {
  color: #fff;
  text-shadow: 0 0 8px #FFD700;
}

@media (max-width: 480px) {
  .register-container { width: 90%; padding: 25px; }
}
</style>
</head>

<body>
<canvas id="particles"></canvas>
<div class="register-container">
  <h2>Create Your Account</h2>
  <form method="POST" action="register.php" enctype="multipart/form-data">
    <div class="form-group">
      <input type="text" name="name" placeholder=" " required>
      <label>Full Name</label>
    </div>
    <div class="form-group">
      <input type="email" name="email" placeholder=" " required>
      <label>Email</label>
    </div>
    <div class="form-group">
      <input type="password" id="password" name="password" placeholder=" " required>
      <label>Password</label>
      <span class="eye-icon" onclick="togglePassword()">👁️</span>
    </div>
    <div class="form-group">
      <input type="number" name="phone" placeholder=" " required>
      <label>Phone</label>
    </div>
    <div class="form-group">
      <input type="text" name="address" placeholder=" " required>
      <label>Address</label>
    </div>
    <div class="form-group">
      <select name="user_type" required>
        <option value="" disabled selected hidden></option>
        <option value="customer">Customer</option>
        <option value="laborer">Laborer</option>
      </select>
      <label>User Type</label>
    </div>
    <div class="form-group">
      <input type="file" name="identity_proof" required>
      <label style="top:-10px; left:10px; background:rgba(10,26,58,0.8); font-size:12px; color:#FFD700;">Identity Proof (Aadhar / Voter ID)</label>
    </div>
    <button type="submit" class="btn">Register Now</button>
  </form>
  <a href="login.php" class="login-link">Already have an account? Login</a>
</div>

<script>
// Toggle password visibility
function togglePassword() {
  const pass = document.getElementById('password');
  pass.type = pass.type === 'password' ? 'text' : 'password';
}

// Simple floating particles animation
const canvas = document.getElementById('particles');
const ctx = canvas.getContext('2d');
let particles = [];
const num = 60;

function resize() {
  canvas.width = window.innerWidth;
  canvas.height = window.innerHeight;
}
window.addEventListener('resize', resize);
resize();

for (let i = 0; i < num; i++) {
  particles.push({
    x: Math.random() * canvas.width,
    y: Math.random() * canvas.height,
    r: Math.random() * 2,
    d: Math.random() + 0.2
  });
}

function draw() {
  ctx.clearRect(0, 0, canvas.width, canvas.height);
  ctx.fillStyle = "rgba(255,215,0,0.3)";
  for (let p of particles) {
    ctx.beginPath();
    ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
    ctx.fill();
  }
  move();
}

function move() {
  for (let p of particles) {
    p.y += p.d;
    if (p.y > canvas.height) p.y = 0;
  }
}

setInterval(draw, 30);
</script>
</body>
</html>
