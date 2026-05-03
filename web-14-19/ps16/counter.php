<!-- Problem statement:16 
Cookies Management: Write PHP program to implement a cookie and session based counter. Create Cookies variable 
ulsing PHP, Display the cookies variable using PHP.  -->

<?php
session_start();

/* COOKIE TRACK */
$visitTotal = 1;

if (!empty($_COOKIE['page_hits'])) {
  $visitTotal = $_COOKIE['page_hits'] + 1;
}

setcookie("page_hits", $visitTotal, time() + (60 * 60 * 24));

/* SESSION TRACK */
if (!isset($_SESSION['views'])) {
  $_SESSION['views'] = 1;
} else {
  $_SESSION['views'] += 1;
}

$currentSession = $_SESSION['views'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Page Tracker</title>
<style>
body {
  font-family: Tahoma;
  background: linear-gradient(to right, #4facfe, #00f2fe);
  text-align: center;
  margin-top: 120px;
}

.card {
  width: 320px;
  margin: auto;
  background: #fff;
  padding: 25px;
  border-radius: 10px;
}

a {
  display: inline-block;
  margin-top: 15px;
  padding: 10px 18px;
  background: #ff4757;
  color: #fff;
  text-decoration: none;
}
</style>
</head>

<body>
<div class="card">
  <h2>Page Visits</h2>

  <p>Cookie Visits: <?php echo $visitTotal; ?></p>
  <p>Session Visits: <?php echo $currentSession; ?></p>

  <a href="counter.php">Reload</a>
</div>
</body>
</html>