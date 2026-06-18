<?php

session_start();

/* =========================
ADMIN SECURITY
========================= */

if(!isset($_SESSION['admin'])){

    header("Location: login.php");
    exit();
}

/* =========================
DATABASE CONNECTION
========================= */

$conn = new mysqli("localhost","root","","helpon_db",3307);

if($conn->connect_error){
    die("Connection Failed : ".$conn->connect_error);
}

/* =========================
DELETE USER
========================= */

if(isset($_GET['delete'])){

    $delete_id = $_GET['delete'];

    mysqli_query($conn,"DELETE FROM users WHERE user_id='$delete_id'");

    echo "<script>
    alert('User Deleted Successfully');
    window.location='admin.php';
    </script>";
}

/* =========================
TOTAL COUNTS
========================= */

$total_users =
mysqli_num_rows(
mysqli_query($conn,"SELECT * FROM users")
);

$total_labours =
mysqli_num_rows(
mysqli_query($conn,"SELECT * FROM users WHERE user_type='laborer'")
);

$total_bookings =
mysqli_num_rows(
mysqli_query($conn,"SELECT * FROM booking")
);

$total_reviews =
mysqli_num_rows(
mysqli_query($conn,"SELECT * FROM review")
);

/* =========================
RECENT USERS
========================= */

