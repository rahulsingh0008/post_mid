<!-- Problem statement:14 
Write a PHP Program to demonstrate the variable function: gettype () and settype () 
Write a PHP Program to demonstrate the variable function: isset (). 
Write a PHP Program to demonstrate the variable function: unset () -->

<!DOCTYPE html>
<html>
<head>
<title>Register Student</title>
<style>
body {
  font-family: Verdana;
  background-color: #dbe9ff;
}

.form-box {
  width: 420px;
  margin: 60px auto;
  background: #fff;
  padding: 25px;
  border-radius: 8px;
  text-align: center;
}

input, button {
  width: 100%;
  padding: 10px;
  margin: 6px 0;
}

button {
  background: #2d89ef;
  color: #fff;
  border: none;
}
</style>
</head>

<body>
<div class="form-box">
  <h3>Enter Details</h3>
  <form action="process.php" method="post">
    <input type="text" name="full_name" placeholder="Full Name" required>
    <input type="text" name="user_id" placeholder="User ID" required>
    <input type="password" name="user_pass" placeholder="Password" required>
    <input type="text" name="user_age" placeholder="Age" required>
    <input type="text" name="dept" placeholder="Department" required>
    <button type="submit">Send</button>
  </form>
</div>
</body>
</html>