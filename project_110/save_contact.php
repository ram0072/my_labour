<?php
// Ensure 'contact' folder exists
$folder = "contact/";
if (!is_dir($folder)) {
    mkdir($folder, 0777, true);
}

// Get form inputs
$name = trim($_POST['name']);
$email = trim($_POST['email']);
$message = trim($_POST['message']);
$date = date("Y-m-d H:i:s");

// Create a safe filename (avoid spaces/special chars)
$filename = $folder . preg_replace("/[^a-zA-Z0-9_-]/", "_", $name) . ".txt";

// File content
$content = "Name: $name\nEmail: $email\nMessage: $message\nDate: $date\n\n---------------------\n";

// Save to file
file_put_contents($filename, $content, FILE_APPEND | LOCK_EX);

// Stylish confirmation message
echo "
<!DOCTYPE html>
<html lang='en'>
<head>
<meta charset='UTF-8'>
<meta name='viewport' content='width=device-width, initial-scale=1.0'>
<title>Message Saved</title>
<style>
    body {
        background: linear-gradient(135deg, #00b09b, #96c93d);
        font-family: 'Poppins', sans-serif;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
        color: #fff;
    }
    .thankyou-container {
        text-align: center;
        background: rgba(255, 255, 255, 0.15);
        padding: 40px 60px;
        border-radius: 20px;
        box-shadow: 0 8px 30px rgba(0,0,0,0.2);
        backdrop-filter: blur(10px);
        animation: fadeIn 1s ease;
    }
    h2 {
        font-size: 28px;
        margin-bottom: 10px;
        color: #fff;
    }
    p {
        font-size: 18px;
    }
    a {
        display: inline-block;
        margin-top: 20px;
        text-decoration: none;
        background: #fff;
        color: #00b09b;
        padding: 12px 24px;
        border-radius: 8px;
        font-weight: bold;
        transition: 0.3s ease;
    }
    a:hover {
        background: #00b09b;
        color: #fff;
        transform: scale(1.05);
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-20px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
</head>
<body>
    <div class='thankyou-container'>
        <h2>🎉 Thank You, $name!</h2>
        <p>Your message has been saved successfully.</p>
        <a href='home.html'>Go Back to Home</a>
    </div>
</body>
</html>
";
?>
