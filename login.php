<?php
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

// =========================
// DATABASE CONNECTION
// =========================

$conn = new mysqli('localhost', 'root', '', 'helpon_db', 3307);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// =========================
// LOGIN PROCESS
// =========================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // =========================
    // ADMIN LOGIN
    // =========================

    if($email === "admin@gmail.com" && $password === "admin"){

        $_SESSION['admin'] = true;
        $_SESSION['admin_name'] = "Administrator";

        echo "
        <script>
            alert('Admin Login Successful');
            window.location.href='admin.php';
        </script>
        ";

        exit;
    }

    // =========================
    // NORMAL USER LOGIN
    // =========================

    $email = $conn->real_escape_string($email);

    $sql = "SELECT * FROM users WHERE email='$email'";

    $result = $conn->query($sql);

    if ($result->num_rows > 0) {

        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {

            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['user_type'] = $user['user_type'];

            echo "<script>alert('Login Successful!');</script>";

            // CUSTOMER LOGIN

            if ($user['user_type'] == 'customer') {

                echo "
                <script>
                    window.location.href='booking.php';
                </script>
                ";

            }

            // LABOUR LOGIN

            else {

                echo "
                <script>
                    window.location.href='labour.php';
                </script>
                ";
            }

        } else {

            echo "
            <script>
                alert('Invalid Password!');
            </script>
            ";
        }

    } else {

        echo "
        <script>
            alert('Email not found!');
        </script>
        ";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>HELPON Login</title>

<style>

@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{

    font-family:'Poppins',sans-serif;

    min-height:100vh;

    display:flex;
    justify-content:center;
    align-items:center;

    overflow:hidden;

    background:linear-gradient(135deg,#06111f,#0A1A3A,#000);

    position:relative;
}

/* =========================
BACKGROUND PARTICLES
========================= */

canvas{

    position:fixed;

    top:0;
    left:0;

    width:100%;
    height:100%;

    z-index:0;
}

/* =========================
WORKER IMAGES
========================= */

.worker-bg{

    position:fixed;

    width:100%;
    height:100%;

    top:0;
    left:0;

    z-index:0;

    pointer-events:none;
}

.worker{

    position:absolute;

    opacity:0.10;

    animation:float 6s ease-in-out infinite;
}

.worker1{

    width:180px;

    top:10%;
    left:5%;
}

.worker2{

    width:220px;

    bottom:10%;
    right:5%;

    animation-delay:2s;
}

.worker3{

    width:160px;

    top:40%;
    left:42%;

    animation-delay:4s;
}

@keyframes float{

    0%{
        transform:translateY(0px);
    }

    50%{
        transform:translateY(-25px);
    }

    100%{
        transform:translateY(0px);
    }
}

/* =========================
LOGIN CARD
========================= */

.login-container{

    position:relative;

    z-index:1;

    width:420px;

    padding:40px;

    border-radius:25px;

    background:rgba(255,255,255,0.08);

    backdrop-filter:blur(20px);

    border:1px solid rgba(255,255,255,0.15);

    box-shadow:
    0 8px 35px rgba(0,0,0,0.4),
    0 0 25px rgba(255,215,0,0.15);

    animation:fadeIn 1s ease;
}

@keyframes fadeIn{

    from{
        opacity:0;
        transform:translateY(40px);
    }

    to{
        opacity:1;
        transform:translateY(0);
    }
}

/* =========================
TITLE
========================= */

h2{

    text-align:center;

    margin-bottom:30px;

    color:#FFD700;

    font-size:32px;

    font-weight:700;

    text-shadow:0 0 15px rgba(255,215,0,0.5);
}

/* =========================
FORM GROUP
========================= */

.form-group{

    position:relative;

    margin-bottom:22px;
}

/* =========================
INPUTS
========================= */

input{

    width:100%;

    padding:15px;

    border:none;

    outline:none;

    border-radius:14px;

    background:rgba(255,255,255,0.12);

    color:#fff;

    font-size:15px;

    transition:0.3s;
}

input:focus{

    border:1px solid #FFD700;

    background:rgba(255,255,255,0.18);

    box-shadow:0 0 15px rgba(255,215,0,0.4);
}

input::placeholder{

    color:#ccc;
}

/* =========================
LABELS
========================= */

label{

    display:block;

    margin-bottom:8px;

    color:#FFD700;

    font-size:14px;
}

/* =========================
PASSWORD ICON
========================= */

.eye-icon{

    position:absolute;

    right:15px;
    top:47px;

    color:#FFD700;

    cursor:pointer;

    font-size:18px;
}

/* =========================
BUTTON
========================= */

.btn{

    width:100%;

    padding:15px;

    border:none;

    border-radius:14px;

    background:linear-gradient(135deg,#FFD700,#D4AF37);

    color:#06111f;

    font-size:16px;

    font-weight:600;

    cursor:pointer;

    transition:0.4s;
}

.btn:hover{

    transform:translateY(-3px);

    box-shadow:0 0 20px rgba(255,215,0,0.5);
}

/* =========================
LINK
========================= */

.register-link{

    display:block;

    text-align:center;

    margin-top:18px;

    color:#FFD700;

    text-decoration:none;

    transition:0.3s;
}

.register-link:hover{

    color:#fff;

    text-shadow:0 0 10px #FFD700;
}

/* =========================
RESPONSIVE
========================= */

@media(max-width:500px){

    .login-container{

        width:92%;

        padding:25px;
    }

    h2{

        font-size:25px;
    }

    .worker{

        display:none;
    }
}

</style>

</head>

<body>

<!-- PARTICLES -->
<canvas id="particles"></canvas>

<!-- WORKER BACKGROUND -->
<div class="worker-bg">

<img src="worker.png" class="worker worker1">
<img src="worker.png" class="worker worker2">
<img src="worker.png" class="worker worker3">

</div>

<!-- LOGIN CARD -->
<div class="login-container">

<h2>Welcome Back</h2>

<form method="POST">

<div class="form-group">

<label>Email Address</label>

<input type="email" name="email" placeholder="Enter your email" required>

</div>

<div class="form-group">

<label>Password</label>

<input type="password" id="password" name="password" placeholder="Enter your password" required>

<span class="eye-icon" onclick="togglePassword()">👁️</span>

</div>

<button type="submit" class="btn">
Login Now
</button>

</form>

<a href="register.php" class="register-link">
Don't have an account? Register
</a>

</div>

<script>

// PASSWORD TOGGLE

function togglePassword(){

    const pass = document.getElementById('password');

    if(pass.type === 'password'){

        pass.type = 'text';

    }else{

        pass.type = 'password';
    }
}

// PARTICLES

const canvas = document.getElementById('particles');

const ctx = canvas.getContext('2d');

let particles = [];

function resize(){

    canvas.width = window.innerWidth;

    canvas.height = window.innerHeight;
}

resize();

window.addEventListener('resize', resize);

for(let i=0;i<90;i++){

    particles.push({

        x:Math.random()*canvas.width,

        y:Math.random()*canvas.height,

        r:Math.random()*2+1,

        d:Math.random()*1.2
    });
}

function draw(){

    ctx.clearRect(0,0,canvas.width,canvas.height);

    ctx.fillStyle = "rgba(255,215,0,0.35)";

    particles.forEach(p => {

        ctx.beginPath();

        ctx.arc(p.x,p.y,p.r,0,Math.PI*2);

        ctx.fill();

        p.y += p.d;

        if(p.y > canvas.height){

            p.y = 0;

            p.x = Math.random()*canvas.width;
        }
    });

    requestAnimationFrame(draw);
}

draw();

</script>

</body>
</html>
