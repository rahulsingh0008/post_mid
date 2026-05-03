<?php
session_start();

if (isset($_POST['submit_btn'])) {
  $user = $_POST['user_name'];
  $pass = $_POST['user_password'];

  $_SESSION['active_user'] = $user;

  header("Location: home.php");
  exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Sign In</title>
<style>
body {
  margin: 0;
  font-family: Tahoma;
  background: linear-gradient(to right, #ff9a9e, #4facfe);
}

.login-card {
  width: 300px;
  margin: 120px auto;
  background: #fff;
  padding: 20px;
  border-radius: 10px;
  text-align: center;
}

input, button {
  width: 100%;
  padding: 10px;
  margin: 7px 0;
}

button {
  background: #28a745;
  color: white;
  border: none;
}
</style>
</head>

<body>
<div class="login-card">
  <h3>User Access</h3>
  <form method="POST">
    <input type="text" name="user_name" placeholder="Enter username" required>
    <input type="password" name="user_password" placeholder="Enter password" required>
    <button name="submit_btn">Sign In</button>
  </form>
</div>
</body>
</html>