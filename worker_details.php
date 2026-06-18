<?php

$conn = new mysqli("localhost","root","","helpon_db",3307);

$id = $_GET['id'];

$query = mysqli_query($conn,"
SELECT * FROM laborer_details
WHERE laborer_id='$id'
");

$data = mysqli_fetch_assoc($query);

?>

<!DOCTYPE html>
<html>

<head>

<title>Worker Details</title>

<style>

body{
background:#0A1A3A;
font-family:Poppins,sans-serif;
display:flex;
justify-content:center;
align-items:center;
height:100vh;
color:white;
}

.card{

width:400px;
padding:30px;

background:rgba(255,255,255,0.08);

border-radius:20px;

backdrop-filter:blur(15px);

box-shadow:0 0 20px rgba(255,215,0,0.2);

}

h1{
color:#FFD700;
margin-bottom:20px;
}

p{
margin:15px 0;
font-size:18px;
}

.back-btn{

display:inline-block;

margin-top:20px;

padding:10px 20px;

background:#FFD700;

color:#06111f;

text-decoration:none;

border-radius:10px;

font-weight:600;

}

</style>

</head>

<body>

<div class="card">

<h1>Worker Details</h1>

<p>
<b>Name :</b>
<?php echo $data['name']; ?>
</p>

<p>
<b>Skill :</b>
<?php echo $data['skills']; ?>
</p>

<p>
<b>Hourly Rate :</b>
₹<?php echo $data['hourly_rate']; ?>
</p>

<p>
<b>Availability :</b>
<?php echo $data['availability']; ?>
</p>

<a href="admin.php" class="back-btn">
Back
</a>

</div>

</body>
</html>