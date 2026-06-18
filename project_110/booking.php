<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "helpon_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user_id = $_SESSION['user_id'];

// Check user type
$stmt = $conn->prepare("SELECT user_type FROM users WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($user_type);
$stmt->fetch();
$stmt->close();

if ($user_type === 'laborer') {
    echo "<script>alert('Access Denied: Laborers are not allowed on this page.'); window.location.href='home.html';</script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Available Laborers | HELPON</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap');

body {
  font-family: 'Poppins', sans-serif;
  margin: 0;
  background: radial-gradient(circle at top left, #0A1A3A, #1B2735, #000);
  color: #F5F5F5;
  overflow-x: hidden;
  min-height: 100vh;
}

/* Floating Glow */
body::before, body::after {
  content: '';
  position: absolute;
  width: 500px;
  height: 500px;
  background: radial-gradient(circle, rgba(212,175,55,0.15), transparent);
  border-radius: 50%;
  filter: blur(100px);
  animation: float 8s infinite alternate ease-in-out;
  z-index: 0;
}
body::before { top: -150px; left: -150px; }
body::after { bottom: -150px; right: -150px; }

@keyframes float {
  from { transform: translateY(0); }
  to { transform: translateY(40px); }
}

/* Container */
.container {
  position: relative;
  z-index: 1;
  width: 90%;
  max-width: 1200px;
  margin: 80px auto;
  text-align: center;
}

/* Buttons */
.back-btn, .hst {
  position: fixed;
  top: 20px;
  z-index: 5;
}
.back-btn { left: 30px; }
.hst { right: 30px; text-align: center; }

.link-back, .hist-link {
  border: none;
  background: transparent;
  cursor: pointer;
  color: #FFD700;
  text-decoration: none;
  transition: 0.3s;
}
.link-back:hover, .hist-link:hover { transform: scale(1.1); }

.prof-back, .prof-hist {
  height: 50px;
  width: 50px;
  border-radius: 50%;
}

/* Header */
h1 {
  font-size: 2.5rem;
  color: #FFD700;
  text-shadow: 0 0 10px rgba(212,175,55,0.7);
  animation: fadeDown 1s ease-in-out;
}
@keyframes fadeDown {
  from { opacity: 0; transform: translateY(-30px); }
  to { opacity: 1; transform: translateY(0); }
}

/* Search Area */
.search-area {
  margin: 25px 0 40px;
  display: flex;
  justify-content: center;
  flex-wrap: wrap;
  gap: 15px;
}

.search-area select {
  padding: 12px 16px;
  background: rgba(255,255,255,0.1);
  border: none;
  border-radius: 8px;
  color: #fff;
  font-size: 15px;
  outline: none;
  transition: 0.3s;
}
.search-area select:focus {
  box-shadow: 0 0 10px #FFD700;
}

.search-area button {
  padding: 12px 22px;
  border: none;
  border-radius: 8px;
  background: linear-gradient(135deg, #FFD700, #D4AF37);
  color: #0A1A3A;
  font-weight: 700;
  cursor: pointer;
  transition: 0.3s;
}
.search-area button:hover {
  transform: translateY(-3px);
  box-shadow: 0 0 15px #FFD700;
}

/* Laborer Grid */
.laborer-list {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: 30px;
  justify-content: center;
}

.laborer-item {
  background: rgba(255,255,255,0.08);
  border-radius: 15px;
  padding: 25px;
  text-align: left;
  box-shadow: 0 5px 20px rgba(0,0,0,0.4);
  backdrop-filter: blur(15px);
  transition: 0.4s ease-in-out;
  position: relative;
}
.laborer-item:hover {
  transform: translateY(-8px);
  box-shadow: 0 0 25px rgba(212,175,55,0.3);
}

.laborer-item h3 {
  color: #FFD700;
  margin-bottom: 8px;
  font-size: 20px;
}
.laborer-item p {
  margin: 5px 0;
  font-size: 15px;
  color: #ccc;
}

.book-btn {
  display: inline-block;
  margin-top: 10px;
  background: linear-gradient(135deg, #FFD700, #D4AF37);
  color: #0A1A3A;
  padding: 10px 18px;
  border-radius: 10px;
  border: none;
  font-weight: 700;
  cursor: pointer;
  transition: 0.3s;
}
.book-btn:hover {
  box-shadow: 0 0 15px #FFD700;
  transform: translateY(-2px);
}
.disabled-btn {
  background: #777;
  cursor: not-allowed;
  opacity: 0.7;
}

.toggle-reviews {
  display: block;
  color: #FFD700;
  margin-top: 12px;
  cursor: pointer;
  transition: 0.3s;
}
.toggle-reviews:hover { color: #fff; }

.review-section {
  margin-top: 12px;
  display: none;
  background: rgba(255,255,255,0.08);
  padding: 10px;
  border-radius: 10px;
  animation: fadeIn 0.5s ease-in-out;
}

.review-item {
  border-bottom: 1px solid rgba(255,255,255,0.2);
  padding-bottom: 8px;
  margin-bottom: 8px;
  color: #ddd;
}
.stars { color: #FFD700; }

@keyframes fadeIn {
  from { opacity: 0; transform: scale(0.95); }
  to { opacity: 1; transform: scale(1); }
}

@media (max-width: 768px) {
  h1 { font-size: 28px; }
  .laborer-item { padding: 20px; }
}
</style>
</head>
<body>

<!-- Navigation Icons -->
<div class="back-btn">
  <button class="link-back" onclick="history.back()">
    <img class="prof-back" src="back.png" alt="Back">
  </button>
</div>

<div class="hst">
  <a class="hist-link" href="booking_hist.php">
    <img class="prof-hist" src="hist.jpg" alt="History"><br>
    HISTORY
  </a>
</div>

<div class="container">
  <h1>Available Laborers</h1>

  <div class="search-area">
    <select id="skillSelect">
      <option value="">All Skills</option>
      <?php
      $skill_query = "SELECT DISTINCT skills FROM laborer_details ORDER BY skills ASC";
      $skill_result = $conn->query($skill_query);
      while ($skill = $skill_result->fetch_assoc()) {
          echo "<option value='{$skill['skills']}'>{$skill['skills']}</option>";
      }
      ?>
    </select>
    <button id="searchBtn">Search</button>
  </div>

  <div class="laborer-list" id="laborerList">
    <!-- Loaded dynamically -->
  </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", () => {
  const list = document.getElementById("laborerList");
  const skillSelect = document.getElementById("skillSelect");
  const searchBtn = document.getElementById("searchBtn");

  function loadLaborers(skill = "") {
    fetch("load_laborers.php?skill=" + encodeURIComponent(skill))
      .then(res => res.json())
      .then(data => {
        list.innerHTML = "";
        if (data.length === 0) {
          list.innerHTML = "<p>No laborers found.</p>";
          return;
        }
        data.forEach(lab => {
          const div = document.createElement("div");
          div.className = "laborer-item";
          div.innerHTML = `
            <h3>${lab.name}</h3>
            <p><b>Skill:</b> ${lab.skills}</p>
            <p><b>Status:</b> ${lab.availability === "available" ? "✅ Available" : "❌ Not Available"}</p>
            ${
              lab.availability === "available"
                ? `<button class='book-btn' onclick="window.location.href='bookingfinal.php?laborer_id=${lab.laborer_id}'">Book Now</button>`
                : `<button class='book-btn disabled-btn' disabled>Unavailable</button>`
            }
            <span class='toggle-reviews' onclick='toggleReviews(${lab.laborer_id})'>▼ Show Reviews</span>
            <div class='review-section' id='reviews-${lab.laborer_id}'></div>
          `;
          list.appendChild(div);
        });
      });
  }

  window.toggleReviews = function(id) {
    const section = document.getElementById(`reviews-${id}`);
    if (section.style.display === "block") {
      section.style.display = "none";
      section.previousElementSibling.textContent = "▼ Show Reviews";
    } else {
      fetch("load_reviews.php?laborer_id=" + id)
        .then(res => res.json())
        .then(data => {
          section.innerHTML = "<h4>Reviews:</h4>";
          if (data.length === 0) {
            section.innerHTML += "<p>No reviews yet.</p>";
          } else {
            data.forEach(r => {
              let stars = "";
              for (let i = 1; i <= 5; i++) {
                stars += i <= r.rating ? "★" : "☆";
              }
              section.innerHTML += `
                <div class='review-item'>
                  <div class='stars'>${stars}</div>
                  <p>${r.comments}</p>
                </div>`;
            });
          }
          section.style.display = "block";
          section.previousElementSibling.textContent = "▲ Hide Reviews";
        });
    }
  };

  searchBtn.addEventListener("click", () => loadLaborers(skillSelect.value));
  loadLaborers();
});
</script>

</body>
</html>
