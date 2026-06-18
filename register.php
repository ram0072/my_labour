<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

/* =========================
DATABASE CONNECTION
========================= */

$conn = new mysqli('localhost', 'root', '', 'helpon_db', 3307);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

/* =========================
FORM SUBMISSION
========================= */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $phone = $conn->real_escape_string($_POST['phone']);
    $address = $conn->real_escape_string($_POST['address']);
    $user_type = $conn->real_escape_string($_POST['user_type']);

    /* CHECK EMAIL */

    $check_email = $conn->query("SELECT * FROM users WHERE email='$email'");

    if ($check_email->num_rows > 0) {

        echo "<script>
        alert('Email already registered!');
        window.location.href='login.php';
        </script>";

        exit;
    }

    /* =========================
    FILE UPLOAD
    ========================= */

    $target_dir = "uploads/";

    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    $file_name = $_FILES['identity_proof']['name'];
    $file_tmp = $_FILES['identity_proof']['tmp_name'];

    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

    $allowed_extensions = ['jpg', 'jpeg', 'png', 'pdf'];

    if (!in_array($file_ext, $allowed_extensions)) {

        echo "<script>
        alert('Only JPG, JPEG, PNG, PDF allowed!');
        </script>";

        exit;
    }

    $new_file_name = $target_dir . uniqid() . "_proof." . $file_ext;

    if (!move_uploaded_file($file_tmp, $new_file_name)) {

        echo "<script>
        alert('File upload failed!');
        </script>";

        exit;
    }

    $image_path = $conn->real_escape_string($new_file_name);

    /* =========================
    INSERT USER
    ========================= */

    $sql = "INSERT INTO users
    (name,email,password,phone,address,user_type,identity_proof)

    VALUES

    ('$name','$email','$password','$phone','$address','$user_type','$image_path')";

    if ($conn->query($sql) === TRUE) {

        echo "<script>
        alert('Registration Successful!');
        window.location.href='login.php';
        </script>";

    } else {

        echo "<script>
        alert('Database Error: ".$conn->error."');
        </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>HELPON Register</title>

<style>

@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    overflow:hidden;
    font-family:'Poppins',sans-serif;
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
MOVING WORKERS
========================= */

.worker-bg{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    z-index:0;
    pointer-events:none;
}

.worker{
    position:absolute;
    opacity:0.10;
    animation:float 7s ease-in-out infinite;
}

.worker1{
    width:180px;
    top:5%;
    left:5%;
}

.worker2{
    width:220px;
    top:45%;
    right:5%;
    animation-delay:2s;
}

.worker3{
    width:170px;
    bottom:5%;
    left:40%;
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
REGISTER CARD
========================= */

.register-container{

    position:relative;
    z-index:1;

    width:430px;

    padding:35px;

    border-radius:25px;

    background:rgba(255,255,255,0.08);

    backdrop-filter:blur(18px);

    border:1px solid rgba(255,255,255,0.15);

    box-shadow:
    0 8px 35px rgba(0,0,0,0.4),
    0 0 25px rgba(255,215,0,0.15);

    animation:fadeIn 1s ease;
}

@keyframes fadeIn{

    from{
        opacity:0;
        transform:translateY(50px);
    }

    to{
        opacity:1;
        transform:translateY(0);
    }
}

/* =========================
HEADING
========================= */

h2{

    text-align:center;

    margin-bottom:30px;

    font-size:32px;

    color:#FFD700;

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

input,
select{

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

input:focus,
select:focus{

    border:1px solid #FFD700;

    background:rgba(255,255,255,0.18);

    box-shadow:0 0 15px rgba(255,215,0,0.4);
}

input::placeholder{
    color:transparent;
}

/* =========================
LABELS
========================= */

label{

    position:absolute;

    left:15px;
    top:15px;

    color:#ddd;

    font-size:14px;

    pointer-events:none;

    transition:0.3s;
}

input:focus + label,
input:not(:placeholder-shown) + label,
select:focus + label,
select:valid + label{

    top:-10px;
    left:12px;

    font-size:12px;

    background:#0A1A3A;

    padding:2px 8px;

    border-radius:10px;

    color:#FFD700;
}

/* =========================
PASSWORD ICON
========================= */

.eye-icon{

    position:absolute;

    right:15px;
    top:15px;

    cursor:pointer;

    color:#FFD700;
}

/* =========================
BUTTON
========================= */

.btn{

    width:100%;

    padding:15px;

    border:none;

    border-radius:14px;

    font-size:16px;

    font-weight:600;

    cursor:pointer;

    background:linear-gradient(135deg,#FFD700,#D4AF37);

    color:#06111f;

    transition:0.4s;
}

.btn:hover{

    transform:translateY(-3px) scale(1.02);

    box-shadow:0 0 20px rgba(255,215,0,0.5);
}

/* =========================
LOGIN LINK
========================= */

.login-link{

    display:block;

    text-align:center;

    margin-top:18px;

    color:#FFD700;

    text-decoration:none;

    transition:0.3s;
}

.login-link:hover{

    color:#fff;

    text-shadow:0 0 10px #FFD700;
}

/* =========================
RESPONSIVE
========================= */

@media(max-width:500px){

    .register-container{
        width:92%;
        padding:25px;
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

<!-- MOVING WORKERS -->

<div class="worker-bg">

    <img src="./worker.png" class="worker worker1" alt="worker">

    <img src="./worker.png" class="worker worker2" alt="worker">

    <img src="./worker.png" class="worker worker3" alt="worker">

</div>

<!-- REGISTER CARD -->

<div class="register-container">

    <h2>Create Account</h2>

    <form method="POST" enctype="multipart/form-data">

        <div class="form-group">

            <input type="text" name="name" placeholder=" " required>

            <label>Full Name</label>

        </div>

        <div class="form-group">

            <input type="email" name="email" placeholder=" " required>

            <label>Email Address</label>

        </div>

        <div class="form-group">

            <input type="password" id="password" name="password" placeholder=" " required>

            <label>Password</label>

            <span class="eye-icon" onclick="togglePassword()">👁️</span>

        </div>

        <div class="form-group">

            <input type="text" name="phone" placeholder=" " required>

            <label>Phone Number</label>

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

            <label style="
            top:-10px;
            left:12px;
            font-size:12px;
            background:#0A1A3A;
            padding:2px 8px;
            border-radius:10px;
            color:#FFD700;
            ">
            Identity Proof
            </label>

        </div>

        <button type="submit" class="btn">
            Register Now
        </button>

    </form>

    <a href="login.php" class="login-link">
        Already have an account? Login
    </a>

</div>

<script>

/* PASSWORD SHOW/HIDE */

function togglePassword(){

    const pass = document.getElementById('password');

    if(pass.type === 'password'){

        pass.type = 'text';

    }else{

        pass.type = 'password';
    }
}

/* PARTICLES */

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