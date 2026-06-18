<?php
session_start();
session_unset();  
session_destroy();  
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Logout | HELPON</title>
<style>
body {
    margin: 0;
    padding: 0;
    height: 100vh;
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #0A1A3A, #2C3E50);
    display: flex;
    justify-content: center;
    align-items: center;
    color: #fff;
}

.container {
    text-align: center;
    background: rgba(255, 255, 255, 0.1);
    padding: 40px;
    border-radius: 15px;
    backdrop-filter: blur(10px);
    box-shadow: 0 0 20px rgba(255, 255, 255, 0.2);
    animation: fadeIn 1s ease-in-out;
}

h2 {
    color: #D4AF37;
    margin-bottom: 20px;
}

button {
    background-color: #D4AF37;
    color: #0A1A3A;
    padding: 12px 25px;
    border: none;
    border-radius: 10px;
    font-size: 18px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

button:hover {
    background-color: #fff;
    color: #0A1A3A;
    transform: scale(1.05);
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-20px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>
</head>
<body>

<div class="container">
    <h2>You have successfully logged out!</h2>
    <p>Thank you for using HELPON. See you again 👋</p>
    <form action="home.html" method="get">
        <button type="submit">Go to Home</button>
    </form>
</div>

</body>
</html>
