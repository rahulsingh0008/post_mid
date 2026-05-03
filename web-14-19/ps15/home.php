<!-- Problem statement:15 
Session Handling Using PHP: Create login page using session variables.  -->

<?php
session_start();

if (!isset($_SESSION['active_user'])) {
  header("Location: signin.php");
  exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Home</title>
<style>
body {
  font-family: Tahoma;
  text-align: center;
  padding-top: 100px;
  background: linear-gradient(to right, #ff9a9e, #4facfe);
}

.panel {
  width: 340px;
  margin: auto;
  background: white;
  padding: 25px;
  border-radius: 10px;
}

a {
  display: inline-block;
  margin-top: 15px;
  padding: 10px 15px;
  background: #dc3545;
  color: white;
  text-decoration: none;
  border-radius: 5px;
}
</style>
</head>

<body>
<div class="panel">
  <h2>Welcome, <?php echo $_SESSION['active_user']; ?></h2>
  <p>Login successful.</p>
  <a href="signout.php">Sign Out</a>
</div>
</body>
</html>