$recent_users = mysqli_query($conn,"
SELECT * FROM users
ORDER BY user_id DESC
LIMIT 5
");

/* =========================
WORKER DETAILS
========================= */

$labour_details = mysqli_query($conn,"
SELECT
laborer_details.laborer_id,
laborer_details.name,
laborer_details.skills,
laborer_details.hourly_rate,
laborer_details.availability,

AVG(review.rating) as avg_rating

FROM laborer_details

LEFT JOIN review
ON laborer_details.laborer_id = review.laborer_id

GROUP BY laborer_details.laborer_id
");

/* =========================
BOOKING HISTORY
========================= */

$booking_history = mysqli_query($conn,"
SELECT
booking.booking_id,
booking.booking_date,
booking.time,
booking.status,

users.name AS customer_name,

laborer_details.name AS labor_name,
laborer_details.skills

FROM booking

LEFT JOIN users
ON booking.customer_id = users.user_id

LEFT JOIN laborer_details
ON booking.laborer_id = laborer_details.laborer_id

ORDER BY booking.booking_id DESC
");

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>HELPON ADMIN PANEL</title>

<style>

@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

body{

background:
linear-gradient(135deg,#06111f,#0A1A3A,#000);

color:white;

overflow-x:hidden;
}

/* =========================
MAIN LAYOUT
========================= */

.main-container{
display:flex;
min-height:100vh;
}

/* =========================
SIDEBAR
========================= */

.sidebar{

width:260px;

background:#081120;

padding:30px 20px;

position:fixed;

left:0;
top:0;
bottom:0;

box-shadow:
0 0 20px rgba(0,0,0,0.5);
}

.sidebar-logo{

color:#FFD700;

font-size:30px;

margin-bottom:40px;

text-align:center;
}

.sidebar a{

display:block;

padding:15px 20px;

margin-bottom:15px;

border-radius:12px;

color:white;

text-decoration:none;

transition:0.3s;

font-size:16px;
}

.sidebar a:hover{

background:#FFD700;

color:#06111f;

transform:translateX(5px);
}

/* =========================
CONTENT AREA
========================= */

.content-area{

margin-left:280px;

padding:30px;

width:100%;
}

/* =========================
TOP HEADER
========================= */

.top-header{

display:flex;
justify-content:space-between;
align-items:center;

margin-bottom:30px;
}

.logo{

font-size:35px;
font-weight:700;

color:#FFD700;
}

.admin-badge{

background:#FFD700;

color:#06111f;

padding:10px 20px;

border-radius:30px;

font-weight:600;
}

/* =========================
DASHBOARD CARDS
========================= */

.dashboard{

display:grid;

grid-template-columns:
repeat(auto-fit,minmax(220px,1fr));

gap:25px;

margin-bottom:45px;
}

.card{

background:rgba(255,255,255,0.08);

padding:30px;

border-radius:20px;

backdrop-filter:blur(15px);

border:1px solid rgba(255,255,255,0.1);

transition:0.4s;
}

.card:hover{

transform:translateY(-8px);

box-shadow:
0 10px 30px rgba(255,215,0,0.2);
}

.card h2{

font-size:45px;

margin-bottom:10px;

color:#FFD700;
}

.card p{

font-size:18px;

color:#ddd;
}

/* =========================
SECTIONS
========================= */

.section{

margin-top:40px;
}

.section-title{

font-size:28px;

margin-bottom:20px;

color:#FFD700;
}

/* =========================
TABLE
========================= */

.table-container{

background:rgba(255,255,255,0.08);

padding:20px;

border-radius:20px;

overflow-x:auto;
}

table{

width:100%;

border-collapse:collapse;
}

table th{

background:#FFD700;

color:#06111f;

padding:14px;
}

table td{

padding:14px;

text-align:center;

border-bottom:
1px solid rgba(255,255,255,0.08);

color:#eee;
}

table tr:hover{

background:rgba(255,255,255,0.05);
}

/* =========================
STATUS
========================= */

.available{

background:#00c853;

padding:6px 14px;

border-radius:20px;

font-size:13px;

font-weight:600;
}

.busy{

background:#ff1744;

padding:6px 14px;

border-radius:20px;

font-size:13px;

font-weight:600;
}

/* =========================
BUTTONS
========================= */

.action-btn{

padding:9px 16px;

border:none;

border-radius:10px;

cursor:pointer;

font-weight:600;

transition:0.3s;
}

.delete-btn{

background:#ff1744;

color:white;
}

.delete-btn:hover{

background:#ff4569;
}

.view-btn{

background:#FFD700;

color:#06111f;
}

/* =========================
MODAL
========================= */

.modal{

display:none;

position:fixed;

z-index:999;

left:0;
top:0;

width:100%;
height:100%;

background:rgba(0,0,0,0.7);

justify-content:center;
align-items:center;
}

.modal-content{

background:#0A1A3A;

padding:30px;

border-radius:20px;

width:350px;

text-align:center;
}

.close{

float:right;

font-size:28px;

cursor:pointer;

color:#FFD700;
}

.worker-icon{

font-size:70px;

margin-bottom:15px;
}

@media(max-width:768px){

.sidebar{
width:100%;
height:auto;
position:relative;
}

.content-area{
margin-left:0;
}

.top-header{
flex-direction:column;
gap:20px;
}
}

</style>

</head>

<body>

<div class="main-container">

<!-- SIDEBAR -->

<div class="sidebar">

<h2 class="sidebar-logo">
HELPON
</h2>

<a href="#dashboard">🏠 Dashboard</a>

<a href="#customers">👤 Customers</a>

<a href="#labours">👷 Labour</a>

<a href="#bookinghistory">📅 Booking History</a>

<a href="#reviews">⭐ Reviews</a>

<a href="#reports">📊 Reports</a>

<a href="logout.php">🚪 Logout</a>

</div>

<!-- CONTENT -->

<div class="content-area">

<div class="top-header">

<div class="logo">
HELPON ADMIN PANEL
</div>

<div class="admin-badge">
Administrator
</div>

</div>

<!-- DASHBOARD -->

<div class="dashboard" id="dashboard">

<div class="card">
<h2><?php echo $total_users; ?></h2>
<p>Total Users</p>
</div>

<div class="card">
<h2><?php echo $total_labours; ?></h2>
<p>Total Workers</p>
</div>

<div class="card">
<h2><?php echo $total_bookings; ?></h2>
<p>Total Bookings</p>
</div>

<div class="card">
<h2><?php echo $total_reviews; ?></h2>
<p>Total Reviews</p>
</div>

</div>

<!-- CUSTOMERS -->

<div class="section" id="customers">

<h2 class="section-title">
Customer Details
</h2>

<div class="table-container">

<table>

<tr>

<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>User Type</th>
<th>Action</th>

</tr>

<?php while($row = mysqli_fetch_assoc($recent_users)){ ?>

<tr>

<td><?php echo $row['user_id']; ?></td>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['email']; ?></td>

<td><?php echo ucfirst($row['user_type']); ?></td>

<td>

<a href="?delete=<?php echo $row['user_id']; ?>">

<button class="action-btn delete-btn">
Delete
</button>

</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

<!-- LABOURS -->

<div class="section" id="labours">

<h2 class="section-title">
Labour Details
</h2>

<div class="table-container">

<table>

<tr>

<th>Name</th>
<th>Skill</th>
<th>Rate</th>
<th>Status</th>
<th>Rating</th>
<th>Action</th>

</tr>

<?php while($labour = mysqli_fetch_assoc($labour_details)){ ?>

<tr>

<td>
<?php echo $labour['name']; ?>
</td>

<td>
<?php echo $labour['skills']; ?>
</td>

<td>
₹<?php echo $labour['hourly_rate']; ?>/hr
</td>

<td>

<?php

if($labour['availability'] == 'available'){

echo "<span class='available'>Available</span>";

}else{

echo "<span class='busy'>Busy</span>";
}

?>

</td>

<td>

<?php

$rating = round($labour['avg_rating']);

if($rating == 0){

echo "No Ratings";

}else{

for($i=1;$i<=5;$i++){

if($i <= $rating){

echo "⭐";

}else{

echo "☆";
}

}
}

?>

</td>

<td>

<button
class="action-btn view-btn"

onclick="openModal(
'<?php echo $labour['name']; ?>',
'<?php echo $labour['skills']; ?>',
'<?php echo $labour['hourly_rate']; ?>',
'<?php echo $labour['availability']; ?>'
)"
>

View

</button>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

<!-- BOOKING HISTORY -->

<div class="section" id="bookinghistory">

<h2 class="section-title">
Booking History
</h2>

<div class="table-container">

<table>

<tr>

<th>Booking ID</th>
<th>Customer</th>
<th>Worker</th>
<th>Work Type</th>
<th>Date</th>
<th>Time</th>
<th>Status</th>

</tr>

<?php while($book = mysqli_fetch_assoc($booking_history)){ ?>

<tr>

<td>
<?php echo $book['booking_id']; ?>
</td>

<td>
<?php echo $book['customer_name']; ?>
</td>

<td>
<?php echo $book['labor_name']; ?>
</td>

<td>
<?php echo $book['skills']; ?>
</td>

<td>
<?php echo $book['booking_date']; ?>
</td>

<td>
<?php echo date("h:i A",strtotime($book['time'])); ?>
</td>

<td>

<?php

$status = $book['status'];

if($status == 'pending'){

echo "<span style='background:orange;padding:7px 14px;border-radius:20px;font-size:13px;font-weight:600;'>Pending</span>";

}
elseif($status == 'confirmed'){

echo "<span style='background:#00c853;padding:7px 14px;border-radius:20px;font-size:13px;font-weight:600;'>Confirmed</span>";

}
elseif($status == 'completed'){

echo "<span style='background:#2979ff;padding:7px 14px;border-radius:20px;font-size:13px;font-weight:600;'>Completed</span>";

}
else{

echo "<span style='background:#ff1744;padding:7px 14px;border-radius:20px;font-size:13px;font-weight:600;'>Cancelled</span>";

}

?>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

<!-- REVIEWS -->

<div class="section" id="reviews">

<h2 class="section-title">
Customer Reviews
</h2>

<div class="table-container">

<table>

<tr>
<th>Labour ID</th>
<th>Rating</th>
<th>Comment</th>
</tr>

<?php

$reviews = mysqli_query($conn,"
SELECT * FROM review
ORDER BY review_id DESC
");

while($review = mysqli_fetch_assoc($reviews)){

?>

<tr>

<td>
<?php echo $review['laborer_id']; ?>
</td>

<td>
<?php echo $review['rating']; ?> ⭐
</td>

<td>
<?php echo $review['comments']; ?>
</td>

</tr>

<?php } ?>

</table>

</div>

</div>

<!-- REPORTS -->

<div class="section" id="reports">

<h2 class="section-title">
Reports
</h2>

<div class="dashboard">

<div class="card">
<h2><?php echo $total_users; ?></h2>
<p>Total Registered Users</p>
</div>

<div class="card">
<h2><?php echo $total_labours; ?></h2>
<p>Total Active Workers</p>
</div>

<div class="card">
<h2><?php echo $total_bookings; ?></h2>
<p>Total Service Bookings</p>
</div>

<div class="card">
<h2><?php echo $total_reviews; ?></h2>
<p>Total Customer Reviews</p>
</div>

</div>

</div>

<!-- POPUP -->

<div id="workerModal" class="modal">

<div class="modal-content">

<span class="close" onclick="closeModal()">
&times;
</span>

<div class="worker-icon">
👷
</div>

<h2 id="workerName"></h2>

<br>

<p>
<b>Skill :</b>
<span id="workerSkill"></span>
</p>

<br>

<p>
<b>Rate :</b>
₹<span id="workerRate"></span>/hr
</p>

<br>

<p>
<b>Status :</b>
<span id="workerStatus"></span>
</p>

</div>

</div>

</div>

</div>

<script>

function openModal(name,skill,rate,status){

document.getElementById("workerModal").style.display="flex";

document.getElementById("workerName").innerHTML=name;

document.getElementById("workerSkill").innerHTML=skill;

document.getElementById("workerRate").innerHTML=rate;

document.getElementById("workerStatus").innerHTML=status;
}

function closeModal(){

document.getElementById("workerModal").style.display="none";
}

window.onclick=function(event){

const modal=document.getElementById("workerModal");

if(event.target==modal){

modal.style.display="none";
}
}

</script>

</body>
</html>