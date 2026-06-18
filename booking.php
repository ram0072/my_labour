<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$conn = new mysqli('localhost', 'root', '', 'helpon_db', 3307);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT user_type FROM users WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($user_type);
$stmt->fetch();
$stmt->close();

if ($user_type === 'laborer') {
    echo "<script>alert('Access Denied'); window.location.href='home.html';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>HELPON - Laborers</title>

<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap');

body {
  font-family: Poppins;
  margin: 0;
  background: radial-gradient(circle at top, #0A1A3A, #000);
  color: white;
}

.container {
  width: 90%;
  margin: 60px auto;
  text-align: center;
}

h1 { color: gold; }

.search-area {
  display: flex;
  justify-content: center;
  gap: 10px;
  margin: 20px;
  flex-wrap: wrap;
}

select, button {
  padding: 10px;
  border-radius: 8px;
  border: none;
}

button {
  background: gold;
  cursor: pointer;
  font-weight: bold;
}

.laborer-list {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: 20px;
}

.laborer-item {
  background: rgba(255,255,255,0.08);
  padding: 20px;
  border-radius: 12px;
}

.book-btn {
  margin-top: 8px;
  padding: 8px;
  background: gold;
  border: none;
  cursor: pointer;
  width: 100%;
}

.disabled-btn {
  background: gray;
}
</style>
</head>

<body>

<div class="container">
<h1>Available Laborers</h1>

<!-- SEARCH AREA -->
<div class="search-area">

  <select id="skillSelect">
    <option value="">All Skills</option>
    <?php
    $q = "SELECT DISTINCT skills FROM laborer_details ORDER BY skills ASC";
    $res = $conn->query($q);
    while($row = $res->fetch_assoc()){
        echo "<option value='{$row['skills']}'>{$row['skills']}</option>";
    }
    ?>
  </select>

  <button id="searchBtn">Search</button>

  <!-- 🎤 VOICE -->
  <button id="voiceBtn">🎤 Voice Search</button>

</div>

<!-- LIST -->
<div class="laborer-list" id="laborerList"></div>
</div>

<script>
const list = document.getElementById("laborerList");
const skillSelect = document.getElementById("skillSelect");
const searchBtn = document.getElementById("searchBtn");
const voiceBtn = document.getElementById("voiceBtn");

// ================= LOAD LABORERS =================
function loadLaborers(skill = "") {
  fetch("load_laborers.php?skill=" + encodeURIComponent(skill))
  .then(res => res.json())
  .then(data => {
    list.innerHTML = "";

    if(data.length === 0){
      list.innerHTML = "<p>No laborers found</p>";
      return;
    }

    data.forEach(lab => {
      list.innerHTML += `
        <div class="laborer-item">
          <h3>${lab.name}</h3>
          <p>Skill: ${lab.skills}</p>
          <p>Status: ${lab.availability}</p>

          ${
            lab.availability === "available"
            ? `<button class="book-btn"
                onclick="location.href='bookingfinal.php?laborer_id=${lab.laborer_id}'">
                Book Now
               </button>`
            : `<button class="book-btn disabled-btn" disabled>Unavailable</button>`
          }

          <!-- 💬 CHAT BUTTON -->
          <button class="book-btn"
          onclick="location.href='chat.php?worker_id=${lab.laborer_id}'">
          Chat
          </button>

        </div>
      `;
    });
  });
}

// ================= SEARCH =================
searchBtn.onclick = () => {
  loadLaborers(skillSelect.value);
};

// ================= VOICE SEARCH =================
const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
const recognition = new SpeechRecognition();

recognition.lang = "en-US";
recognition.continuous = false;

voiceBtn.onclick = () => {
  recognition.start();
  voiceBtn.innerText = "🎤 Listening...";
};

recognition.onresult = (event) => {
  const text = event.results[0][0].transcript.toLowerCase();
  voiceBtn.innerText = "🎤 Voice Search";

  let found = false;

  for(let opt of skillSelect.options){
    if(text.includes(opt.value.toLowerCase()) && opt.value !== ""){
      skillSelect.value = opt.value;
      found = true;
      break;
    }
  }

  if(!found) skillSelect.value = "";

  loadLaborers(skillSelect.value);
};

recognition.onerror = () => {
  voiceBtn.innerText = "🎤 Voice Search";
};

// initial load
loadLaborers();
</script>

</body>
</html>